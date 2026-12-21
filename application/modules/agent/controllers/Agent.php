<?php
defined('BASEPATH') or exit('No direct script access allowed');

require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/Exception.php';
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/PHPMailer.php';
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require $_SERVER["DOCUMENT_ROOT"] . '/application/libraries/Twilio/autoload.php';
use Twilio\Rest\Client;
use Twilio\Jwt\ClientToken;


class Agent extends MX_Controller
{

	private $data;
	private $allowed_extensions;
	private $accountSid;
	private $authToken;

	function __construct()
	{
		parent::__construct();

		date_default_timezone_set("Asia/Karachi");
		$this->load->model('Agent_model');
		$this->allowed_extensions = array('jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'docx', 'pdf', 'webp');
		$this->__currentdatetime = date("Y-m-d H:i:s", time());

		// Twilio credentials come from application/config/credentials.php (see constants.php).
		$this->accountSid = TWILIO_ACCOUNT_SID;
		$this->authToken = TWILIO_AUTH_TOKEN;
	}

	public function checksession()
	{
		if (empty($_SESSION['agent_id'])) {
			header("Location: " . base_url() . 'agent-login?msg=Please Login First');
			exit;
		}
		// Agents work under their company's (customer's) account: its plan decides access.
		$project = plan_project($_SESSION['agent_project']);
		$_SESSION['agent_plan'] = plan_state($project);
		if (!plan_is_active($_SESSION['agent_plan'])) {
			header("Location: " . base_url() . 'agent-plan');
			exit;
		}
	}

	/** Calls and SMS (Twilio) need the company account to be on a paid plan. */
	private function require_paid($json = true)
	{
		$this->checksession();
		if ($_SESSION['agent_plan'] !== 'paid') {
			$error = 'Calls and SMS are available on paid plans. Ask your account owner to upgrade.';
		} elseif (!$this->accountSid || !$this->authToken) {
			$error = 'Calling and SMS are not configured on this server yet.';
		} else {
			return;
		}
		if ($json) {
			print_r(json_encode(array('error' => $error)));
			exit;
		}
		header("Location: " . base_url() . 'agent-plan?feature=paid');
		exit;
	}

	/** Shown when the company account's trial or plan has ended, or for paid-only features. */
	public function plan()
	{
		if (empty($_SESSION['agent_id'])) {
			header("Location: " . base_url() . 'agent-login?msg=Please Login First');
			exit;
		}
		$project = plan_project($_SESSION['agent_project']);
		$this->data['state'] = plan_state($project);
		$this->data['feature'] = $this->input->get('feature');
		$this->load->view('agent_plan_view', $this->data);
	}

	

	public function index()
	{
		$this->load->view('login_view');
	}

	function sendActivityEmail($array)
	{
		if (!MAIL_ENABLED) { log_message('debug', 'MAIL_ENABLED is off, not sending: ' . __FUNCTION__); return true; } // see config/credentials.php
		// Prepare the email data
		$email_data = [
			'personalizations' => [
				[
					'to' => [
						['email' => $array['to']]
					],
					'subject' => $array['subject']
				]
			],
			'from' => [
				'email' => $array['from']
			],
			'content' => [
				[
					'type' => 'text/html',
					'value' => $array['message']
				]
			]
		];

		$email_json = json_encode($email_data);

		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, "https://api.sendgrid.com/v3/mail/send");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $email_json);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Authorization: Bearer ' . API_KEY_SENDGRID));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		$response = curl_exec($ch);

		curl_close($ch);

		return $response !== false ? true : false;
	}


	public function add_leads_view()
	{
		$this->checksession();
		$this->data['projects'] = $this->Agent_model->get_project_by_agent_project($_SESSION['agent_project']);
		$this->load->view('add_leads_view', $this->data);
	}

	public function add_leads_submit()
	{

		//VALIDATE FORM
		$this->form_validation->set_rules('first_name', 'First Name', 'required');
		$this->form_validation->set_rules('last_name', 'Last Name', 'required');
		$this->form_validation->set_rules('phone_number', 'Phone Number', 'required');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('lead_project_id', 'Project Name', 'required|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$unique_no = date('dmy', time()) . rand(111111, 999999);
		$information = $this->security->xss_clean($this->input->post());

		$this->data['chunk'] = $unique_no;
		$this->data['first_name'] = $information['first_name'];
		$this->data['last_name'] = $information['last_name'];
		$this->data['phone_number'] = $information['phone_number'];
		$this->data['email'] = $information['email'];
		$this->data['lead_project_id'] = $information['lead_project_id'];

		// GET FIRST ADMIN BY AGENT

		$result = $this->Agent_model->get_customer_by_agent($_SESSION['agent_id']);

		if(sizeof($result) < 1){
			$errors = array('error' => '<p>Customer Not Found!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		$this->data['created_by'] = $result[0]['agent_customer'];
		$this->data['created_at'] = $this->__currentdatetime;

		$result = $this->Agent_model->add_leads_submit($this->data);

		if(!$result){
			$errors = array('error' => '<p>Error while creating lead!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		// Assign Lead
		$result = $this->Agent_model->update_call_lead_agent($result);

		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function dashboard()
	{
		$this->checksession();
		$this->data['leads'] = $this->Agent_model->get_agent_leads_by_id($_SESSION['agent_id']);
		$this->data['tasks'] = $this->Agent_model->get_agent_tasks_by_id($_SESSION['agent_id']);
		$this->data['tasks2'] = $this->Agent_model->get_agent_tasks_by_id_2($_SESSION['agent_id']);
		$this->data['sms'] = $this->Agent_model->get_customer_sms_by_project($_SESSION['agent_project']);
		$this->data['calls'] = $this->Agent_model->get_customer_calls_by_project($_SESSION['agent_project']);
		$this->data['emails'] = $this->Agent_model->get_customer_emails_by_project($_SESSION['agent_project']);
		$this->load->view('dashboard_view', $this->data);
	}


	public function capability_token()
	{
		$this->require_paid(true);
		if (empty($_SESSION['agent_phone']) || empty($_SESSION['agent_app_sid'])) {
			print_r(json_encode(array('error' => 'Your company has no phone number yet.')));
			exit;
		}
		$capability = new ClientToken($this->accountSid, $this->authToken);
		$capability->allowClientOutgoing($_SESSION['agent_phone']);
		$capability->allowClientOutgoing($_SESSION['agent_app_sid']);
		echo $capability->generateToken();
	}

	// public function send_email($params)
	// {
	// 	$to_client = $params['to'];
	// 	$subject_client = $params['subject'];
	// 	$message_client = $params['message'];
	// 	$from_client = $params['from'];
	// 	try {
	// 		$apiKey = API_KEY_SENDGRID;
	// 		$recipientEmail = $to_client;
	// 		$senderEmail = $from_client;
	// 		$data = array(
	// 			'personalizations' => array(
	// 				array(
	// 					'to' => array(
	// 						array('email' => $recipientEmail)
	// 					)
	// 				)
	// 			),
	// 			'from' => array(
	// 				'email' => $senderEmail
	// 			),
	// 			'subject' => $subject_client,
	// 			'content' => array(
	// 				array(
	// 					'type' => 'text/html', // Corrected content type
	// 					'value' => $message_client
	// 				)
	// 			)
	// 		);
	// 		$ch = curl_init('https://api.sendgrid.com/v3/mail/send');
	// 		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// 		curl_setopt($ch, CURLOPT_POST, true);
	// 		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
	// 		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
	// 			'Authorization: Bearer ' . $apiKey,
	// 			'Content-Type: application/json'
	// 		));

	// 		$response = curl_exec($ch);
	// 		$statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Get the HTTP status code
	// 		curl_close($ch);

	// 		if ($statusCode === 202) {
	// 			return true;
	// 		} else {
	// 			return false;
	// 		}

	// 	} catch (\Exception $e) {
	// 		$result = array('status' => 1, 'message' => "Message could not be sent. Mailer Error: ");
	// 		echo  json_encode($result);
	// 		return false;
	// 	}
	// }

	

	public function send_email($params)
	{
		if (!MAIL_ENABLED) { log_message('debug', 'MAIL_ENABLED is off, not sending: ' . __FUNCTION__); return true; } // see config/credentials.php
		$_SESSION['mail_type'] = isset($_SESSION['mail_type']) || $_SESSION['mail_type'] !== null? $_SESSION['mail_type'] : 'sendgrid';
		$_SESSION['apikeysendgrid'] = isset($_SESSION['apikeysendgrid']) || $_SESSION['apikeysendgrid'] !== null? $_SESSION['apikeysendgrid'] : API_KEY_SENDGRID;
		$_SESSION['email_send'] = isset($_SESSION['email_send']) || $_SESSION['email_send'] !== null? $_SESSION['email_send'] : 'support@veloracrm.com';
		
		$to_client = $params['to'];
		$subject_client = $params['subject'];
		$message_client = $params['message'];
		$_SESSION['maileremail'] = isset($_SESSION['maileremail']) || $_SESSION['maileremail'] != null ? $_SESSION['maileremail'] : 'support@veloracrm.com';

		if ($_SESSION['mail_type'] == 'sendgrid' || $_SESSION['mail_type'] == null || !isset($_SESSION['mail_type'])) :
			try {
				$apiKey = isset($_SESSION['apikeysendgrid']) || $_SESSION['apikeysendgrid'] != null ? $_SESSION['apikeysendgrid'] : API_KEY_SENDGRID;
				$recipientEmail = $to_client;
				$senderEmail = isset($_SESSION['email_send']) || $_SESSION['email_send'] != null ? $_SESSION['email_send'] : 'support@veloracrm.com';
				$data = array(
					'personalizations' => array(
						array(
							'to' => array(
								array('email' => $recipientEmail)
							)
						)
					),
					'from' => array(
						'email' => $senderEmail
					),
					'subject' => $subject_client,
					'content' => array(
						array(
							'type' => 'text/html', // Corrected content type
							'value' => $message_client
						)
					)
				);
				$ch = curl_init('https://api.sendgrid.com/v3/mail/send');
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
				curl_setopt($ch, CURLOPT_HTTPHEADER, array(
					'Authorization: Bearer ' . $apiKey,
					'Content-Type: application/json'
				));

				$response = curl_exec($ch);
				$statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Get the HTTP status code
				curl_close($ch);

				if ($statusCode === 202) {
					return true;
				} else {
					return false;
				}
			} catch (\Exception $e) {
				$result = array('status' => 1, 'message' => "Message could not be sent. Mailer Error: ");
				echo  json_encode($result);
				return false;
			}
		endif;
		if ($_SESSION['mail_type'] == 'phpmailer' && $_SESSION['maileremail'] != null) :
			$mail = new PHPMailer(true);
			try {
				// $mail->isSMTP();
				$mail->Host = $_SESSION['host'];
				// $mail->SMTPAuth = true;
				$mail->Username = $_SESSION['maileremail'];
				$mail->Password = $_SESSION['mailerpassword'];
				$mail->SMTPSecure = $_SESSION['security']; // Enable TLS encryption; 'ssl' also accepted
				$mail->Port = $_SESSION['port']; // TCP port to connect to
				$mail->setFrom($_SESSION['maileremail']);
				$mail->addAddress($to_client);
				$mail->isHTML(true);
				$mail->Subject = $subject_client;
				$mail->Body = $message_client;
				return ($mail->send()) ? true : false;
			} catch (\Exception $e) {
				$result = array('status' => 1, 'message' => "Message could not be sent. Mailer Error: ");
				echo  json_encode($result);
				return false;
			}
		endif;
	}


	public function login_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[5]');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['email'] = $information['email'];
		$this->data['password'] = md5($information['password']);


		$isAvailable = $this->Agent_model->login_submit($this->data);

		if (sizeof($isAvailable) > 0) {
			if (!$isAvailable[0]['status']) {
				$errors = array('error' => '<p>Your account is blocked!.</p>');
				print_r(json_encode($errors));
				exit;
			}

			$this->data['last_logged_in'] = $this->__currentdatetime;
			$this->data['id'] = $isAvailable[0]['id'];;

			$res = $this->Agent_model->update_last_login($this->data);

			$_SESSION['agent_id'] = $isAvailable[0]['id'];
			$_SESSION['agent_email'] = $isAvailable[0]['email'];
			$_SESSION['agent_username'] = $isAvailable[0]['fullname'];
			$_SESSION['agent_logo'] = $isAvailable[0]['logo_image'];
			$_SESSION['agent_project'] = $isAvailable[0]['project_id'];
			$_SESSION['agent_profile_picture'] = $isAvailable[0]['profile_picture'];
			$_SESSION['agent_phone'] = $isAvailable[0]['buy_phonenumber'];
			$_SESSION['agent_app_sid'] = $isAvailable[0]['contact_number_appsid'];

			$_SESSION['agent_email_balance'] = $isAvailable[0]['email_balance'];
			$_SESSION['agent_sms_balance'] = $isAvailable[0]['sms_balance'];
			$_SESSION['agent_call_balance'] = $isAvailable[0]['call_balance'];


			$_SESSION['agent_demo'] = $isAvailable[0]['is_demo'];	
			$_SESSION['agent_demo_end_date'] = $isAvailable[0]['demo_end_date'];	
			$_SESSION['mail_type'] = $isAvailable[0]['mail_type'];
			$_SESSION['maileremail'] = $isAvailable[0]['maileremail'];
			$_SESSION['mailerpassword'] = $isAvailable[0]['password'];
			$_SESSION['port'] = $isAvailable[0]['port'];
			$_SESSION['host'] = $isAvailable[0]['host'];
			$_SESSION['security'] = $isAvailable[0]['security'];
			$_SESSION['email_send'] = $isAvailable[0]['email_send'];
			$_SESSION['apikeysendgrid'] = $isAvailable[0]['apikeysendgrid'];
			$_SESSION['project_email'] = $isAvailable[0]['project_email'];

			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Combination Does Not Exists!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function logout()
	{
		unset($_SESSION['agent_id']);
		header("Location: " . base_url() . 'agent-login');
	}

	public function welcome()
	{
		$this->checksession();
		$this->load->view('welcome_view');
	}

	public function leads()
	{
		$this->checksession();
		$this->data['data'] = $this->Agent_model->get_agent_leads_by_id($_SESSION['agent_id']);
		$this->data['template'] = $this->Agent_model->get_agent_email_templates_by_agent_id($_SESSION['agent_id']);
		$this->load->view('agent_leads_view', $this->data);
	}

	public function import_leads()
	{
		$this->checksession();
		$this->data['projects'] = $this->Agent_model->get_project_by_agent_project($_SESSION['agent_project']);
		$this->load->view('agent_import_leads_view', $this->data);
	}

	public function edit_leads_view()
	{
		$this->checksession();
		require_record_in_project('leads', $this->uri->segment(2), $_SESSION['agent_project'], 'agent-leads-view');
		$this->checksession();
		$this->data['data'] = $this->Agent_model->get_leads_by_id($this->uri->segment(2));
		$this->data['lead_statuses'] = $this->Agent_model->get_lead_statuses();
		$this->data['countries'] = $this->Agent_model->get_countries();
		// $this->data['cities'] = $this->Agent_model->get_cities();
		$this->data['projects'] = $this->Agent_model->get_project_by_agent_project($_SESSION['agent_project']);
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'agent-leads-view');
			exit;
		}
		$this->load->view('agent-lead-detail', $this->data);
	}


	public function edit_leads_submit()
	{

		//    VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'required|numeric');
		$this->form_validation->set_rules('first_name', 'First Name', 'required');
		$this->form_validation->set_rules('last_name', 'Last Name', 'required');
		$this->form_validation->set_rules('lead_source', 'Lead Sorce', 'trim');
		$this->form_validation->set_rules('phone_number', 'Phone Number', 'required');
		$this->form_validation->set_rules('lead_project_id', 'Lead Project', 'required|numeric');
		$this->form_validation->set_rules('remarks', 'Remarks', 'trim');
		$this->form_validation->set_rules('country', 'Country', 'trim|numeric');
		$this->form_validation->set_rules('city', 'City', 'trim|numeric');
		$this->form_validation->set_rules('address', 'Address', 'trim');
		$this->form_validation->set_rules('zip', 'Zip', 'trim|numeric');
		$this->form_validation->set_rules('lead_status', 'Lead Status', 'required|numeric');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}
		$information = $this->security->xss_clean($this->input->post());
		
		$this->data['id'] = $information['id'];
		$this->data['first_name'] = $information['first_name'];
		$this->data['last_name'] = $information['last_name'];
		$this->data['phone_number'] = $information['phone_number'];
		$this->data['lead_project_id'] = $information['lead_project_id'];
		$this->data['lead_status_id'] = $information['lead_status'];
		$this->data['email'] = $information['email'];
		$this->data['lead_source'] = $information['lead_source'] ? $information['lead_source'] : null;
		$this->data['remarks'] = $information['remarks'] ? $information['remarks'] : null;
		$this->data['country'] = $information['country'] ? $information['country'] : null;
		$this->data['city'] = $information['city'] ? $information['city'] : null;
		$this->data['address'] = $information['address'] ? $information['address'] : null;
		$this->data['zip'] = $information['zip'] ? $information['zip'] : null;
		

		// GET FIRST ADMIN BY AGENT

		$result = $this->Agent_model->get_customer_by_agent($_SESSION['agent_id']);

		if(sizeof($result) < 1){
			$errors = array('error' => '<p>Customer Not Found!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		$this->data['updated_by'] = $result[0]['agent_customer'];


		$result = $this->Agent_model->edit_leads_submit($this->data);

		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function import_leads_submit()
	{
		//	VALIDATE FORM
		$this->form_validation->set_rules('first_name[]', 'First Name', 'required');
		$this->form_validation->set_rules('last_name[]', 'Last Name', 'required');
		$this->form_validation->set_rules('phone_number[]', 'Phone Number', 'required');
		$this->form_validation->set_rules('email[]', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('lead_project_id', 'Project Name', 'required|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$unique_no = date('dmy', time()) . rand(111111, 999999);
		$information = $this->security->xss_clean($this->input->post());
		$insert = [];
		$i = 0;

		// GET FIRST ADMIN BY AGENT

		$result = $this->Agent_model->get_customer_by_agent($_SESSION['agent_id']);

		if(sizeof($result) < 1){
			$errors = array('error' => '<p>Customer Not Found!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		foreach ($information['first_name'] as $row) {
			$arr = array(
				'chunk' => $unique_no,
				'first_name' => $information['first_name'][$i],
				'last_name' => $information['last_name'][$i],
				'phone_number' => $information['phone_number'][$i],
				'email' => $information['email'][$i],
				'assign_to' => $_SESSION['agent_id'],
				'lead_project_id' => $information['lead_project_id'],
				'created_by' => $result[0]['agent_customer'],
				'created_at' => $this->__currentdatetime,
			);
			$i++;
			array_push($insert, $arr);
		}
		$result = $this->Agent_model->import_leads_submit($insert);
		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function calender()
	{
		$this->checksession();
		$this->data['data'] = $this->Agent_model->get_agent_tasks_by_id($_SESSION['agent_id']);
		$this->data['leadstasksdata'] = $this->Agent_model->get_agent_leads_tasks_by_id($_SESSION['agent_id']);
		$this->load->view('agent_calendar_view', $this->data);
	}

	public function update_settings()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('fullname', 'fullname', 'required|trim|alpha_numeric_spaces');
		$this->form_validation->set_rules('password', 'Password', 'trim|min_length[5]');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $_SESSION['agent_id'];
		$this->data['fullname'] = $information['fullname'];
		if ($information['password']) {
			$this->data['password'] = md5($information['password']);
		}


		if ($_FILES["logo"]["tmp_name"]) {
			//VALIDATE EXTENSION
			$ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
			if (!in_array($ext, $this->allowed_extensions)) {
				$errors = array('error' => '<p>Incorrect file format!</p>');
				print_r(json_encode($errors));
				exit;
			}
			//VALIDATE FILE SIZE
			$filesize = $_FILES["logo"]["size"];
			$maxsize = 5 * 1024 * 1024;
			if ($filesize > $maxsize) {
				$errors = array('error' => '<p>File is too large to upload!</p>');
				print_r(json_encode($errors));
				exit;
			}
			$temp = explode(".", $_FILES["logo"]["name"]);
			$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);
			$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/profile_picture/' . $newfilename;
			if (!move_uploaded_file($_FILES['logo']['tmp_name'], $uploaddir)) {
				$errors = array('error' => '<p>Error while uploading profile image!</p>');
				print_r(json_encode($errors));
				exit;
			} else {
				$this->data['profile_picture'] = $newfilename;
			}
		}

		$result = $this->Agent_model->edit_settings_submit($this->data);

		if ($result) {
			$_SESSION['agent_profile_picture'] = $newfilename;
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}


	public function mark_completed()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'required|trim|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

			$information = $this->security->xss_clean($this->input->post());
			$this->data['id'] = $information['id'];
			
			if($information['lead_id'] != 0)
				$result = $this->Agent_model->mark_completed_lead_task($information);
			else
				$result = $this->Agent_model->mark_completed($this->data);


			$datas = $this->Agent_model->get_email_assign_by_id($information['id']);

			if(sizeof($datas) > 0){
				$mail_config['to'] = $datas[0]['customeremail'];
				$mail_config['from'] = 'no-reply@veloracrm.com';
				$mail_config['subject'] = 'Task Completed';
				$mail_config['message'] = "Task has been marked as completed by an Agent: " . $datas[0]['agentemail'] . " At: " . $this->__currentdatetime;;
		
				$this->send_email($mail_config);
			}

			if ($result) {
				$success = array('success' => 1);
				print_r(json_encode($success));
				exit;
			} else {
				$errors = array('error' => '<p>Error while saving record!.</p>');
				print_r(json_encode($errors));
				exit;
			}
	}

	public function update_call_lead()
	{
		$this->require_paid(true);
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'id', 'required|trim|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['id'];

		$record = $this->Agent_model->get_balances_by_project($_SESSION['agent_project']);
		if (!sizeof($record) || $record[0]['call_balance'] <= 0) {
			$errors = array('error' => 'Insufficient Balance To Make Call Please Recharge!.');
			print_r(json_encode($errors));
			exit;
		}

		$result = $this->Agent_model->reduce_call_balance($_SESSION['agent_project']);
		if (!$result) {
			$errors = array('error' => 'Error while saving record!.');
			print_r(json_encode($errors));
			exit;
		}

		// LOG
		$last_log = $this->Agent_model->get_lead_by_id($this->data['id']);
		if ($last_log['log']) {
			$last_log = json_decode($last_log['log'], true);
		} else {
			$last_log = [];
		}

		$obj = new stdClass();
		$obj->heading = "Call has been sent";
		$obj->message = "Lead has been called by agent";
		$obj->affected_by = $_SESSION['agent_email'];
		$obj->affected_at = $this->__currentdatetime;
		array_push($last_log, $obj);
		$this->data['log'] = json_encode($last_log);


		$result = $this->Agent_model->update_call_lead($this->data);

		// INSERT CALL LOG
		$insert['lead_id'] =  $information['id'];
		$insert['created_at'] =  $this->__currentdatetime;
		$result = $this->Agent_model->insert_call_log($insert);


		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function send_email_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('html', 'Text', 'required|trim');
		$this->form_validation->set_rules('leadid', 'Lead', 'required|trim|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['leadid'];
		$this->data['email'] = $information['email'];
		$this->data['html'] = $information['html'];

		$record = $this->Agent_model->get_balances_by_project($_SESSION['agent_project']);
		if (!sizeof($record) || $record[0]['email_balance'] <= 0) {
			$errors = array('error' => 'Insufficient Balance To Send Email Please Recharge!.');
			print_r(json_encode($errors));
			exit;
		}

		$result = $this->Agent_model->reduce_email_balance($_SESSION['agent_project']);
		if (!$result) {
			$errors = array('error' => 'Error while saving record!.');
			print_r(json_encode($errors));
			exit;
		}

		// LOG
		$last_log = $this->Agent_model->get_lead_by_id($this->data['id']);
		if ($last_log['log']) {
			$last_log = json_decode($last_log['log'], true);
		} else {
			$last_log = [];
		}

		$obj = new stdClass();
		$obj->heading = "Email has been sent";
		$obj->message = "Lead has been emailed by agent";
		$obj->affected_by = $_SESSION['agent_email'];
		$obj->affected_at = $this->__currentdatetime;
		array_push($last_log, $obj);
		$this->data['log'] = json_encode($last_log);

		$result = $this->Agent_model->update_call_lead($this->data);

		$mail_config['to'] = $this->data['email'];
		$mail_config['from'] = 'no-reply@veloracrm.com';
		$mail_config['subject'] = 'Email';
		$mail_config['message'] = $this->data['html'];

		$this->send_email($mail_config);

		$insert['lead_id'] = $information['leadid'];
		$insert['email'] = $information['html'];
		$insert['created_at'] = $this->__currentdatetime;	

		$result = $this->Agent_model->insert_email_log($insert);

		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	
	public function forgot_password()
	{
		$this->load->view('forgot_password_view');
	}

	
	public function agent_settings()
	{
		$this->checksession();
		$this->data['data'] = $this->Agent_model->get_agent_details_by_id($_SESSION['agent_id']);
		// $this->data['packages'] = $this->Admin_model->get_active_packages();
		$this->load->view('agent_settings_view', $this->data);
	}

	public function forgot_password_submit()
	{
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$arr['email'] = $information['email'];

		$result = $this->Agent_model->get_agent_by_email($arr['email']);

		if (sizeof($result) == 0) {
			$errors = array('error' => '<p>No email exist with this email!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		$arr['password'] = md5($information['password']);
		$arr['expire'] = date('Y-m-d H:i:s', strtotime('+5 minutes'));

		$encrypted = $this->encryption->encrypt(json_encode($arr));

		$mail_config['to'] = $arr['email'];
		$mail_config['from'] = 'no-reply@veloracrm.com';
		$mail_config['subject'] = 'Reset Password';
		$mail_config['message'] = '<a href="' . base_url() . "agent-reset-password?reset_token=" . urlencode($encrypted) . '" >Click here to reset</a>';
		// $mail_config['message'] .= '<br>Enc '.$encrypted.'';
		// $mail_config['message'] .= '<br>URLENCODE '.urlencode($encrypted);
		// $mail_config['message'] .= '<br>URLDECODE '.urldecode(urlencode($encrypted));
		// $mail_config['message'] .= '<br>DIRECTDECRYPT '. $this->encryption->decrypt($encrypted);
		// $mail_config['message'] .= '<br>URLDECRYPT '. $this->encryption->decrypt(urldecode(urlencode($encrypted)));

		if ($this->send_email($mail_config)) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function reset_password()
	{
		$reset_token = $this->input->get('reset_token');
		$data = $this->encryption->decrypt($reset_token);

		if (!$data) {
			header("Location: " . base_url() . 'agent-login?msg=Reset Token Required');
			exit;
		}

		$data_arr = json_decode($data);


		if (!$data_arr->email || !$data_arr->password || !$data_arr->expire) {
			header("Location: " . base_url() . 'agent-login?msg=Missing Parameters');
			exit;
		}

		$currenttime = time();
		$expire_timestamp = strtotime($data_arr->expire);
		if ($expire_timestamp < $currenttime) {
			header("Location: " . base_url() . 'agent-login?msg=Token Expired');
			exit;
		}

		$update['email'] = $data_arr->email;
		$update['password'] = $data_arr->password;

		$result = $this->Agent_model->reset_password($update);

		if ($result) {
			header("Location: " . base_url() . 'agent-login?msg=Successfully Reset');
			exit;
		} else {
			header("Location: " . base_url() . 'agent-login?msg=Error while reset password');
			exit;
		}
	}


	public function get_email_template_by_id()
	{
		$this->checksession();
		$this->form_validation->set_rules('id', 'ID', 'required|numeric');
		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}
		$information = $this->security->xss_clean($this->input->post());

		$this->data['data'] = $this->Agent_model->get_email_template_by_id($information['id']);
		echo json_encode($this->data['data']);
		// $this->load->view('edit_task_view', $this->data);
	}


	public function lead_track()
	{
		$this->checksession();
		require_record_in_project('leads', $this->uri->segment(2), $_SESSION['agent_project'], 'agent-leads-view');
		$this->checksession();
		$this->data['data'] = $this->Agent_model->get_lead_by_id($this->uri->segment(2));
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'agent-leads-manage');
			exit;
		}
		$this->load->view('lead_track_view.php', $this->data);
	}

	/** Sends from the company's own Twilio number, like the client side does. */
	public function sendSMS($phone, $sms)
	{
		if (empty($_SESSION['agent_phone'])) {
			print_r(json_encode(array('error' => '<p>Your company has no phone number yet. Ask your account owner to add one.</p>')));
			exit;
		}
		try {
			$client = new Client($this->accountSid, $this->authToken);
			$message = $client->messages->create('+' . ltrim($phone, '+'), array(
				'from' => $_SESSION['agent_phone'],
				'body' => $sms,
			));
			return $message->sid;
		} catch (\Exception $e) {
			print_r(json_encode(array('error' => '<p>Error while sending SMS: ' . html_escape($e->getMessage()) . '</p>')));
			exit;
		}
	}

	public function send_sms_submit()
	{
		$this->require_paid(true);
		//VALIDATE FORM
		$this->form_validation->set_rules('sms', 'sms', 'required|trim');
		$this->form_validation->set_rules('phone', 'phone', 'required|trim|numeric');
		$this->form_validation->set_rules('leadid', 'Lead', 'required|trim|numeric');


		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());

		$this->data['id'] = $information['leadid'];
		$this->data['sms'] = $information['sms'];
		$this->data['phone'] = $information['phone'];

		$record = $this->Agent_model->get_balances_by_project($_SESSION['agent_project']);
		if (!sizeof($record) || $record[0]['sms_balance'] <= 0) {
			$errors = array('error' => 'Insufficient Balance To Sent SMS Please Recharge!.');
			print_r(json_encode($errors));
			exit;
		}

		$result = $this->Agent_model->reduce_sms_balance($_SESSION['agent_project']);
		if (!$result) {
			$errors = array('error' => 'Error while saving record!.');
			print_r(json_encode($errors));
			exit;
		}

		// LOG
		$last_log = $this->Agent_model->get_lead_by_id($this->data['id']);
		if ($last_log['log']) {
			$last_log = json_decode($last_log['log'], true);
		} else {
			$last_log = [];
		}


		$sid = $this->sendSMS($information['phone'],$information['sms']);


		$obj = new stdClass();
		$obj->heading = "SMS has been sent";
		$obj->message = $information['sms'];
		$obj->affected_by = $_SESSION['agent_email'];
		$obj->affected_at = $this->__currentdatetime;
		array_push($last_log, $obj);
		$this->data['log'] = json_encode($last_log);

		$params['id'] = $this->data['id'];
		$params['log'] = $this->data['log'];

		$result = $this->Agent_model->update_call_lead($params);
		$sms_log['lead_id'] = $information['leadid'];
		$sms_log['sms'] = $information['sms'];
		$sms_log['sid'] = $sid;
		
		$result = $this->Agent_model->insert_sms_log($sms_log);

		// $mail_config['to'] = $this->data['email'];
		// $mail_config['from'] = 'no-reply@veloracrm.com';
		// $mail_config['subject'] = 'Email';
		// $mail_config['message'] = $this->data['html'];

		// $this->send_email($mail_config);
		
		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function lead_sms()
	{
		$this->checksession();
		$this->data['data'] = $this->Agent_model->get_sms_by_lead_id($this->uri->segment(2));
		
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'agent-leads-view');
			exit;
		}
		$this->load->view('agent-sms-manage.php', $this->data);
	}

	public function make_call_lead()
	{
		$this->require_paid(false);
		$this->checksession();
		$this->data['leadid'] = $this->input->get('leadid');
		$this->data['phone'] = $this->input->get('phone');
		if (empty($this->data['leadid']) || empty($this->data['phone'])) {
			echo "Something bad happened";
			exit;
		}
		$this->load->view('make_call_lead.php', $this->data);
	}

	public function add_email_template_submit()
	{
		// Validate form
		$this->form_validation->set_rules('template_name', 'Template', 'required|trim');
		$this->form_validation->set_rules('subject', 'Subject Email', 'required|trim');
		$this->form_validation->set_rules('template_html', 'Template Email', 'required|trim');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			echo json_encode($errors); // Use echo instead of print_r for JSON response
			exit;
		}

		// Prepare data
		$information = $this->security->xss_clean($this->input->post());
		$template_name = $information['template_name'];
		$subject = $information['subject'];
		$template_html = $information['template_html'];
		$created_at = $this->__currentdatetime;

		// GET FIRST ADMIN BY AGENT

		$result = $this->Agent_model->get_customer_by_agent($_SESSION['agent_id']);

		if(sizeof($result) < 1){
			$errors = array('error' => '<p>Customer Not Found!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		$created_by = $result[0]['agent_customer'];
		$agent_id = $_SESSION['agent_id'];


		// Add email template to the database
		$result = $this->Agent_model->add_email_template_submit(compact('template_name', 'subject', 'template_html', 'created_by', 'agent_id', 'created_at'));

		// Send email
		// $mail_config = array(
		// 	'to' => 'shahzaibanjum125@gmail.com',
		// 	'from' => 'no-reply@veloracrm.com',
		// 	'subject' => $subject,
		// 	'message' => $template_html
		// );
		// $this->send_email($mail_config);

		// Generate response
		if ($result) {
			$success = array('success' => 1);
			echo json_encode($success); // Use echo instead of print_r for JSON response
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!</p>');
			echo json_encode($errors); // Use echo instead of print_r for JSON response
			exit;
		}
	}

	public function add_email_template()
	{
		$this->checksession();
		$this->load->view('add_email_template_view');
	}


	public function email_template_manage()
	{
		$this->checksession();
		$this->data['data'] = $this->Agent_model->get_agent_email_template_by_project($_SESSION['agent_project']);
		$this->load->view('agent_email_template_view.php', $this->data);
	}

	
	public function edit_email_template_view()
	{
		$this->checksession();
		require_record_in_project('email_template', $this->uri->segment(2), $_SESSION['agent_project'], 'agent-email-template-manage');
		$this->checksession();
		$this->data['data'] = $this->Agent_model->get_tempalte_by_id($this->uri->segment(2));
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'agent-email-template-manage');
			exit;
		}
		$this->load->view('edit_email_template_view', $this->data);
	}

	public function edit_email_template_submit()
	{
		//    VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'required|numeric');
		$this->form_validation->set_rules('template_name', 'First Name', 'required');
		$this->form_validation->set_rules('subject', 'Last Name', 'required');
		$this->form_validation->set_rules('template_html', 'Phone Number', 'required');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]');
		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}
		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['id'];
		$this->data['template_name'] = $information['template_name'];
		$this->data['subject'] = $information['subject'];
		$this->data['template_html'] = htmlspecialchars($information['template_html']);
		$this->data['status'] = $information['status'];
		$this->data['updated_at'] = $this->__currentdatetime;

		// GET FIRST ADMIN BY AGENT

		$result = $this->Agent_model->get_customer_by_agent($_SESSION['agent_id']);

		if(sizeof($result) < 1){
			$errors = array('error' => '<p>Customer Not Found!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		$this->data['updated_by'] = $result[0]['agent_customer'];

		
		$result = $this->Agent_model->edit_email_template_submit($this->data);
		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function connect_email()
	{
		$this->checksession();
		$this->data['mailer'] = $this->Agent_model->get_mail_connector();
		$this->load->view('agent_connect_email_view.php', $this->data);
	}

	public function connect_email_submit()
	{
		//VALIDATE FORM

		$this->form_validation->set_rules('type', 'Type', 'required');
		if ($this->input->post('type') == 'phpmailer') {
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('password', 'Password', 'required');
			$this->form_validation->set_rules('port', 'Port', 'required|numeric|max_length[4]');
			$this->form_validation->set_rules('host', 'Host', 'required');
			$this->form_validation->set_rules('security', 'Security', 'required|in_list[tls,ssl]');
		} else if ($this->input->post('type') == 'sendgrid') {
			$this->form_validation->set_rules('email_send', 'Sendgrid Email', 'required|valid_email');
			$this->form_validation->set_rules('apikeysendgrid', 'Sendgrid ApiKey', 'required');
		}

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['mail_type'] = $information['type'];
		$this->data['maileremail'] = $information['email'];
		$this->data['smtp_password'] = $information['password'];
		$this->data['port'] = $information['port'];
		$this->data['host'] = $information['host'];
		$this->data['security'] = $information['security'];
		$this->data['email_send'] = $information['email_send'];
		$this->data['apikeysendgrid'] = $information['apikeysendgrid'];
		$this->data['connected_at'] = $this->__currentdatetime;

		$result = $this->Agent_model->connect_email($this->data);

		$mail_config['to'] = $information['email'];
		$mail_config['from'] = 'no-reply@veloracrm.com';
		$mail_config['subject'] = 'Connection Successfull';
		$mail_config['message'] = '<h1>This email address has been successfully conneted to Velora CRM</h1>';

		$this->send_email($mail_config);

		if ($result) {

			$_SESSION['mail_type'] = $this->data['mail_type'];
			$_SESSION['maileremail'] = $this->data['maileremail'];
			$_SESSION['mailerpassword'] = $this->data['smtp_password'];
			$_SESSION['port'] = $this->data['port'];
			$_SESSION['host'] = $this->data['host'];
			$_SESSION['security'] = $this->data['security'];
			$_SESSION['email_send'] = $this->data['email_send'];
			$_SESSION['apikeysendgrid'] = $this->data['apikeysendgrid'];

			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function add_task_comment()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'required|trim|numeric');
		$this->form_validation->set_rules('lead_id', 'ID', 'required|trim|numeric');
		$this->form_validation->set_rules('comments', 'Comments', 'required|trim');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$update['id'] = $information['id'];
		$update['lead_id'] = $information['lead_id'];

		$message = "<h2>Hello Agent,</h2><br>";
		$message .= "<p>There has been new activity on a task by " . $_SESSION['agent_username'] . ". For detailed information on the updates, please check the CRM.</p>";
		$message .= "<br><br><h3>Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $_SESSION['project_email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "Bulk Leads Added to the CRM.";
		$mail_config['message'] = $message;

		$send_email = $this->sendActivityEmail($mail_config);

		

		if($update['lead_id'] != 0){
			$task = $this->Agent_model->get_lead_task_by_id($update);

			$comments = json_decode($task['comments']);
			$comments_arr = array(
				"username" => $_SESSION['agent_username'],
				"comment" => $information['comments']
			);
			array_push($comments,$comments_arr);

			$update['comments'] = json_encode($comments);
			$result = $this->Agent_model->add_lead_task_comments($update);
		}else{
			$task = $this->Agent_model->get_agent_task_by_id($update);

			$comments = json_decode($task['comments']);
			$comments_arr = array(
				"username" => $_SESSION['agent_username'],
				"comment" => $information['comments']
			);
			array_push($comments, $comments_arr);
			unset($update['lead_id']);
			$update['comments'] = json_encode($comments);
			$result = $this->Agent_model->add_agent_task_comments($update);
		}
		


		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}
	
	public function add_task_view()
	{
		$this->load->view('add_task_view');
	}

	public function add_task_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('task_heading', 'Task Heading', 'required');
		$this->form_validation->set_rules('task_description', 'Task Description', 'required');
		$this->form_validation->set_rules('color', 'Color', 'required');
		$this->form_validation->set_rules('from_date', 'From Date', 'required');
		$this->form_validation->set_rules('to_date', 'To Date', 'required');
		// $this->form_validation->set_rules('assign_to', 'Assign', 'required|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());

		if ($information['from_date'] > $information['to_date']) {
			$errors = array('error' => '<p>From Date cannot be greater than To Date.</p>');
			print_r(json_encode($errors));
			exit;
		}

		$this->data['task_heading'] = $information['task_heading'];
		$this->data['task_description'] = $information['task_description'];
		$this->data['color'] = $information['color'];
		$this->data['from_date'] = $information['from_date'];
		$this->data['to_date'] = $information['to_date'];
		$this->data['assign_to'] = $_SESSION['agent_id'];
		$this->data['assign_by'] = $_SESSION['agent_id'];
		$this->data['is_agent_task'] = 1;
		$this->data['created_by'] = 0;
		$this->data['created_at'] = $this->__currentdatetime;


		$result = $this->Agent_model->add_task_submit($this->data);
		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

}
