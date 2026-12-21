<?php
defined('BASEPATH') or exit('No direct script access allowed');

require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/Exception.php';
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/PHPMailer.php';
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/SMTP.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


require $_SERVER["DOCUMENT_ROOT"] . '/application/libraries/Twilio/autoload.php';
// require $_SERVER["DOCUMENT_ROOT"] . '/application/libraries/Twilio/Jwt/TaskRouter/WorkerCapability.php';

use Twilio\Rest\Client;
use Twilio\Jwt\ClientToken;
use Twilio\Jwt\AccessToken;
use Twilio\Jwt\Grants\VoiceGrant;
// use Twilio\jwt\TaskRouter\WorkerCapability;


class Customer extends MX_Controller
{

	private $data;
	private $allowed_extensions;
	private $Twillo_client;
	private $capability;
	private $appSid;
	private $accountSid;
	private $authToken;

	function __construct()
	{
		parent::__construct();

		date_default_timezone_set("Asia/Karachi");
		$this->load->model('Customer_model');
		$this->allowed_extensions = array('jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'docx', 'pdf', 'webp');
		$this->__currentdatetime = date("Y-m-d H:i:s", time());
		if (isset($_SESSION['customer_project'])) {
			$_SESSION['customer_balances'] = $this->Customer_model->get_customer_balances_by_project($_SESSION['customer_project']);
		}

		// Twilio credentials come from application/config/credentials.php (see constants.php).
		$this->accountSid = TWILIO_ACCOUNT_SID;
		$this->authToken = TWILIO_AUTH_TOKEN;
		$this->appSid = TWILIO_APP_SID;
		// Only build the client when configured: the SDK throws without credentials.
		$this->Twillo_client = ($this->accountSid && $this->authToken) ? new Client($this->accountSid, $this->authToken) : null;
		// $this->capability = new WorkerCapability($accountSid, $authToken);
		// var_dump($this->capability );
		// exit;
		// $this->capability = new AccessToken(
		// 	$accountSid,
		// 	$authToken,
		// 	'TwilioCapabilityToken',
		// 	3600,
		// 	$this->appSid
		// );
	}


	public function checksession()
	{
		if (empty($_SESSION['customer_id'])) {
			header("Location: " . base_url() . 'customer-login?msg=Please Login First');
			exit;
		}
		// Re-read the plan on every request so an admin's change, or an expiry, applies immediately.
		$project = plan_project($_SESSION['customer_project']);
		$_SESSION['customer_plan'] = plan_state($project);
		$_SESSION['customer_plan_days_left'] = plan_days_left($project);
		if (!plan_is_active($_SESSION['customer_plan'])) {
			header("Location: " . base_url() . 'customer-plan');
			exit;
		}
	}

	/**
	 * Calls, SMS and phone numbers (Twilio) are for paid plans only.
	 * $json: answer an AJAX endpoint with {"error": ...} instead of redirecting a page to the plan screen.
	 */
	private function require_paid($json = true)
	{
		$this->checksession();
		if ($_SESSION['customer_plan'] !== 'paid') {
			$error = 'Calls, SMS and phone numbers are available on paid plans. Contact ' . SUPPORT_EMAIL . ' to upgrade.';
			$reason = 'paid';
		} elseif (!$this->Twillo_client) {
			$error = 'Calling and SMS are not configured on this server yet.';
			$reason = 'twilio';
		} else {
			return;
		}
		if ($json) {
			print_r(json_encode(array('error' => $error)));
			exit;
		}
		header("Location: " . base_url() . 'customer-plan?feature=' . $reason);
		exit;
	}

	public function index()
	{
		$this->load->view('login_view');
	}

	public function leaddetail()
	{
		$this->checksession();
		require_record_in_project('leads', $this->uri->segment(2), $_SESSION['customer_project'], 'customer-leads-manage');
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_leads_by_id($this->uri->segment(2));
		$this->data['lead_statuses'] = $this->Customer_model->get_lead_statuses();
		$this->data['countries'] = $this->Customer_model->get_countries();
		// $this->data['cities'] = $this->Customer_model->get_cities();
		$this->data['projects'] = $this->Customer_model->get_project_by_customer_project($_SESSION['customer_project']);
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-leads-manage');
			exit;
		}
		$this->load->view('customer-lead-detail', $this->data);
	}

	/** Plan status page: trial countdown, active package, or "trial ended, contact us". */
	public function plan()
	{
		if (empty($_SESSION['customer_id'])) {
			header("Location: " . base_url() . 'customer-login?msg=Please Login First');
			exit;
		}
		$project = plan_project($_SESSION['customer_project']);
		$this->data['project'] = $project;
		$this->data['state'] = plan_state($project);
		$this->data['days_left'] = plan_days_left($project);
		$this->data['customer'] = $this->Customer_model->get_customer_details_by_id($_SESSION['customer_id']);
		$this->data['feature'] = $this->input->get('feature');
		$this->load->view('plan_view', $this->data);
	}

	public function getting_started()
	{
		$this->load->view('customer_getting_started');
	}

	public function forgot_password()
	{
		$this->load->view('forgot_password_view');
	}

	public function register()
	{
		$this->load->view('register_view');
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

	public function send_email($params)
	{
		if (!MAIL_ENABLED) { log_message('debug', 'MAIL_ENABLED is off, not sending: ' . __FUNCTION__); return true; } // see config/credentials.php
		$_SESSION['mail_type'] = isset($_SESSION['mail_type']) || $_SESSION['mail_type'] !== null ? $_SESSION['mail_type'] : 'sendgrid';
		$_SESSION['apikeysendgrid'] = isset($_SESSION['apikeysendgrid']) || $_SESSION['apikeysendgrid'] !== null ? $_SESSION['apikeysendgrid'] : API_KEY_SENDGRID;
		$_SESSION['email_send'] = isset($_SESSION['email_send']) || $_SESSION['email_send'] !== null ? $_SESSION['email_send'] : 'support@veloracrm.com';
		// $_SESSION['mailerpassword'] = isset($_SESSION['mailerpassword']) || $_SESSION['mailerpassword'] !== null? $_SESSION['mailerpassword'] : 'Z19!}m$Cj[1[';
		// $_SESSION['host'] = isset($_SESSION['host']) || $_SESSION['host'] !== null? $_SESSION['host'] : 'mail.asancrm.com';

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

	/** Public signup: creates the account on a free TRIAL_DAYS-day trial. No payment is taken here. */
	public function register_submit()
	{
		$this->form_validation->set_rules('fullname', 'Full Name', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('brokerage_name', 'Company Name', 'required|trim|max_length[150]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[customers_users.email]|is_unique[projects.email]',
			array('is_unique' => 'An account with this email already exists. Please sign in instead.'));
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('phone_number', 'Phone Number', 'required|trim|max_length[30]');
		$this->form_validation->set_rules('brokerage_website', 'Website', 'trim|valid_url');
		$this->form_validation->set_rules('terms', 'Terms', 'required', array('required' => 'Please accept the Terms of Use and Privacy Policy.'));

		if ($this->form_validation->run() == false) {
			print_r(json_encode(array('error' => validation_errors())));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$now = date('Y-m-d H:i:s');

		$project = array(
			'email' => $information['email'],
			'email_balance' => TRIAL_EMAIL_BALANCE,
			'sms_balance' => 0,
			'call_balance' => 0,
			'no_of_agents' => TRIAL_AGENTS,
			'is_demo' => 1,
			'demo_end_date' => date('Y-m-d H:i:s', strtotime('+' . TRIAL_DAYS . ' days')),
			'created_at' => $now,
		);
		$this->db->trans_start();
		$project_id = $this->Customer_model->register_project($project);
		$customer_id = $this->Customer_model->register_customer(array(
			'project' => $project_id,
			'pkg' => null,
			'fullname' => $information['fullname'],
			'brokerage_name' => $information['brokerage_name'],
			'brokerage_website' => $information['brokerage_website'] !== '' ? $information['brokerage_website'] : null,
			'email' => $information['email'],
			'password' => md5($information['password']),
			'phone_number' => $information['phone_number'],
			'status' => 1,
			'created_at' => $now,
		));
		$this->db->trans_complete();

		if (!$this->db->trans_status() || !$customer_id) {
			print_r(json_encode(array('error' => '<p>We could not create your account. Please try again.</p>')));
			exit;
		}

		$this->send_email(array(
			'to' => $information['email'],
			'from' => 'no-reply@veloracrm.com',
			'subject' => 'Welcome to ' . APP_NAME,
			'message' => '<h1>Welcome to ' . APP_NAME . '</h1><p>Your free ' . TRIAL_DAYS . '-day trial has started. '
				. 'When you are ready to continue, reply to this email or write to ' . SUPPORT_EMAIL . ' and we will set up your plan.</p>',
		));
		$this->send_email(array(
			'to' => ADMIN_NOTIFY_EMAIL,
			'from' => 'no-reply@veloracrm.com',
			'subject' => 'New trial signup: ' . $information['email'],
			'message' => '<p>' . html_escape($information['fullname']) . ' (' . html_escape($information['email']) . ', '
				. html_escape($information['phone_number']) . ') from ' . html_escape($information['brokerage_name'])
				. ' started a ' . TRIAL_DAYS . '-day trial.</p>',
		));

		// Sign the new client straight in.
		$account = $this->Customer_model->login_submit(array('email' => $information['email'], 'password' => md5($information['password'])));
		$this->set_customer_session($account[0]);
		print_r(json_encode(array('success' => 1, 'redirect' => base_url() . 'getting-started')));
		exit;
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

		$result = $this->Customer_model->get_customer_by_email($arr['email']);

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
		$mail_config['message'] = '<a href="' . base_url() . "customer-reset-password?reset_token=" . urlencode($encrypted) . '" >Click here to reset</a>';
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
			header("Location: " . base_url() . 'customer-login?msg=Reset Token Required');
			exit;
		}

		$data_arr = json_decode($data);


		if (!$data_arr->email || !$data_arr->password || !$data_arr->expire) {
			header("Location: " . base_url() . 'customer-login?msg=Missing Parameters');
			exit;
		}

		$currenttime = time();
		$expire_timestamp = strtotime($data_arr->expire);
		if ($expire_timestamp < $currenttime) {
			header("Location: " . base_url() . 'customer-login?msg=Token Expired');
			exit;
		}

		$update['email'] = $data_arr->email;
		$update['password'] = $data_arr->password;

		$result = $this->Customer_model->reset_password($update);

		if ($result) {
			header("Location: " . base_url() . 'customer-login?msg=Successfully Reset');
			exit;
		} else {
			header("Location: " . base_url() . 'customer-login?msg=Error while reset password');
			exit;
		}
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

		$timezone = $this->input->post('timeZone');
		if ($timezone && in_array($timezone, timezone_identifiers_list(), true)) {
			date_default_timezone_set($timezone);
		}
		$this->__currentdatetime = date("Y-m-d H:i:s", time());

		$information = $this->security->xss_clean($this->input->post());
		$isAvailable = $this->Customer_model->login_submit(array(
			'email' => $information['email'],
			'password' => md5($information['password']),
		));

		if (sizeof($isAvailable) == 0) {
			print_r(json_encode(array('error' => '<p>Incorrect email or password.</p>')));
			exit;
		}
		if (!$isAvailable[0]['status']) {
			print_r(json_encode(array('error' => '<p>Your account is blocked. Contact ' . SUPPORT_EMAIL . '.</p>')));
			exit;
		}

		$this->set_customer_session($isAvailable[0]);
		print_r(json_encode(array('success' => 1)));
		exit;
	}

	/** Session values the client area reads. $row is a Customer_model::login_submit() row. */
	private function set_customer_session($row)
	{
		$_SESSION['customer_id'] = $row['customer_id'];
		$_SESSION['customer_email'] = $row['email'];
		$_SESSION['project_email'] = $row['project_email'];
		$_SESSION['customer_fullname'] = $row['fullname'];
		$_SESSION['customer_project'] = $row['project'];
		$_SESSION['customer_profile_picture'] = $row['profile_picture'];
		$_SESSION['customer_logo'] = $row['logo_image'];
		$_SESSION['customer_phone'] = $row['buy_phonenumber'];
		$_SESSION['customer_phone_appsid'] = $row['contact_number_appsid'];
		$_SESSION['mail_type'] = $row['mail_type'];
		$_SESSION['maileremail'] = $row['maileremail'];
		$_SESSION['mailerpassword'] = $row['password'];
		$_SESSION['port'] = $row['port'];
		$_SESSION['host'] = $row['host'];
		$_SESSION['security'] = $row['security'];
		$_SESSION['email_send'] = $row['email_send'];
		$_SESSION['apikeysendgrid'] = $row['apikeysendgrid'];
		$_SESSION['customer_demo'] = $row['is_demo'];
		$_SESSION['customer_demo_end_date'] = $row['demo_end_date'];
		if ($row['facebook_access_token'] !== null) {
			$_SESSION['facebook_access_token'] = $row['facebook_access_token'];
			$_SESSION['token_expire_date'] = $row['token_expire_date'];
		}
	}

	public function logout()
	{
		unset($_SESSION['customer_id']);
		session_destroy();
		header("Location: " . base_url() . 'customer-login');
	}

	public function welcome()
	{
		$this->checksession();
		$this->load->view('welcome_view');
	}

	public function admins()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_admins_by_project($_SESSION['customer_project']);
		$this->load->view('customer_admins_view', $this->data);
	}

	public function add_admin()
	{
		$this->checksession();
		$this->load->view('add_admin_view.php');
	}

	public function getemaillogbyid()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'id', 'required');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}
		$information = $this->security->xss_clean($this->input->post());
		$result = $this->Customer_model->getemaillogbyid($information['id']);
		$res = array('message' => '' . $result['email'] . '');
		print_r(json_encode($res));
		exit;
	}

	public function add_admin_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[customers_users.email]|is_unique[projects.email]');
		$this->form_validation->set_rules('password', 'Password', 'required');
		$this->form_validation->set_rules('phone_number', 'Phone Number', 'required');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required|alpha_numeric_spaces');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['email'] = $information['email'];
		$this->data['password'] = md5($information['password']);
		$this->data['phone_number'] = $information['phone_number'];
		$this->data['fullname'] = $information['fullname'];
		$this->data['project'] = $_SESSION['customer_project'];
		$this->data['created_at'] = $this->__currentdatetime;

		$result = $this->Customer_model->add_admin_submit($this->data);

		$mail_config['to'] = $information['email'];
		$mail_config['from'] = 'no-reply@veloracrm.com';
		$mail_config['subject'] = 'Registration';
		$mail_config['message'] = '<h1>You are registered at Velora CRM</h1>';

		$this->send_email($mail_config);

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

	public function edit_admin()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_admin_via_id($this->uri->segment(2));
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-admins');
			exit;
		}
		$this->load->view('edit_admin_view.php', $this->data);
	}

	public function edit_admin_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'id', 'required|trim|numeric');
		$this->form_validation->set_rules('fullname', 'Fullname', 'required|trim|alpha_numeric_spaces');
		$this->form_validation->set_rules('password', 'Password', 'trim|min_length[5]');
		$this->form_validation->set_rules('phone_number', 'Password', 'required|trim');
		$this->form_validation->set_rules('status', 'Status', 'required|trim|in_list[0,1]');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['id'];
		$this->data['status'] = $information['status'];
		$this->data['fullname'] = $information['fullname'];
		$this->data['phone_number'] = $information['phone_number'];
		if ($information['password']) {
			$this->data['password'] = md5($information['password']);
		}

		$result = $this->Customer_model->edit_admin_submit($this->data);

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

	public function get_cities_via_countryiso()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('iso', 'iso', 'required');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$result = $this->Customer_model->get_cities($information['iso']);
		echo json_encode($result);
	}
	// BANTU
	public function update_settings()
	{
		// print_r($_SERVER["DOCUMENT_ROOT"]);
		// exit;
		//VALIDATE FORM
		$this->form_validation->set_rules('fullname', 'Fullname', 'required|trim|alpha_numeric_spaces');
		$this->form_validation->set_rules('phone_number', 'Password', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'trim|min_length[5]');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $_SESSION['customer_id'];
		$this->data['fullname'] = $information['fullname'];
		$this->data['phone_number'] = $information['phone_number'];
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

		if ($_FILES["logo_software"]["tmp_name"]) {
			//VALIDATE EXTENSION
			$ext = pathinfo($_FILES['logo_software']['name'], PATHINFO_EXTENSION);
			if (!in_array($ext, $this->allowed_extensions)) {
				$errors = array('error' => '<p>Incorrect file format!</p>');
				print_r(json_encode($errors));
				exit;
			}
			//VALIDATE FILE SIZE
			$filesize = $_FILES["logo_software"]["size"];
			$maxsize = 5 * 1024 * 1024;
			if ($filesize > $maxsize) {
				$errors = array('error' => '<p>File is too large to upload!</p>');
				print_r(json_encode($errors));
				exit;
			}
			$temp = explode(".", $_FILES["logo_software"]["name"]);
			$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);
			$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/profile_picture/' . $newfilename;
			if (!move_uploaded_file($_FILES['logo_software']['tmp_name'], $uploaddir)) {
				$errors = array('error' => '<p>Error while uploading profile image!</p>');
				print_r(json_encode($errors));
				exit;
			} else {
				$update['logo_image'] = $newfilename;
				$this->Customer_model->update_software_logo($update);
			}
		}

		$result = $this->Customer_model->edit_admin_submit($this->data);

		if ($result) {
			$_SESSION['customer_profile_picture'] = isset($newfilename) ? $newfilename : $_SESSION['customer_profile_picture'];
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function agents()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_agents_by_project($_SESSION['customer_project']);
		$this->load->view('customer_agents_view', $this->data);
	}

	public function add_agents()
	{
		$this->checksession();
		$this->load->view('add_agents_view.php');
	}

	public function edit_agent()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_agent_via_id($this->uri->segment(2));
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-agents');
			exit;
		}
		$this->load->view('edit_agent_view.php', $this->data);
	}

	public function edit_agent_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'id', 'required|trim|numeric');
		$this->form_validation->set_rules('fullname', 'Fullname', 'required|trim|alpha_numeric_spaces');
		$this->form_validation->set_rules('password', 'Password', 'trim|min_length[5]');
		$this->form_validation->set_rules('phone_number', 'Password', 'required|trim');
		$this->form_validation->set_rules('status', 'Status', 'required|trim|in_list[0,1]');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['id'];
		$this->data['status'] = $information['status'];
		$this->data['fullname'] = $information['fullname'];
		$this->data['phone_number'] = $information['phone_number'];
		if ($information['password']) {
			$this->data['password'] = md5($information['password']);
		}


		$result = $this->Customer_model->edit_agent_submit($this->data);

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

	public function add_agent_submit()
	{
		// echo $_SESSION['customer_id'];
		// exit;
		//VALIDATE FORM
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[agents_users.email]');
		$this->form_validation->set_rules('password', 'Password', 'required');
		$this->form_validation->set_rules('phone_number', 'Phone Number', 'required');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required|alpha_numeric_spaces');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['email'] = $information['email'];
		$this->data['password'] = md5($information['password']);
		$this->data['phone_number'] = $information['phone_number'];
		$this->data['fullname'] = $information['fullname'];
		$this->data['created_by'] = $_SESSION['customer_id'];
		$this->data['created_at'] = $this->__currentdatetime;


		$updatebalance = $this->Customer_model->minus_agent_balance();

		if ($updatebalance)
			$result = $this->Customer_model->add_agent_submit($this->data);
		else {
			$errors = array('error' => '<p>You are out of balance!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));

			$mail_config['to'] = $this->data['email'];
			$mail_config['from'] = 'no-reply@veloracrm.com';
			$mail_config['subject'] = 'Registration';
			$mail_config['message'] = '<h1>Welcome to Velora CRM</h1><br><p>Congratulation You have been registered to Velora CRM as agent</p>';
			$this->send_email($mail_config);

			// $mail_config['to'] = $_SESSION['customer_email'];
			// $mail_config['from'] = 'no-reply@veloracrm.com';
			// $mail_config['subject'] = 'New Agent Joined';
			// $mail_config['message'] = '<h1>' . $this->data['email'] . ', joined Velora CRM</h1><br><p>A new agent has been regstered in the system</p>';
			// $this->send_email($mail_config);

			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function leads()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_leads_by_project($_SESSION['customer_project']);
		$this->data['lead_statuses'] = $this->Customer_model->get_lead_statuses();
		$this->data['template'] = $this->Customer_model->get_customer_email_templates_by_project($_SESSION['customer_project']);
		$this->data['projects'] = $this->Customer_model->get_project_by_customer_project($_SESSION['customer_project']);
		$this->data['balance'] = $this->Customer_model->get_customer_balances_by_project($_SESSION['customer_project']);
		$this->load->view('customer_leads_view', $this->data);
	}

	public function projects()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_projects_by_project($_SESSION['customer_project']);
		$this->load->view('customer_projects_view', $this->data);
	}

	public function tasks()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_tasks_by_project($_SESSION['customer_project']);
		$this->load->view('customer_tasks_view', $this->data);
	}

	public function tasks_admins()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_admins_tasks_by_project($_SESSION['customer_project']);
		$this->load->view('customer_admins_tasks_view', $this->data);
	}

	public function properties()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_properties_by_project($_SESSION['customer_project']);
		$this->load->view('customer_property_view', $this->data);
	}

	public function emails()
	{
		$this->checksession();
		$this->load->view('customer_emails_view', $this->data);
	}

	public function import_leads()
	{
		$this->checksession();
		$this->data['projects'] = $this->Customer_model->get_project_by_customer_project($_SESSION['customer_project']);
		$this->load->view('customer_import_leads_view', $this->data);
	}

	public function incoming_call()
	{
		$this->require_paid(false);
		$this->checksession();
		$this->data['projects'] = $this->Customer_model->get_project_by_customer_project($_SESSION['customer_project']);
		$this->load->view('incoming_call', $this->data);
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
		foreach ($information['first_name'] as $row) {
			$arr = array(
				'chunk' => $unique_no,
				'first_name' => $information['first_name'][$i],
				'last_name' => $information['last_name'][$i],
				'phone_number' => $information['phone_number'][$i],
				'email' => $information['email'][$i],
				'lead_project_id' => $information['lead_project_id'],
				'created_by' => $_SESSION['customer_id'],
				'created_at' => $this->__currentdatetime,
			);
			$i++;
			array_push($insert, $arr);
		}
		$result = $this->Customer_model->import_leads_submit($insert);

		$message = "<h2>Hello Admin,</h2><br>";
		$message .= "<p>A batch of new leads has been added to the CRM. Please review the newly added leads and assign them as necessary.</p>";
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

	public function bulk_edit_leads()
	{
		$this->checksession();
		$ids = $this->input->post('selectedIds');
		if (empty($ids)) {
			header("Location: " . base_url() . 'customer-leads-manage');
			exit;
		}
		$this->data['leads'] = $this->Customer_model->get_project_leads($ids);
		$this->load->view('customer_bulk_edit_leads_view', $this->data);
	}

	public function bulk_edit_leads_submit()
	{
		//	VALIDATE FORM
		$this->form_validation->set_rules('id[]', 'First Name', 'required');
		$this->form_validation->set_rules('first_name[]', 'First Name', 'required');
		$this->form_validation->set_rules('last_name[]', 'Last Name', 'required');
		$this->form_validation->set_rules('phone_number[]', 'Phone Number', 'required');
		$this->form_validation->set_rules('email[]', 'Email', 'required|valid_email');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$update = [];
		$i = 0;
		foreach ($information['first_name'] as $row) {
			$arr = array(
				'id' => $information['id'][$i],
				'first_name' => $information['first_name'][$i],
				'last_name' => $information['last_name'][$i],
				'phone_number' => $information['phone_number'][$i],
				'email' => $information['email'][$i],
				'updated_by' => $_SESSION['customer_id'],
				'updated_at' => $this->__currentdatetime,
			);
			$i++;
			array_push($update, $arr);
		}
		$result = $this->Customer_model->bulk_edit_leads_submit($update);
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

	public function get_lead_via_id()
	{
		//	VALIDATE FORM
		$this->form_validation->set_rules('id', 'Lead ID', 'required|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());

		$result = $this->Customer_model->get_lead_via_id($information['id']);
		echo (json_encode($result));
	}

	public function edit_leads_view()
	{
		$this->checksession();
		require_record_in_project('leads', $this->uri->segment(2), $_SESSION['customer_project'], 'customer-leads-manage');
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_leads_by_id($this->uri->segment(2));
		$this->data['lead_statuses'] = $this->Customer_model->get_lead_statuses();
		$this->data['projects'] = $this->Customer_model->get_project_by_customer_project($_SESSION['customer_project']);
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-leads-manage');
			exit;
		}
		$this->load->view('edit_leads_view', $this->data);
	}

	public function dashboard()
	{
		$this->checksession();
		$this->data['leads'] = $this->Customer_model->get_leads($_SESSION['customer_project']);
		$this->data['projects'] = $this->Customer_model->get_projects($_SESSION['customer_project']);
		$this->data['users'] = $this->Customer_model->get_users($_SESSION['customer_project']);
		$this->data['agentusers'] = $this->Customer_model->get_agent_users($_SESSION['customer_project']);
		$this->data['sms'] = $this->Customer_model->get_customer_sms_by_project($_SESSION['customer_project']);
		$this->data['calls'] = $this->Customer_model->get_customer_calls_by_project($_SESSION['customer_project']);
		$this->data['emails'] = $this->Customer_model->get_customer_emails_by_project($_SESSION['customer_project']);
		$this->data['tasks'] = $this->Customer_model->gettasks($_SESSION['customer_project']);
		$this->data['owntask'] = $this->Customer_model->gettasksown($_SESSION['customer_project']);
		$this->data['balances'] = $this->Customer_model->get_customer_balances_by_project($_SESSION['customer_project']);
		$this->load->view('dashboard_view', $this->data);
	}

	public function edit_email_template_view()
	{
		$this->checksession();
		require_record_in_project('email_template', $this->uri->segment(2), $_SESSION['customer_project'], 'customer-email-template-manage');
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_tempalte_by_id($this->uri->segment(2));
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-email-template-manage');
			exit;
		}
		$this->load->view('edit_email_template_view', $this->data);
	}

	public function edit_project_view()
	{
		$this->checksession();
		require_record_in_project('lead_project', $this->uri->segment(2), $_SESSION['customer_project'], 'customer-project-manage');
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_project_by_id($this->uri->segment(2));
		$this->data['property_type'] = $this->Customer_model->get_property_types();
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-project-manage');
			exit;
		}
		$this->load->view('edit_project_view', $this->data);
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
		$this->data['updated_by'] = $_SESSION['customer_id'];

		$result = $this->Customer_model->edit_leads_submit($this->data);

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
		$this->data['updated_by'] = $_SESSION['customer_id'];


		$result = $this->Customer_model->edit_email_template_submit($this->data);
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

	public function edit_project_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'trim|required|numeric');
		$this->form_validation->set_rules('name', 'name', 'trim');
		$this->form_validation->set_rules('price', 'Price', 'trim|numeric');
		$this->form_validation->set_rules('area', 'Area', 'trim');
		$this->form_validation->set_rules('rooms', 'Rooms', 'trim|numeric');
		$this->form_validation->set_rules('type', 'Type', 'trim');
		$this->form_validation->set_rules('status_prop', 'status', 'trim');
		$this->form_validation->set_rules('address', 'Address', 'trim');
		$this->form_validation->set_rules('city', 'City', 'trim');
		$this->form_validation->set_rules('state', 'State', 'trim');
		$this->form_validation->set_rules('zip', 'ZIP', 'trim');
		$this->form_validation->set_rules('desc', 'Description', 'trim');
		$this->form_validation->set_rules('bedrooms', 'Bedrooms', 'trim|numeric');
		$this->form_validation->set_rules('bathrooms', 'Dathrooms', 'trim|numeric');
		$this->form_validation->set_rules('garages', 'Garages', 'trim|numeric');
		$this->form_validation->set_rules('status', 'Status', 'trim|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());


		if ($_FILES['imgaes']['tmp_name'][0]) {
			$filelinks = [];
			if (sizeof($_FILES["imgaes"]["tmp_name"]) > 1) {
				if ($_FILES["imgaes"]["tmp_name"][0]) {
					foreach ($_FILES["imgaes"]["tmp_name"] as $key => $tmp_name) {
						//VALIDATE EXTENSION
						$ext = pathinfo($_FILES['imgaes']['name'][$key], PATHINFO_EXTENSION);
						if (!in_array($ext, $this->allowed_extensions)) {
							$errors = array('error' => '<p>Incorrect file extension!</p>');
							print_r(json_encode($errors));
							exit;
						}

						//VALIDATE FILE SIZE
						$filesize = $_FILES["imgaes"]["size"][$key];
						$maxsize = 25 * 1024 * 1024;
						if ($filesize > $maxsize) {
							$errors = array('error' => '<p>File is to large to upload!</p>');
							print_r(json_encode($errors));
							exit;
						}

						$temp = explode(".", $_FILES["imgaes"]["name"][$key]);
						$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);

						$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/project/' . $newfilename;

						if (!move_uploaded_file($_FILES['imgaes']['tmp_name'][$key], $uploaddir)) {
							$errors = array('error' => '<p>Error while uploading Products!</p>');
							print_r(json_encode($errors));
							exit;
						} else {
							array_push($filelinks, base_url() . '/uploads/project/' . $newfilename);
						}
					}
					$this->data['images'] = json_encode($filelinks);
				} else {
					$errors = array('error' => '<p>Please upload images.</p>');
					print_r(json_encode($errors));
					exit;
				}
			} else if (isset($_FILES["imgaes"]["tmp_name"]) && sizeof($_FILES["imgaes"]["tmp_name"]) > 1) {
				$newfilename = '';
				if ($_FILES["imgaes"]["tmp_name"]) {
					//VALIDATE EXTENSION
					$ext = pathinfo($_FILES['imgaes']['name'][0], PATHINFO_EXTENSION);
					if (!in_array($ext, $this->allowed_extensions)) {
						$errors = array('error' => '<p>Incorrect file format!</p>');
						print_r(json_encode($errors));
						exit;
					}
					//VALIDATE FILE SIZE
					$filesize = $_FILES["imgaes"]["size"][0];
					$maxsize = 25 * 1024 * 1024;
					if ($filesize > $maxsize) {
						$errors = array('error' => '<p>File is too large to upload!</p>');
						print_r(json_encode($errors));
						exit;
					}
					$temp = explode(".", $_FILES["imgaes"]["name"][0]);
					$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);
					$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/project/' . $newfilename;
					if (!move_uploaded_file($_FILES['imgaes']['tmp_name'][0], $uploaddir)) {
						$errors = array('error' => '<p>Error while uploading Image!</p>');
						print_r(json_encode($errors));
						exit;
					} else {
						array_push($filelinks, base_url() . '/uploads/project/' . $newfilename);
					}
				} else {
					$errors = array('error' => '<p>Please upload images.</p>');
					print_r(json_encode($errors));
					exit;
				}
				$this->data['images'] = json_encode($filelinks);
			}
		}

		if ($_FILES['addimgaes']['tmp_name'][0]) {
			$filelinks = json_decode($information['images']);
			if (sizeof($_FILES["addimgaes"]["tmp_name"]) > 1) {
				if ($_FILES["addimgaes"]["tmp_name"][0]) {
					foreach ($_FILES["addimgaes"]["tmp_name"] as $key => $tmp_name) {
						//VALIDATE EXTENSION
						$ext = pathinfo($_FILES['addimgaes']['name'][$key], PATHINFO_EXTENSION);
						if (!in_array($ext, $this->allowed_extensions)) {
							$errors = array('error' => '<p>Incorrect file extension!</p>');
							print_r(json_encode($errors));
							exit;
						}

						//VALIDATE FILE SIZE
						$filesize = $_FILES["addimgaes"]["size"][$key];
						$maxsize = 25 * 1024 * 1024;
						if ($filesize > $maxsize) {
							$errors = array('error' => '<p>File is to large to upload!</p>');
							print_r(json_encode($errors));
							exit;
						}

						$temp = explode(".", $_FILES["addimgaes"]["name"][$key]);
						$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);

						$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/project/' . $newfilename;

						if (!move_uploaded_file($_FILES['addimgaes']['tmp_name'][$key], $uploaddir)) {
							$errors = array('error' => '<p>Error while uploading Products!</p>');
							print_r(json_encode($errors));
							exit;
						} else {
							array_push($filelinks, base_url() . '/uploads/project/' . $newfilename);
						}
					}
					$this->data['images'] = json_encode($filelinks);
				} else {
					$errors = array('error' => '<p>Please upload images.</p>');
					print_r(json_encode($errors));
					exit;
				}
			} else if (isset($_FILES["addimgaes"]["tmp_name"])) {
				$newfilename = '';
				if ($_FILES["addimgaes"]["tmp_name"]) {
					//VALIDATE EXTENSION
					$ext = pathinfo($_FILES['addimgaes']['name'][0], PATHINFO_EXTENSION);
					if (!in_array($ext, $this->allowed_extensions)) {
						$errors = array('error' => '<p>Incorrect file format!</p>');
						print_r(json_encode($errors));
						exit;
					}
					//VALIDATE FILE SIZE
					$filesize = $_FILES["addimgaes"]["size"][0];
					$maxsize = 25 * 1024 * 1024;
					if ($filesize > $maxsize) {
						$errors = array('error' => '<p>File is too large to upload!</p>');
						print_r(json_encode($errors));
						exit;
					}
					$temp = explode(".", $_FILES["addimgaes"]["name"][0]);
					$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);
					$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/project/' . $newfilename;
					if (!move_uploaded_file($_FILES['addimgaes']['tmp_name'][0], $uploaddir)) {
						$errors = array('error' => '<p>Error while uploading Image!</p>');
						print_r(json_encode($errors));
						exit;
					} else {
						array_push($filelinks, base_url() . '/uploads/project/' . $newfilename);
					}
				} else {
					$errors = array('error' => '<p>Please upload images.</p>');
					print_r(json_encode($errors));
					exit;
				}
				$this->data['images'] = json_encode($filelinks);
			}
		}

		$this->data['id'] = $information['id'];
		$this->data['name'] = $information['name'];
		$this->data['price'] = $information['price'];
		$this->data['area'] = $information['area'];
		$this->data['rooms'] = $information['rooms'];
		$this->data['type'] = $information['type'];
		$this->data['status_prop'] = $information['status_prop'];
		$this->data['address'] = $information['address'];
		$this->data['city'] = $information['city'];
		$this->data['state'] = $information['state'];
		$this->data['zip'] = $information['zip'];
		$this->data['desc'] = $information['desc'];
		$this->data['bedrooms'] = $information['bedrooms'];
		$this->data['bathrooms'] = $information['bathrooms'];
		$this->data['garages'] = $information['garages'];
		$this->data['status'] = $information['status'];
		$this->data['facilities'] = $information['facilities'];
		$this->data['updated_by'] = $_SESSION['customer_id'];

		$result = $this->Customer_model->edit_project_submit($this->data);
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

	public function add_leads_view()
	{
		$this->checksession();
		$this->data['projects'] = $this->Customer_model->get_project_by_customer_project($_SESSION['customer_project']);
		$this->load->view('add_leads_view', $this->data);
	}

	public function add_email_template()
	{
		$this->checksession();
		// $this->data['projects'] = $this->Customer_model->get_project_by_customer_project($_SESSION['customer_project']);
		$this->load->view('add_email_template_view', $this->data);
	}

	public function add_project_view()
	{
		$this->checksession();
		$this->data['property_type'] = $this->Customer_model->get_property_types();
		$this->load->view('add_project_view', $this->data);
	}

	public function add_task_view()
	{
		$this->checksession();
		$this->data['agents'] = $this->Customer_model->get_customer_agents_by_project($_SESSION['customer_project']);
		$this->load->view('add_task_view', $this->data);
	}

	public function add_lead_task_view()
	{
		$this->checksession();
		require_record_in_project('leads', $this->uri->segment(2), $_SESSION['customer_project'], 'customer-leads-manage');
		$this->checksession();
		$this->data['tasks'] = $this->Customer_model->get_lead_tasks($this->uri->segment(2));
		$this->load->view('add_lead_task_view', $this->data);
	}

	public function add_admin_task_view()
	{
		$this->checksession();
		$this->data['admins'] = $this->Customer_model->get_customer_admins_by_project($_SESSION['customer_project']);
		$this->load->view('add_admin_task_view', $this->data);
	}

	public function add_task_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('task_heading', 'Task Heading', 'required');
		$this->form_validation->set_rules('task_description', 'Task Description', 'required');
		$this->form_validation->set_rules('color', 'Color', 'required');
		$this->form_validation->set_rules('from_date', 'From Date', 'required');
		$this->form_validation->set_rules('to_date', 'To Date', 'required');
		$this->form_validation->set_rules('assign_to', 'Assign', 'required|numeric');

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

		$this->data[0]['task_heading'] = $information['task_heading'];
		$this->data[0]['task_description'] = $information['task_description'];
		$this->data[0]['color'] = $information['color'];
		$this->data[0]['from_date'] = $information['from_date'];
		$this->data[0]['to_date'] = $information['to_date'];
		$this->data[0]['assign_to'] = $information['assign_to'];
		$this->data[0]['assign_by'] = $_SESSION['customer_id'];
		$this->data[0]['created_by'] = $_SESSION['customer_id'];
		$this->data[0]['created_at'] = $this->__currentdatetime;

		if ($information['assign_to'] != 0) {
			$mail_config['to'] = $information['agent_email'];
			$mail_config['from'] = 'no-reply@veloracrm.com';
			$mail_config['subject'] = 'New Task';
			$mail_config['message'] = '<h1>Task has been assigned to you, ' . $information['task_heading'] . '</h1>';
			$mail_config['message'] .= 'Time Rages: ' . date("d-M-Y H:i:s", strtotime($information['from_date'])) . ' To ' . date("d-M-Y H:i:s", strtotime($information['to_date']));
			$this->send_email($mail_config);

			$result = $this->Customer_model->add_task_submit($this->data);
			$message = "<h2>Hello Admin,</h2><br>";
			$message .= "<p>" . $_SESSION['customer_fullname'] . " has added a new task in the CRM. Please review the task details and due date in the system.</p>";
			$message .= "<br><br><h3>Regards,</h3>";
			$message .= "<p>Velora CRM Support Team</p>";
			$message .= "<p>+1 888 315 2726</p>";
			$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
			$message .= "<p>veloracrm.com</p>";

			$mail_config['to'] = $_SESSION['project_email'];
			$mail_config['from'] = EMAIL_SENDGRID;
			$mail_config['subject'] = "New Task Added by " . $_SESSION['customer_fullname'] . ".";
			$mail_config['message'] = $message;

			$send_email = $this->sendActivityEmail($mail_config);
			if ($result) {
				$success = array('success' => 1);
				print_r(json_encode($success));
				exit;
			} else {
				$errors = array('error' => '<p>Error while saving record!.</p>');
				print_r(json_encode($errors));
				exit;
			}
		} else {
			$agents = $this->Customer_model->get_customer_agents_by_project($_SESSION['customer_project']);
			$insert = array();
			$emailto = array();
			foreach ($agents as $key => $agent) {

				$temp['assign_to'] = $agent['id'];
				$temp['assign_by'] = $_SESSION['customer_id'];
				$temp['task_heading'] = $information['task_heading'];
				$temp['task_description'] = $information['task_description'];
				$temp['color'] = $information['color'];
				$temp['from_date'] = $information['from_date'];
				$temp['to_date'] = $information['to_date'];
				$temp['created_by'] = $_SESSION['customer_id'];
				$temp['created_at'] = $this->__currentdatetime;
				array_push($emailto, $agent['email']);
				array_push($insert, $temp);
			}

			$result = $this->Customer_model->add_task_submit($insert);

			if ($result) {
				$success = array('success' => 1);
				print_r(json_encode($success));

				foreach ($emailto as $agent) {
					$mail_config['to'] = $agent;
					$mail_config['from'] = 'no-reply@veloracrm.com';
					$mail_config['subject'] = 'New Task';
					$mail_config['message'] = '<h1>Task has been assigned to you, ' . $information['task_heading'] . '</h1>';
					$mail_config['message'] .= 'Time Rages: ' . date("d-M-Y H:i:s", strtotime($information['from_date'])) . ' To ' . date("d-M-Y H:i:s", strtotime($information['to_date']));
					$this->send_email($mail_config);
				}

				$message = "<h2>Hello Admin,</h2><br>";
				$message .= "<p>" . $_SESSION['customer_fullname'] . " has added a new task in the CRM. Please review the task details and due date in the system.</p>";
				$message .= "<br><br><h3>Regards,</h3>";
				$message .= "<p>Velora CRM Support Team</p>";
				$message .= "<p>+1 888 315 2726</p>";
				$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
				$message .= "<p>veloracrm.com</p>";

				$mail_config['to'] = $_SESSION['project_email'];
				$mail_config['from'] = EMAIL_SENDGRID;
				$mail_config['subject'] = "New Task Added by " . $_SESSION['customer_fullname'] . ".";
				$mail_config['message'] = $message;

				$send_email = $this->sendActivityEmail($mail_config);

				exit;
			} else {
				$errors = array('error' => '<p>Error while saving record!.</p>');
				print_r(json_encode($errors));
				exit;
			}
		}
	}

	public function add_lead_task_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('task_heading', 'Task Heading', 'required');
		$this->form_validation->set_rules('task_description', 'Task Description', 'required');
		$this->form_validation->set_rules('color', 'Color', 'required');
		$this->form_validation->set_rules('from_date', 'From Date', 'required');
		$this->form_validation->set_rules('to_date', 'To Date', 'required');
		$this->form_validation->set_rules('lead_id', 'Lead ID', 'required|numeric');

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

		$this->data[0]['task_heading'] = $information['task_heading'];
		$this->data[0]['task_description'] = $information['task_description'];
		$this->data[0]['color'] = $information['color'];
		$this->data[0]['from_date'] = $information['from_date'];
		$this->data[0]['to_date'] = $information['to_date'];
		$this->data[0]['lead_id'] = $information['lead_id'];
		$this->data[0]['created_by'] = $_SESSION['customer_id'];
		$this->data[0]['created_at'] = $this->__currentdatetime;

		if ($information['lead_id'] != 0) {
			$result = $this->Customer_model->add_lead_task_submit($this->data);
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

	public function delete_lead_task()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'required|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$result = $this->Customer_model->delete_lead_task($information['id']);

		if ($result) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while deleting record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}
	public function add_admin_task_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('task_heading', 'Task Heading', 'required');
		$this->form_validation->set_rules('task_description', 'Task Description', 'required');
		$this->form_validation->set_rules('color', 'Color', 'required');
		$this->form_validation->set_rules('from_date', 'From Date', 'required');
		$this->form_validation->set_rules('to_date', 'To Date', 'required');
		$this->form_validation->set_rules('assign_to', 'Assign', 'required|numeric');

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

		$this->data[0]['task_heading'] = $information['task_heading'];
		$this->data[0]['task_description'] = $information['task_description'];
		$this->data[0]['color'] = $information['color'];
		$this->data[0]['from_date'] = $information['from_date'];
		$this->data[0]['to_date'] = $information['to_date'];
		$this->data[0]['assign_to'] = $information['assign_to'];
		$this->data[0]['assign_by'] = $_SESSION['customer_id'];
		$this->data[0]['created_by'] = $_SESSION['customer_id'];
		$this->data[0]['created_at'] = $this->__currentdatetime;


		$message = "<h2>Hello Admin,</h2><br>";
		$message .= "<p>" . $_SESSION['customer_fullname'] . " has added a new task in the CRM. Please review the task details and due date in the system.</p>";
		$message .= "<br><br><h3>Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $_SESSION['project_email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "New Task Added by " . $_SESSION['customer_fullname'] . ".";
		$mail_config['message'] = $message;

		$send_email = $this->sendActivityEmail($mail_config);


		if ($information['assign_to'] != 0) {
			$mail_config['to'] = $information['customer_email'];
			$mail_config['from'] = 'no-reply@veloracrm.com';
			$mail_config['subject'] = 'New Task';
			$mail_config['message'] = '<h1>Task has been assigned to you, ' . $information['task_heading'] . '</h1>';
			$mail_config['message'] .= 'Time Rages: ' . date("d-M-Y H:i:s", strtotime($information['from_date'])) . ' To ' . date("d-M-Y H:i:s", strtotime($information['to_date']));
			$this->send_email($mail_config);

			$result = $this->Customer_model->add_admin_task_submit($this->data);
			if ($result) {
				$success = array('success' => 1);
				print_r(json_encode($success));
				exit;
			} else {
				$errors = array('error' => '<p>Error while saving record!.</p>');
				print_r(json_encode($errors));
				exit;
			}
		} else {
			$customers = $this->Customer_model->get_customer_admins_by_project($_SESSION['customer_project']);
			$insert = array();
			$emailto = array();
			foreach ($customers as $key => $customer) {

				$temp['assign_to'] = $customer['id'];
				$temp['assign_by'] = $_SESSION['customer_id'];
				$temp['task_heading'] = $information['task_heading'];
				$temp['task_description'] = $information['task_description'];
				$temp['color'] = $information['color'];
				$temp['from_date'] = $information['from_date'];
				$temp['to_date'] = $information['to_date'];
				$temp['created_by'] = $_SESSION['customer_id'];
				$temp['created_at'] = $this->__currentdatetime;
				array_push($emailto, $customer['email']);
				array_push($insert, $temp);
			}

			$result = $this->Customer_model->add_admin_task_submit($insert);

			if ($result) {
				$success = array('success' => 1);
				print_r(json_encode($success));

				foreach ($emailto as $customer) {
					$mail_config['to'] = $customer;
					$mail_config['from'] = 'no-reply@veloracrm.com';
					$mail_config['subject'] = 'New Task';
					$mail_config['message'] = '<h1>Task has been assigned to you, ' . $information['task_heading'] . '</h1>';
					$mail_config['message'] .= 'Time Rages: ' . date("d-M-Y H:i:s", strtotime($information['from_date'])) . ' To ' . date("d-M-Y H:i:s", strtotime($information['to_date']));
					$this->send_email($mail_config);
				}

				exit;
			} else {
				$errors = array('error' => '<p>Error while saving record!.</p>');
				print_r(json_encode($errors));
				exit;
			}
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

		$result = $this->Customer_model->mark_completed($this->data);

		// $datas = $this->Customer_model->get_email_assign_by_id($information['id']);

		// if(sizeof($datas) > 0){
		// 	$mail_config['to'] = $datas[0]['customeremail'];
		// 	$mail_config['from'] = 'no-reply@veloracrm.com';
		// 	$mail_config['subject'] = 'Task Completed';
		// 	$mail_config['message'] = "Task has been marked as completed by an Agent: " . $datas[0]['agentemail'] . " At: " . $this->__currentdatetime;;

		// 	$this->send_email($mail_config);
		// }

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

	public function mark_completed_admin()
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

		$result = $this->Customer_model->mark_completed_admin($this->data);

		$message = "<h2>Hello Admin,</h2><br>";
		$message .= "<p>There has been new activity on a task by " . $_SESSION['customer_fullname'] . ". For detailed information on the updates, please check the CRM.</p>";
		$message .= "<br><br><h3>Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $_SESSION['project_email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "Activity on Task by " . $_SESSION['customer_fullname'] . ".";
		$mail_config['message'] = $message;

		$send_email = $this->sendActivityEmail($mail_config);

		// $datas = $this->Customer_model->get_email_assign_by_id($information['id']);

		// if(sizeof($datas) > 0){
		// 	$mail_config['to'] = $datas[0]['customeremail'];
		// 	$mail_config['from'] = 'no-reply@veloracrm.com';
		// 	$mail_config['subject'] = 'Task Completed';
		// 	$mail_config['message'] = "Task has been marked as completed by an Agent: " . $datas[0]['agentemail'] . " At: " . $this->__currentdatetime;;

		// 	$this->send_email($mail_config);
		// }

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

	public function customer_leads_filter_submit()
	{
		$this->checksession();
		$information = $this->security->xss_clean($this->input->post());
		$result = $this->Customer_model->customer_leads_filter_submit($information);
		echo json_encode($result);
	}

	public function edit_task_view()
	{
		$this->checksession();
		require_record_in_project('task_management', $this->uri->segment(2), $_SESSION['customer_project'], 'customer-tasks-manage');
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_task_by_id($this->uri->segment(2));
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-tasks-manage');
			exit;
		}
		$this->load->view('edit_task_view', $this->data);
	}

	public function edit_admin_task_view()
	{
		$this->checksession();
		require_record_in_project('task_management_admins', $this->uri->segment(2), $_SESSION['customer_project'], 'customer-tasks-manage-admins');
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_admin_task_by_id($this->uri->segment(2));
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-tasks-manage-admins');
			exit;
		}
		$this->load->view('edit_admin_task_view', $this->data);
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

		$this->data['data'] = $this->Customer_model->get_email_template_by_id($information['id']);
		echo json_encode($this->data['data']);
		// $this->load->view('edit_task_view', $this->data);
	}

	public function edit_task_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('task_heading', 'Task Heading', 'required');
		$this->form_validation->set_rules('task_description', 'Task Description', 'required');
		$this->form_validation->set_rules('color', 'Color', 'required');
		$this->form_validation->set_rules('from_date', 'From Date', 'required');
		$this->form_validation->set_rules('to_date', 'To Date', 'required');
		$this->form_validation->set_rules('status', 'Status', 'required');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		// print_r($information);exit;

		$this->data['id'] = $information['id'];
		$this->data['task_heading'] = $information['task_heading'];
		$this->data['task_description'] = $information['task_description'];
		$this->data['color'] = $information['color'];
		$this->data['from_date'] = $information['from_date'];
		$this->data['to_date'] = $information['to_date'];
		$this->data['status'] = $information['status'];
		$this->data['updated_by'] = $_SESSION['customer_id'];
		$this->data['updated_at'] = $this->__currentdatetime;

		$result = $this->Customer_model->edit_task_submit($this->data);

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

	public function edit_admin_task_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('task_heading', 'Task Heading', 'required');
		$this->form_validation->set_rules('task_description', 'Task Description', 'required');
		$this->form_validation->set_rules('color', 'Color', 'required');
		$this->form_validation->set_rules('from_date', 'From Date', 'required');
		$this->form_validation->set_rules('to_date', 'To Date', 'required');
		$this->form_validation->set_rules('status', 'Status', 'required');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		// print_r($information);exit;

		$this->data['id'] = $information['id'];
		$this->data['task_heading'] = $information['task_heading'];
		$this->data['task_description'] = $information['task_description'];
		$this->data['color'] = $information['color'];
		$this->data['from_date'] = $information['from_date'];
		$this->data['to_date'] = $information['to_date'];
		$this->data['status'] = $information['status'];
		$this->data['updated_by'] = $_SESSION['customer_id'];
		$this->data['updated_at'] = $this->__currentdatetime;

		$result = $this->Customer_model->edit_admin_task_submit($this->data);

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

	public function add_property_view()
	{
		$this->checksession();
		$this->data['property_type'] = $this->Customer_model->get_property_types();
		$this->load->view('add_property_view', $this->data);
	}

	public function add_property_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('title', 'Title', 'trim|required');
		$this->form_validation->set_rules('price', 'Price', 'trim|required|numeric');
		$this->form_validation->set_rules('area', 'Area', 'trim|required');
		$this->form_validation->set_rules('rooms', 'Rooms', 'trim|required|numeric');
		$this->form_validation->set_rules('type', 'Type', 'trim|required');
		$this->form_validation->set_rules('status_prop', 'status', 'trim|required');
		$this->form_validation->set_rules('address', 'Address', 'trim|required');
		$this->form_validation->set_rules('city', 'City', 'trim|required');
		$this->form_validation->set_rules('state', 'State', 'trim|required');
		$this->form_validation->set_rules('zip', 'ZIP', 'trim|required');
		$this->form_validation->set_rules('desc', 'Description', 'trim|required');
		$this->form_validation->set_rules('bedrooms', 'Bedrooms', 'trim|required|numeric');
		$this->form_validation->set_rules('bathrooms', 'Dathrooms', 'trim|required|numeric');
		$this->form_validation->set_rules('garages', 'Garages', 'trim|required|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$filelinks = [];
		if (sizeof($_FILES["imgaes"]["tmp_name"]) > 1) {
			if ($_FILES["imgaes"]["tmp_name"][0]) {
				foreach ($_FILES["imgaes"]["tmp_name"] as $key => $tmp_name) {
					//VALIDATE EXTENSION
					$ext = pathinfo($_FILES['imgaes']['name'][$key], PATHINFO_EXTENSION);
					if (!in_array($ext, $this->allowed_extensions)) {
						$errors = array('error' => '<p>Incorrect file extension!</p>');
						print_r(json_encode($errors));
						exit;
					}

					//VALIDATE FILE SIZE
					$filesize = $_FILES["imgaes"]["size"][$key];
					$maxsize = 25 * 1024 * 1024;
					if ($filesize > $maxsize) {
						$errors = array('error' => '<p>File is to large to upload!</p>');
						print_r(json_encode($errors));
						exit;
					}

					$temp = explode(".", $_FILES["imgaes"]["name"][$key]);
					$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);

					$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/property/' . $newfilename;

					if (!move_uploaded_file($_FILES['imgaes']['tmp_name'][$key], $uploaddir)) {
						$errors = array('error' => '<p>Error while uploading Products!</p>');
						print_r(json_encode($errors));
						exit;
					} else {
						array_push($filelinks, base_url() . '/uploads/property/' . $newfilename);
					}
				}
				$this->data['images'] = json_encode($filelinks);
			} else {
				$errors = array('error' => '<p>Please upload images.</p>');
				print_r(json_encode($errors));
				exit;
			}
		} else if (isset($_FILES["imgaes"]["tmp_name"])) {
			$newfilename = '';
			if ($_FILES["imgaes"]["tmp_name"]) {
				//VALIDATE EXTENSION
				$ext = pathinfo($_FILES['imgaes']['name'][0], PATHINFO_EXTENSION);
				if (!in_array($ext, $this->allowed_extensions)) {
					$errors = array('error' => '<p>Incorrect file format!</p>');
					print_r(json_encode($errors));
					exit;
				}
				//VALIDATE FILE SIZE
				$filesize = $_FILES["imgaes"]["size"][0];
				$maxsize = 25 * 1024 * 1024;
				if ($filesize > $maxsize) {
					$errors = array('error' => '<p>File is too large to upload!</p>');
					print_r(json_encode($errors));
					exit;
				}
				$temp = explode(".", $_FILES["imgaes"]["name"][0]);
				$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);
				$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/property/' . $newfilename;
				if (!move_uploaded_file($_FILES['imgaes']['tmp_name'][0], $uploaddir)) {
					$errors = array('error' => '<p>Error while uploading Image!</p>');
					print_r(json_encode($errors));
					exit;
				} else {
					array_push($filelinks, base_url() . '/uploads/property/' . $newfilename);
				}
			} else {
				$errors = array('error' => '<p>Please upload images.</p>');
				print_r(json_encode($errors));
				exit;
			}
			$this->data['images'] = json_encode($filelinks);
		}

		$unique_no = date('dmy', time()) . rand(111111, 999999);
		$this->data['unique_no'] = $unique_no;
		$this->data['title'] = $information['title'];
		$this->data['price'] = $information['price'];
		$this->data['area'] = $information['area'];
		$this->data['rooms'] = $information['rooms'];
		$this->data['type'] = $information['type'];
		$this->data['status_prop'] = $information['status_prop'];
		$this->data['address'] = $information['address'];
		$this->data['city'] = $information['city'];
		$this->data['state'] = $information['state'];
		$this->data['zip'] = $information['zip'];
		$this->data['desc'] = $information['desc'];
		$this->data['bedrooms'] = $information['bedrooms'];
		$this->data['bathrooms'] = $information['bathrooms'];
		$this->data['garages'] = $information['garages'];
		$this->data['facilities'] = $information['facilities'];
		$this->data['project_id'] = $_SESSION['customer_project'];
		$this->data['created_by'] = $_SESSION['customer_id'];
		$this->data['created_at'] = $this->__currentdatetime;

		$result = $this->Customer_model->add_property_submit($this->data);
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

	public function edit_property_view()
	{
		$this->checksession();
		require_record_in_project('property_listing', $this->uri->segment(2), $_SESSION['customer_project'], 'customer-property-manage');
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_property_by_id($this->uri->segment(2));
		$this->data['property_type'] = $this->Customer_model->get_property_types();
		$this->load->view('edit_property_view', $this->data);
	}

	public function edit_property_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'trim|required|numeric');
		$this->form_validation->set_rules('title', 'Title', 'trim|required');
		$this->form_validation->set_rules('price', 'Price', 'trim|required|numeric');
		$this->form_validation->set_rules('area', 'Area', 'trim|required');
		$this->form_validation->set_rules('rooms', 'Rooms', 'trim|required|numeric');
		$this->form_validation->set_rules('type', 'Type', 'trim|required');
		$this->form_validation->set_rules('status_prop', 'status', 'trim|required');
		$this->form_validation->set_rules('address', 'Address', 'trim|required');
		$this->form_validation->set_rules('city', 'City', 'trim|required');
		$this->form_validation->set_rules('state', 'State', 'trim|required');
		$this->form_validation->set_rules('zip', 'ZIP', 'trim|required');
		$this->form_validation->set_rules('desc', 'Description', 'trim|required');
		$this->form_validation->set_rules('bedrooms', 'Bedrooms', 'trim|required|numeric');
		$this->form_validation->set_rules('bathrooms', 'Dathrooms', 'trim|required|numeric');
		$this->form_validation->set_rules('garages', 'Garages', 'trim|required|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		if ($_FILES['imgaes']['tmp_name'][0]) {
			$filelinks = [];
			if (sizeof($_FILES["imgaes"]["tmp_name"]) > 1) {
				if ($_FILES["imgaes"]["tmp_name"][0]) {
					foreach ($_FILES["imgaes"]["tmp_name"] as $key => $tmp_name) {
						//VALIDATE EXTENSION
						$ext = pathinfo($_FILES['imgaes']['name'][$key], PATHINFO_EXTENSION);
						if (!in_array($ext, $this->allowed_extensions)) {
							$errors = array('error' => '<p>Incorrect file extension!</p>');
							print_r(json_encode($errors));
							exit;
						}

						//VALIDATE FILE SIZE
						$filesize = $_FILES["imgaes"]["size"][$key];
						$maxsize = 25 * 1024 * 1024;
						if ($filesize > $maxsize) {
							$errors = array('error' => '<p>File is to large to upload!</p>');
							print_r(json_encode($errors));
							exit;
						}

						$temp = explode(".", $_FILES["imgaes"]["name"][$key]);
						$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);

						$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/asancrm/uploads/property/' . $newfilename;

						if (!move_uploaded_file($_FILES['imgaes']['tmp_name'][$key], $uploaddir)) {
							$errors = array('error' => '<p>Error while uploading Products!</p>');
							print_r(json_encode($errors));
							exit;
						} else {
							array_push($filelinks, base_url() . '/uploads/property/' . $newfilename);
						}
					}
					$this->data['images'] = json_encode($filelinks);
				} else {
					$errors = array('error' => '<p>Please upload images.</p>');
					print_r(json_encode($errors));
					exit;
				}
			} else if (isset($_FILES["imgaes"]["tmp_name"])) {
				$newfilename = '';
				if ($_FILES["imgaes"]["tmp_name"]) {
					//VALIDATE EXTENSION
					$ext = pathinfo($_FILES['imgaes']['name'][0], PATHINFO_EXTENSION);
					if (!in_array($ext, $this->allowed_extensions)) {
						$errors = array('error' => '<p>Incorrect file format!</p>');
						print_r(json_encode($errors));
						exit;
					}
					//VALIDATE FILE SIZE
					$filesize = $_FILES["imgaes"]["size"][0];
					$maxsize = 25 * 1024 * 1024;
					if ($filesize > $maxsize) {
						$errors = array('error' => '<p>File is too large to upload!</p>');
						print_r(json_encode($errors));
						exit;
					}
					$temp = explode(".", $_FILES["imgaes"]["name"][0]);
					$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);
					$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/asancrm/uploads/property/' . $newfilename;
					if (!move_uploaded_file($_FILES['imgaes']['tmp_name'][0], $uploaddir)) {
						$errors = array('error' => '<p>Error while uploading Image!</p>');
						print_r(json_encode($errors));
						exit;
					} else {
						array_push($filelinks, base_url() . '/uploads/property/' . $newfilename);
					}
				} else {
					$errors = array('error' => '<p>Please upload images.</p>');
					print_r(json_encode($errors));
					exit;
				}
				$this->data['images'] = json_encode($filelinks);
			}
		}

		if ($_FILES['addimgaes']['tmp_name'][0]) {
			$filelinks = json_decode($information['images']);
			if (sizeof($_FILES["addimgaes"]["tmp_name"]) > 1) {
				if ($_FILES["addimgaes"]["tmp_name"][0]) {
					foreach ($_FILES["addimgaes"]["tmp_name"] as $key => $tmp_name) {
						//VALIDATE EXTENSION
						$ext = pathinfo($_FILES['addimgaes']['name'][$key], PATHINFO_EXTENSION);
						if (!in_array($ext, $this->allowed_extensions)) {
							$errors = array('error' => '<p>Incorrect file extension!</p>');
							print_r(json_encode($errors));
							exit;
						}

						//VALIDATE FILE SIZE
						$filesize = $_FILES["addimgaes"]["size"][$key];
						$maxsize = 25 * 1024 * 1024;
						if ($filesize > $maxsize) {
							$errors = array('error' => '<p>File is to large to upload!</p>');
							print_r(json_encode($errors));
							exit;
						}

						$temp = explode(".", $_FILES["addimgaes"]["name"][$key]);
						$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);

						$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/asancrm/uploads/property/' . $newfilename;

						if (!move_uploaded_file($_FILES['addimgaes']['tmp_name'][$key], $uploaddir)) {
							$errors = array('error' => '<p>Error while uploading Products!</p>');
							print_r(json_encode($errors));
							exit;
						} else {
							array_push($filelinks, base_url() . '/uploads/property/' . $newfilename);
						}
					}
					$this->data['images'] = json_encode($filelinks);
				} else {
					$errors = array('error' => '<p>Please upload images.</p>');
					print_r(json_encode($errors));
					exit;
				}
			} else if (isset($_FILES["addimgaes"]["tmp_name"])) {
				$newfilename = '';
				if ($_FILES["addimgaes"]["tmp_name"]) {
					//VALIDATE EXTENSION
					$ext = pathinfo($_FILES['addimgaes']['name'][0], PATHINFO_EXTENSION);
					if (!in_array($ext, $this->allowed_extensions)) {
						$errors = array('error' => '<p>Incorrect file format!</p>');
						print_r(json_encode($errors));
						exit;
					}
					//VALIDATE FILE SIZE
					$filesize = $_FILES["addimgaes"]["size"][0];
					$maxsize = 25 * 1024 * 1024;
					if ($filesize > $maxsize) {
						$errors = array('error' => '<p>File is too large to upload!</p>');
						print_r(json_encode($errors));
						exit;
					}
					$temp = explode(".", $_FILES["addimgaes"]["name"][0]);
					$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);
					$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/asancrm/uploads/property/' . $newfilename;
					if (!move_uploaded_file($_FILES['addimgaes']['tmp_name'][0], $uploaddir)) {
						$errors = array('error' => '<p>Error while uploading Image!</p>');
						print_r(json_encode($errors));
						exit;
					} else {
						array_push($filelinks, base_url() . '/uploads/property/' . $newfilename);
					}
				} else {
					$errors = array('error' => '<p>Please upload images.</p>');
					print_r(json_encode($errors));
					exit;
				}
				$this->data['images'] = json_encode($filelinks);
			}
		}

		$this->data['id'] = $information['id'];
		$this->data['title'] = $information['title'];
		$this->data['price'] = $information['price'];
		$this->data['area'] = $information['area'];
		$this->data['rooms'] = $information['rooms'];
		$this->data['type'] = $information['type'];
		$this->data['status_prop'] = $information['status_prop'];
		$this->data['address'] = $information['address'];
		$this->data['city'] = $information['city'];
		$this->data['state'] = $information['state'];
		$this->data['zip'] = $information['zip'];
		$this->data['desc'] = $information['desc'];
		$this->data['bedrooms'] = $information['bedrooms'];
		$this->data['bathrooms'] = $information['bathrooms'];
		$this->data['garages'] = $information['garages'];
		$this->data['facilities'] = $information['facilities'];
		$this->data['updated_by'] = $_SESSION['customer_id'];

		$result = $this->Customer_model->edit_property_submit($this->data);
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
		$this->data['created_by'] = $_SESSION['customer_id'];
		$this->data['created_at'] = $this->__currentdatetime;

		$result = $this->Customer_model->add_leads_submit($this->data);

		$message = "<h2>Hello Admin,</h2><br>";
		$message .= "<p>A new lead, " . $this->data['first_name'] . " " . $this->data['last_name'] . ", has been added to the CRM by " . $_SESSION['customer_fullname'] . ". Please review the details in the CRM system.</p>";
		$message .= "<br><br><h3>Best Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $_SESSION['project_email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "New Lead Added to the CRM by " . $_SESSION['customer_fullname'] . "";
		$mail_config['message'] = $message;

		$send_email = $this->sendActivityEmail($mail_config);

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

	public function add_project_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('name', 'Name', 'trim|required');
		$this->form_validation->set_rules('price', 'Price', 'trim|numeric');
		$this->form_validation->set_rules('area', 'Area', 'trim');
		$this->form_validation->set_rules('rooms', 'Rooms', 'trim|numeric');
		$this->form_validation->set_rules('type', 'Type', 'trim');
		$this->form_validation->set_rules('status_prop', 'status', 'trim');
		$this->form_validation->set_rules('address', 'Address', 'trim');
		$this->form_validation->set_rules('city', 'City', 'trim');
		$this->form_validation->set_rules('state', 'State', 'trim');
		$this->form_validation->set_rules('zip', 'ZIP', 'trim');
		$this->form_validation->set_rules('desc', 'Description', 'trim');
		$this->form_validation->set_rules('bedrooms', 'Bedrooms', 'trim|numeric');
		$this->form_validation->set_rules('bathrooms', 'Dathrooms', 'trim|numeric');
		$this->form_validation->set_rules('garages', 'Garages', 'trim|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$filelinks = [];
		if (sizeof($_FILES["imgaes"]["tmp_name"]) > 1) {
			if ($_FILES["imgaes"]["tmp_name"][0]) {
				foreach ($_FILES["imgaes"]["tmp_name"] as $key => $tmp_name) {
					//VALIDATE EXTENSION
					$ext = pathinfo($_FILES['imgaes']['name'][$key], PATHINFO_EXTENSION);
					if (!in_array($ext, $this->allowed_extensions)) {
						$errors = array('error' => '<p>Incorrect file extension!</p>');
						print_r(json_encode($errors));
						exit;
					}

					//VALIDATE FILE SIZE
					$filesize = $_FILES["imgaes"]["size"][$key];
					$maxsize = 25 * 1024 * 1024;
					if ($filesize > $maxsize) {
						$errors = array('error' => '<p>File is to large to upload!</p>');
						print_r(json_encode($errors));
						exit;
					}

					$temp = explode(".", $_FILES["imgaes"]["name"][$key]);
					$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);

					$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/property/' . $newfilename;

					if (!move_uploaded_file($_FILES['imgaes']['tmp_name'][$key], $uploaddir)) {
						$errors = array('error' => '<p>Error while uploading Products!</p>');
						print_r(json_encode($errors));
						exit;
					} else {
						array_push($filelinks, base_url() . '/uploads/property/' . $newfilename);
					}
				}
				$this->data['images'] = json_encode($filelinks);
			} else {
				$errors = array('error' => '<p>Please upload images.</p>');
				print_r(json_encode($errors));
				exit;
			}
		} else if (isset($_FILES["imgaes"]["tmp_name"]) && sizeof($_FILES["imgaes"]["tmp_name"]) > 1) {
			$newfilename = '';
			if ($_FILES["imgaes"]["tmp_name"]) {
				//VALIDATE EXTENSION
				$ext = pathinfo($_FILES['imgaes']['name'][0], PATHINFO_EXTENSION);
				if (!in_array($ext, $this->allowed_extensions)) {
					$errors = array('error' => '<p>Incorrect file format!</p>');
					print_r(json_encode($errors));
					exit;
				}
				//VALIDATE FILE SIZE
				$filesize = $_FILES["imgaes"]["size"][0];
				$maxsize = 25 * 1024 * 1024;
				if ($filesize > $maxsize) {
					$errors = array('error' => '<p>File is too large to upload!</p>');
					print_r(json_encode($errors));
					exit;
				}
				$temp = explode(".", $_FILES["imgaes"]["name"][0]);
				$newfilename = round(microtime(true)) .  rand(111111, 999999) . '.' . end($temp);
				$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/uploads/property/' . $newfilename;
				if (!move_uploaded_file($_FILES['imgaes']['tmp_name'][0], $uploaddir)) {
					$errors = array('error' => '<p>Error while uploading Image!</p>');
					print_r(json_encode($errors));
					exit;
				} else {
					array_push($filelinks, base_url() . '/uploads/project/' . $newfilename);
				}
			} else {
				$errors = array('error' => '<p>Please upload images.</p>');
				print_r(json_encode($errors));
				exit;
			}
			$this->data['images'] = json_encode($filelinks);
		}

		$unique_no = date('dmy', time()) . rand(111111, 999999);
		$this->data['unique_no'] = $unique_no;
		$this->data['name'] = $information['name'];
		$this->data['price'] = $information['price'];
		$this->data['area'] = $information['area'];
		$this->data['rooms'] = $information['rooms'];
		$this->data['type'] = $information['type'];
		$this->data['status_prop'] = $information['status_prop'];
		$this->data['address'] = $information['address'];
		$this->data['city'] = $information['city'];
		$this->data['state'] = $information['state'];
		$this->data['zip'] = $information['zip'];
		$this->data['desc'] = $information['desc'];
		$this->data['bedrooms'] = $information['bedrooms'];
		$this->data['bathrooms'] = $information['bathrooms'];
		$this->data['garages'] = $information['garages'];
		$this->data['facilities'] = $information['facilities'];
		$this->data['project_id'] = $_SESSION['customer_project'];
		$this->data['created_by'] = $_SESSION['customer_id'];
		$this->data['created_at'] = $this->__currentdatetime;

		$result = $this->Customer_model->add_project_submit($this->data);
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

	private function suggest_phone_numbers($region)
	{
		try {
			// Get the list of SMS messages received on the specified phone number
			$numbers = [];
			$mobile = $this->Twillo_client->availablePhoneNumbers($region)->local->read(['smsEnabled' => true, 'voiceEnabled' => true], 20);

			foreach ($mobile as $record) {
				$x['phone'] = $record->friendlyName;
				$x['capabilities'] = $record->capabilities;
				array_push($numbers, $x);
			}

			return $numbers;
		} catch (\Exception $e) {
			// Handle exceptions if any
			$error_msg = $e->getMessage();
			$errors = ['error' => "<p>Error while retrieving records: $error_msg</p>"];
			print_r(json_encode($errors));
			exit;
		}
	}


	public function buy_contact_number_suggest()
	{
		$this->require_paid(true);
		$this->checksession();
		$numbers = $this->suggest_phone_numbers($_POST['region']);
		if (sizeof($numbers) > 0) {
			$success = array('success' => 1, "region" => $_POST['region'], "suggestions" => json_encode($numbers));
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while fetching record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}





	private function purchasePhoneNumber($phoneNumber, $smsApplicationSid = null)
	{
		try {
			// Purchase the specified phone number
			$this->Twillo_client->incomingPhoneNumbers->create([
				'phoneNumber' => $phoneNumber,
				'smsApplicationSid' => $smsApplicationSid,
			]);

			// $voiceApplication = $this->Twillo_client->applications->create(array(
			// 	"friendlyName" => "MyVoiceApp", // Set the friendly name for your Voice application
			// 	"voiceUrl" => "https://asancrm.com/newcall.php", // Set the URL where Twilio should send incoming voice requests
			// ));

			// //bind into function
			// $purchasedNumber = $this->Twillo_client->incomingPhoneNumbers->create([
			// 	'phoneNumber' =>"447361586509",//phoneNumber
			// 	'voiceUrl' => "https://asancrm.com/newcall.php", // URL for handling incoming voice requests
			//    // 'smsUrl' => $smsUrl,     // URL for handling incoming SMS messages
			// ]);


			// Handle the purchased number according to your application logic
			//return true;
			echo "Successfully purchased phone number: $phoneNumber";
		} catch (\Exception $e) {
			// Handle exceptions if any
			return false;
			$error_msg = $e->getMessage();
			$errors = ['error' => "<p>Error while purchasing phone number: $error_msg</p>"];
			print_r(json_encode($errors));
			exit;
		}
	}

	public function open_recording($psid, $dateToSearch, $type)
	{
		$this->require_paid(false);
		try {
			// Get the list of call recordings for the specified phone number
			$recordings = [];
			// $dateToSearch = '2023-10-28';
			if ($type == 'psid') {
				$callRecords = $this->Twillo_client->recordings->read(array(
					"parentSid" => $psid,
					'direction' => 'outbound-dial',
					"dateCreated" => $dateToSearch
				));
			} else {
				$callRecords = $this->Twillo_client->recordings->read(array(
					"direction" => "inbound",
					// "callSid" => $psid,
					"dateCreated" => $dateToSearch
				));
				// echo "<br>";
				// print_r($callRecords);
				// exit;
			}

			foreach ($callRecords as $record) {
				// echo $record->call_sid;
				// echo "<pre>";
				if ($record->callSid == $psid) {
					header("Location: https://api.twilio.com" . str_replace(".json", "", $record->uri));
					exit;
				}
				// echo "<br>";
			}
			// echo "<pre>";
			// // print_r($callRecords);
			// exit;

		} catch (\Exception $e) {
			// Handle exceptions if any
			$error_msg = $e->getMessage();
			$errors = ['error' => "<p>Error while retrieving call recordings: $error_msg</p>"];
			print_r(json_encode($errors));
			exit;
		}
	}
	public function getCallInfo($phoneNumber)
	{
		try {
			// Get the list of call recordings for the specified phone number
			$recordings = [];
			$callRecords = $this->Twillo_client->account->calls->read(["from" => $phoneNumber], 1000);

			// echo "<pre>";
			// print_r($callRecords);
			// exit;

			foreach ($callRecords as $record) {

				$x['sid'] = $record->sid;
				$x['duration'] = $record->duration;
				$x['to'] = $record->to;
				$x['status'] = $record->status;
				$x['price'] = $record->price;
				$x['direction'] = $record->direction;
				$x['parentCallSid'] = $record->parentCallSid;
				$x['accountSid'] = $record->accountSid;
				$x['from'] = $record->from;
				$x['startTime'] = $record->startTime;
				$x['endTime'] = $record->endTime;
				$x['parentCallSid'] = $record->parentCallSid;
				// $x['recordings'] =  $this->Twillo_client->recordings->read(["callSid" => $record->sid],20);
				// $recordings = $this->Twillo_client->recordings->read(["callSid" => $record->sid],20);

				// echo "<pre>";
				// // print_r($record->parentCallSid);
				// print_r($x['recordings']);
				// exit;
				array_push($recordings, $x);
			}

			// echo "<pre>";
			// print_r($recordings);
			// exit;

			// echo "<pre>";
			// print_r($callRecords);
			// exit;
			return $recordings;
		} catch (\Exception $e) {
			// Handle exceptions if any
			$error_msg = $e->getMessage();
			$errors = ['error' => "<p>Error while retrieving call recordings: $error_msg</p>"];
			print_r(json_encode($errors));
			exit;
		}
	}

	public function capability_token()
	{
		$this->require_paid(true);
		if (empty($_SESSION['customer_phone']) || empty($_SESSION['customer_phone_appsid'])) {
			print_r(json_encode(array('error' => 'Buy a phone number first to make and receive calls.')));
			exit;
		}
		$capability = new ClientToken($this->accountSid, $this->authToken);
		$capability->allowClientOutgoing($_SESSION['customer_phone']);
		$capability->allowClientOutgoing($_SESSION['customer_phone_appsid']);
		echo $capability->generateToken();
	}


	public function leads_assign()
	{
		$this->checksession();






		// $messagingService = $this->Twillo_client->messaging->v1->services->create(array(
		// 	"friendlyName" => "MySmsService" // Set the friendly name for your SMS service
		// ));

		// print_r($purchasedNumber);

		// $purchasedNumber = $this->Twillo_client->incomingPhoneNumbers->create([
		//     'phoneNumber' => "447361586509",
		//     'voiceApplicationSid' => "APc5d9e43d58d30d8e15eae9a058497875",
		// ]);
		// $purchasedNumber =  $this->Twillo_client->incomingPhoneNumbers->create([
		//     'phoneNumber' => "447361586509",
		//     'voiceApplicationSid' => 'APc5d9e43d58d30d8e15eae9a058497875',
		//     'smsApplicationSid' =>NULL,
		// 	//PNe5a2cb14859ee6b02b810b4f5d4068be
		// ]);
		//	print_r($purchasedNumber);
		// print_r($this->getCallInfo("16479517145"));
		// $this->capability_token("16479517145");
		//exit;


		$numbers = $this->suggest_phone_numbers('GB');
		$smsApplicationSid = null; // Optional // Specify the SMS application SID if you have one
		//	$this->purchasePhoneNumber($numbers[0]['phone'], $smsApplicationSid); // Purchase the phone number
		// print_r($numbers[0]['phone']);
		// echo '<pre>';

		$this->data['lead_statuses'] = $this->Customer_model->get_lead_statuses();
		$this->data['projects'] = $this->Customer_model->get_project_by_customer_project($_SESSION['customer_project']);
		$this->data['data'] = $this->Customer_model->get_customer_leads_by_project_unassign($_SESSION['customer_project']);
		$this->data['agents'] = $this->Customer_model->get_customer_agents_by_project($_SESSION['customer_project']);
		$this->load->view('customer_lead_assign_view', $this->data);
	}

	public function sms_logs()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_sms_by_project($_SESSION['customer_project']);
		$this->load->view('customer_sms_logs_view', $this->data);
	}
	public function call_logs()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_calls_by_project($_SESSION['customer_project']);
		$this->load->view('customer_call_logs_view', $this->data);
	}

	public function twilo_call_logs()
	{
		$this->require_paid(false);
		$this->checksession();
		// $this->data['data'] = $this->Customer_model->get_customer_calls_by_project($_SESSION['customer_project']);
		$this->data['data'] = $this->getCallInfo($_SESSION['customer_phone']);
		$this->load->view('customer_twilio_call_logs_view', $this->data);
	}

	public function message_log()
	{
		$this->require_paid(false);
		$this->checksession();
		// $this->data['data'] = $this->Customer_model->get_customer_calls_by_project($_SESSION['customer_project']);
		$this->data['data'] = $this->getReceivedSMS($_SESSION['customer_phone']);
		$this->load->view('customer_twilio_message_logs_view', $this->data);
	}

	public function calender()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->gettasksown($_SESSION['customer_id']);
		// $this->data['data'] = $this->Customer_model->get_agent_tasks_by_id($_SESSION['agent_id']);
		$this->load->view('customer_calendar_view', $this->data);
	}



	public function email_logs()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_emails_by_project($_SESSION['customer_project']);
		$this->load->view('customer_email_logs_view', $this->data);
	}


	public function customer_settings()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_details_by_id($_SESSION['customer_id']);
		$this->data['balance'] = $this->Customer_model->get_customer_balance_by_project();
		$this->load->view('customer_settings_view', $this->data);
	}

	public function leads_assign_submit()
	{
		// VALIDATE FORM
		$this->form_validation->set_rules('agent', 'Agent', 'required|numeric');
		$this->form_validation->set_rules('agent_email', 'Agent Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('assign[]', 'Check', 'required');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['agent'] = $information['agent'];

		$update = [];
		$i = 0;
		for ($i = 0; $i < sizeof($information['assign']); $i++) {
			# code...
			$arr['id'] = $information['assign'][$i];
			$arr['assign_to'] = $information['agent'];
			// $arr['assign_by'] = $_SESSION['customer_id'];
			$arr['log'] = json_encode(array(array(
				"heading" => "Lead Assigned ",
				"message" => 'Lead has been assigned to ' . $information['agent_email'],
				"affected_by" => $_SESSION['customer_email'],
				"affected_at" => $this->__currentdatetime
			)));
			array_push($update, $arr);
		}

		$mail_config['to'] = $information['agent_email'];
		$mail_config['from'] = 'no-reply@veloracrm.com';
		$mail_config['subject'] = 'Leads Assigned';
		$mail_config['message'] = '<h1>' . sizeof($update) . ' New leads assigned to you.</h1>';
		$this->send_email($mail_config);

		$result = $this->Customer_model->leads_assign_submit($update);
		if ($result) {
			$toup = [];
			for ($i = 0; $i < sizeof($information['assign']); $i++) {
				$temp['lead_id'] = $information['assign'][$i];
				$temp['assign_to'] = $information['agent'];
				array_push($toup, $temp);
			}

			$up = $this->Customer_model->update_lead_task($toup);
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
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
		$created_by = $_SESSION['customer_id'];
		$created_at = $this->__currentdatetime;

		// Add email template to the database
		$result = $this->Customer_model->add_email_template_submit(compact('template_name', 'subject', 'template_html', 'created_by', 'created_at'));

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


	public function leads_reassign()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_leads_by_project_assign($_SESSION['customer_project']);
		$this->data['agents'] = $this->Customer_model->get_customer_agents_by_project($_SESSION['customer_project']);
		$this->load->view('customer_lead_reassign_view', $this->data);
	}

	public function buy_contact_number()
	{
		$this->require_paid(false);
		$this->checksession();
		$this->data['data'] = $this->suggest_phone_numbers("US");
		$this->load->view('customer_buy_number_view', $this->data);
	}




	public function buy_contact_number_submit()
	{
		$this->require_paid(true);
		$this->checksession();

		// Validate and sanitize $_POST['number'] to prevent directory traversal
		$number = isset($_POST['number']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['number']) : '';

		if (empty($number)) {
			$errors = array('error' => '<p>Invalid number provided.</p>');
			print_r(json_encode($errors));
			exit;
		}

		// File path
		$file_path = $_SERVER['DOCUMENT_ROOT'] . "/xml_response_{$number}.php"; // Assuming the root directory

		// File content
		$file_content = <<<EOD
		<?php
		header('Content-type: text/xml');
		?>
		<Response>
			<Dial callerId="{$_POST['number']}" record="true"><?php echo \$_POST['To']; ?></Dial>
		</Response>
		EOD;

		// Write to file
		if (write_file($file_path, $file_content)) {
			// $success = array('success' => 1, "path" => $file_path);
			// print_r(json_encode($success));
			// exit;

			try {
				//create Application
				$voiceApplication = $this->Twillo_client->applications->create(array(
					"friendlyName" => "MyVoiceApp" . $number, // Set the friendly name for your Voice application
					"voiceUrl" => base_url() . "xml_response_{$number}.php", // Set the URL where Twilio should send incoming voice requests
				));

				if (!$voiceApplication->sid) {
					$errors = array('error' => '<p>voiceApplication id not find.</p>');
					print_r(json_encode($errors));
					exit;
				}

				//bind into function
				$purchasedNumber = $this->Twillo_client->incomingPhoneNumbers->create([
					'phoneNumber' => $number,
					'voiceUrl' => base_url() . "xml_response_{$number}.php", // URL for handling incoming voice requests
					'record' => 'true',
					// 'smsUrl' => $smsUrl,     // URL for handling incoming SMS messages
				]);

				if ($purchasedNumber->sid) {


					// UPDATE CUSTOMER PHONE NUMBER
					$insert['customer'] = $_SESSION['customer_id'];
					$insert['contact_number'] = $number;
					$insert['webhook'] = "xml_response_{$number}.php";
					$insert['voice_application_sid'] = $voiceApplication->sid;
					$insert['purhcase_number_sid'] = $purchasedNumber->sid;
					$insert['created_at'] = $this->__currentdatetime;

					//INSERT LOG
					$result = $this->Customer_model->insert_number_purchase_log($insert);


					// UPDATE NUMBER
					$update['buy_phonenumber'] = $number;
					$update['contact_number_appsid'] = $voiceApplication->sid;
					$result = $this->Customer_model->update_project($update);

					if ($result) {
						$_SESSION['customer_phone'] = $number;
						$_SESSION['customer_phone_appsid'] = $voiceApplication->sid;

						$success = array('success' => 1);
						print_r(json_encode($success));
						exit;
					} else {
						$errors = array('error' => '<p>Error saving record.</p>');
						print_r(json_encode($errors));
						exit;
					}
				} else {
					$errors = array('error' => '<p>Error while creating voice application function.</p>');
					print_r(json_encode($errors));
					exit;
				}
			} catch (\Throwable $th) {
				$errors = array('error' => '<p>Error while creating voice application.</p>');
				print_r(json_encode($errors));
				exit;
				//throw $th;
			}
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}


	public function leads_reassign_submit()
	{
		//    VALIDATE FORM
		$this->form_validation->set_rules('agent', 'Agent', 'required|numeric');
		$this->form_validation->set_rules('agent_email', 'Agent Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('assign[]', 'Check', 'required');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['agent'] = $information['agent'];

		$update = [];
		$i = 0;
		for ($i = 0; $i < sizeof($information['assign']); $i++) {
			# code...
			$arr['id'] = $information['assign'][$i];
			$arr['assign_to'] = $information['agent'];
			// $arr['assign_by'] = $_SESSION['customer_id'];

			// LOG
			$last_log = $this->Customer_model->get_lead_by_id($information['assign'][$i]);
			$last_log = json_decode($last_log['log'], true);
			array_push($last_log, array(
				"heading" => "Lead Re Assigned ",
				"message" => 'Lead has been re assigned to ' . $information['agent_email'],
				"affected_by" => $_SESSION['customer_email'],
				"affected_at" => $this->__currentdatetime
			));
			$arr['log'] = json_encode($last_log);
			array_push($update, $arr);
		}

		$mail_config['to'] = $information['agent_email'];
		$mail_config['from'] = 'no-reply@veloracrm.com';
		$mail_config['subject'] = 'Leads Assigned';
		$mail_config['message'] = '<h1>' . sizeof($update) . ' New leads assigned to you.</h1>';
		$this->send_email($mail_config);

		$result = $this->Customer_model->leads_assign_submit($update);
		if ($result) {

			$toup = [];
			for ($i = 0; $i < sizeof($information['assign']); $i++) {
				$temp['lead_id'] = $information['assign'][$i];
				$temp['assign_to'] = $information['agent'];
				array_push($toup, $temp);
			}

			$up = $this->Customer_model->update_lead_task($toup);
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
	}

	public function lead_track()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_lead_by_id($this->uri->segment(2));
		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-leads-manage');
			exit;
		}
		$this->load->view('lead_track_view.php', $this->data);
	}

	public function lead_sms()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_sms_by_lead_id($this->uri->segment(2));

		if (!$this->data['data']) {
			header("Location: " . base_url() . 'customer-leads-manage');
			exit;
		}
		$this->load->view('customer-sms-manage.php', $this->data);
	}


	public function update_call_lead()
	{
		$this->require_paid(true);
		$this->checksession();

		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'id', 'required|trim|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$record = $this->Customer_model->get_customer_balances_by_project($_SESSION['customer_project']);
		if (!sizeof($record) || $record[0]['call_balance'] <= 0) {
			$errors = array('error' => 'Insufficient Balance To Make Call Please Recharge!.');
			print_r(json_encode($errors));
			exit;
		}

		$result = $this->Customer_model->reduce_call_balance($_SESSION['customer_project']);
		if (!$result) {
			$errors = array('error' => 'Error while saving record!.');
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['id'];

		// LOG
		$last_log = $this->Customer_model->get_lead_by_id($this->data['id']);
		$logupdate = $this->Customer_model->update_call_log($this->data['id']);
		if (isset($last_log['log'])) {
			$last_log = json_decode($last_log['log'], true);
		} else {
			$last_log = [];
		}

		$obj = new stdClass();
		$obj->heading = "Call has been sent";
		$obj->message = "Lead has been called by administrator";
		$obj->affected_by = $_SESSION['customer_email'];
		$obj->affected_at = $this->__currentdatetime;
		array_push($last_log, $obj);
		$this->data['log'] = json_encode($last_log);


		$result = $this->Customer_model->update_call_lead($this->data);
		$result = $this->Customer_model->verify_call_lead($this->input->post());

		$message = "<h2>Hello Admin,</h2><br>";
		$message .= "<p>" . $_SESSION['customer_fullname'] . " has called the lead " . $last_log['first_name'] . " " . $last_log['last_name'] . ". For call details and recordings, please refer to the CRM.</p>";
		$message .= "<br><br><h3>Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $_SESSION['project_email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "Lead " . $last_log['first_name'] . " " . $last_log['last_name'] . " Called by " . $_SESSION['customer_fullname'] . ".";
		$mail_config['message'] = $message;

		$send_email = $this->sendActivityEmail($mail_config);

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



	public function getReceivedSMS($phoneNumber)
	{
		try {
			// Get the list of SMS messages received on the specified phone number
			$messages = $this->Twillo_client->messages->read([
				'to' => $phoneNumber,
				'direction' => 'inbound',
			]);

			$receivedSMS = [];

			foreach ($messages as $message) {
				// You can customize the data you want to retrieve for each SMS
				$smsData = [
					'from' => $message->from,
					'dateSent' => $message->dateSent,
					'body' => $message->body,
					// Add more fields as needed
				];

				$receivedSMS[] = $smsData;
			}

			return $receivedSMS;
		} catch (\Exception $e) {
			// Handle exceptions if any
			$error_msg = $e->getMessage();
			$errors = ['error' => "<p>Error while retrieving received SMS: $error_msg</p>"];
			print_r(json_encode($errors));
			exit;
		}
	}


	public function sendSMS($phone, $sms)
	{
		$phone = '+' . $phone;

		try {
			// Send the SMS
			$message = $this->Twillo_client->messages->create(
				$phone,
				[
					'from' => $_SESSION['customer_phone'],
					'body' => $sms
				]
			);
			// Get the SID of the sent message
			$messageSid = $message->sid;
			return $messageSid;
		} catch (\Exception $e) {
			// Handle exceptions if any
			$error_msg = $e->getMessage();
			$errors = ['error' => "<p>Error while sending SMS: $error_msg</p>"];
			print_r(json_encode($errors));

			// Return false when an exception occurs
			return false;
		}
	}


	public function send_sms_submit()
	{
		$this->require_paid(true);
		//VALIDATE FORM
		$this->form_validation->set_rules('sms', 'sms', 'required|trim|max_length[160]');
		$this->form_validation->set_rules('phone', 'phone', 'required|trim|numeric');
		$this->form_validation->set_rules('leadid', 'Lead', 'required|trim|numeric');


		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}



		$record = $this->Customer_model->get_customer_balances_by_project($_SESSION['customer_project']);
		if (!sizeof($record) || $record[0]['sms_balance'] <= 0) {
			$errors = array('error' => 'Insufficient Balance To Sent SMS Please Recharge!.');
			print_r(json_encode($errors));
			exit;
		}



		$result = $this->Customer_model->reduce_sms_balance($_SESSION['customer_project']);
		if (!$result) {
			$errors = array('error' => 'Error while saving record!.');
			print_r(json_encode($errors));
			exit;
		}



		$information = $this->security->xss_clean($this->input->post());

		$this->data['id'] = $information['leadid'];
		$this->data['sms'] = $information['sms'];
		$this->data['phone'] = $information['phone'];





		// LOG
		$lead = $this->Customer_model->get_lead_by_id($this->data['id']);
		// if ($last_log['log']) {
		// 	$last_log = json_decode($last_log['log'], true);
		// } else {
		$last_log = [];
		// }


		$sid = $this->sendSMS($information['phone'], $information['sms']);

		$message = "<h2>Hello Admin,</h2><br>";
		$message .= "<p>An SMS has been sent to " . $lead['first_name'] . " " . $lead['last_name'] . " by " . $_SESSION['customer_fullname'] . ". You can view the message content in the CRM system.</p>";
		$message .= "<br><br><h3>Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $_SESSION['project_email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "SMS Sent to " . $lead['first_name'] . " " . $lead['last_name'] . " by " . $_SESSION['customer_fullname'] . ".";
		$mail_config['message'] = $message;

		$send_email = $this->sendActivityEmail($mail_config);

		if ($sid) {
			// UPDATE UNVERIFIED LEAD
			$this->Customer_model->update_sms_lead_verification($information['leadid']);
		}





		$obj = new stdClass();
		$obj->heading = "SMS has been sent";
		$obj->message = $information['sms'];
		$obj->affected_by = $_SESSION['customer_email'];
		$obj->affected_at = $this->__currentdatetime;
		// var_dump($last_log);
		// exit;
		array_push($last_log, $obj);
		$this->data['log'] = json_encode($last_log);

		$params['id'] = $this->data['id'];
		$params['log'] = $this->data['log'];

		$result = $this->Customer_model->update_call_lead($params);

		$sms_log['lead_id'] = $information['leadid'];
		$sms_log['sms'] = $information['sms'];
		$sms_log['sid'] = $sid;

		$result = $this->Customer_model->insert_sms_log($sms_log);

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

	public function send_email_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('html', 'Text', 'required|trim');
		$this->form_validation->set_rules('leadid', 'Lead', 'required|trim|numeric');

		$this->form_validation->set_rules('phone', 'phone', 'trim');
		$this->form_validation->set_rules('fullname', 'fullname', 'trim');
		$this->form_validation->set_rules('projectname', 'projectname', 'trim');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['leadid'];
		$this->data['email'] = $information['email'];

		$record = $this->Customer_model->get_customer_balances_by_project($_SESSION['customer_project']);
		if (!sizeof($record) || $record[0]['email_balance'] <= 0) {
			$errors = array('error' => 'Insufficient Balance To Send Email Please Recharge!.');
			print_r(json_encode($errors));
			exit;
		}

		$result = $this->Customer_model->reduce_email_balance($_SESSION['customer_project']);
		if (!$result) {
			$errors = array('error' => 'Error while saving record!.');
			print_r(json_encode($errors));
			exit;
		}

		// Replacements

		if (strpos($information['html'], '{{fullname}}') !== false) {
			$information['html'] = str_replace("{{fullname}}", $information['fullname'], $information['html']);
		}

		if (strpos($information['html'], '{{email}}') !== false) {
			$information['html'] = str_replace("{{email}}", $information['email'], $information['html']);
		}

		if (strpos($information['html'], '{{phone}}') !== false) {
			$information['html'] = str_replace("{{phone}}", $information['phone'], $information['html']);
		}

		if (strpos($information['html'], '{{project}}') !== false) {
			$information['html'] = str_replace("{{project}}", $information['projectname'], $information['html']);
		}

		$this->data['html'] = $information['html'];


		// LOG
		$last_log = $this->Customer_model->get_lead_by_id($this->data['id']);
		if ($last_log['log']) {
			$last_log = json_decode($last_log['log'], true);
		} else {
			$last_log = [];
		}

		$obj = new stdClass();
		$obj->heading = "Email has been sent";
		$obj->message = "Lead has been emailed by administrator";
		$obj->affected_by = $_SESSION['customer_email'];
		$obj->affected_at = $this->__currentdatetime;
		array_push($last_log, $obj);
		$this->data['log'] = json_encode($last_log);

		$params['id'] = $this->data['id'];
		$params['log'] = $this->data['log'];

		$result = $this->Customer_model->update_call_lead($params);


		$mail_config['to'] = $this->data['email'];
		$mail_config['from'] = 'no-reply@veloracrm.com';
		$mail_config['subject'] = 'Email';
		$mail_config['message'] = $this->data['html'];

		if ($this->send_email($mail_config)) {
			$result = $this->Customer_model->verify_email_lead($params);
		} else {
			$errors = array('error' => '<p>Error sending mail!.</p>');
			print_r(json_encode($errors));
			exit;
		}

		$insert['lead_id'] = $information['leadid'];
		$insert['email'] = $information['html'];
		$insert['created_at'] = $this->__currentdatetime;

		$result = $this->Customer_model->insert_email_log($insert);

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

	public function send_bulk_email_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('email[]', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('html', 'Text', 'required|trim');
		$this->form_validation->set_rules('subject', 'Subject', 'required|trim');
		$this->form_validation->set_rules('leadid[]', 'Lead', 'required|trim|numeric');

		$this->form_validation->set_rules('phone[]', 'phone', 'trim');
		$this->form_validation->set_rules('fullname[]', 'fullname', 'trim');
		$this->form_validation->set_rules('projectname[]', 'projectname', 'trim');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());

		for ($i = 0; $i < sizeof($information['leadid']); $i++) {

			$this->data['id'] = $information['leadid'][$i];
			$this->data['email'] = $information['email'][$i];

			$record = $this->Customer_model->get_customer_balances_by_project($_SESSION['customer_project']);
			if (!sizeof($record) || $record[0]['email_balance'] <= 0) {
				$errors = array('error' => 'Insufficient Balance To Send Email Please Recharge!.');
				print_r(json_encode($errors));
				exit;
			}

			$result = $this->Customer_model->reduce_email_balance($_SESSION['customer_project']);
			if (!$result) {
				$errors = array('error' => 'Error while saving record!.');
				print_r(json_encode($errors));
				exit;
			}

			// Replacements
			$this->data['html'] = $information['html'];
			if (strpos($this->data['html'], '{{fullname}}') !== false) {
				$this->data['html'] = str_replace("{{fullname}}", $information['fullname'][$i], $this->data['html']);
			}

			if (strpos($this->data['html'], '{{email}}') !== false) {
				$this->data['html'] = str_replace("{{email}}", $information['email'][$i], $this->data['html']);
			}

			if (strpos($this->data['html'], '{{phone}}') !== false) {
				$this->data['html'] = str_replace("{{phone}}", $information['phone'][$i], $this->data['html']);
			}

			if (strpos($this->data['html'], '{{project}}') !== false) {
				$this->data['html'] = str_replace("{{project}}", $information['projectname'][$i], $this->data['html']);
			}

			// LOG
			$last_log = $this->Customer_model->get_lead_by_id($this->data['id']);

			if ($last_log['log']) {
				$jsonString = $last_log['log'];
				$jsonString = preg_replace('/[[:cntrl:]]/', '', $jsonString);
				$data = json_decode($jsonString, true);
				if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
					echo "JSON decoding error: " . json_last_error_msg();
				} else {
					$last_log = $data;
				}
			} else {
				$last_log = [];
			}

			$obj = new stdClass();
			$obj->heading = "Email has been sent";
			$obj->message = "Lead has been emailed by administrator";
			$obj->affected_by = $_SESSION['customer_email'];
			$obj->affected_at = $this->__currentdatetime;
			array_push($last_log, $obj);
			$this->data['log'] = json_encode($last_log);

			$params['id'] = $this->data['id'];
			$params['log'] = $this->data['log'];

			$result = $this->Customer_model->update_call_lead($params);


			$mail_config['to'] = $this->data['email'];
			$mail_config['from'] = 'no-reply@veloracrm.com';
			$mail_config['subject'] = $information['subject'];
			$mail_config['message'] = $this->data['html'];

			if ($this->send_email($mail_config)) {
				$result = $this->Customer_model->verify_email_lead($params);
			} else {
				$errors = array('error' => '<p>Error sending mail!.</p>');
				print_r(json_encode($errors));
				exit;
			}

			$insert['lead_id'] = $information['leadid'][$i];
			$insert['email'] = $information['html'];
			$insert['created_at'] = $this->__currentdatetime;
			$result = $this->Customer_model->insert_email_log($insert);
			$this->data['result'] = $result;
		}

		if ($this->data['result']) {
			$success = array('success' => 1);
			print_r(json_encode($success));
			exit;
		} else {
			$errors = array('error' => '<p>Error while saving record!.</p>');
			print_r(json_encode($errors));
			exit;
		}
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

	public function reporting()
	{
		$this->checksession();
		$this->load->view('reporting', $this->data);
	}

	public function faq()
	{
		$this->checksession();
		$this->load->view('customer_faq', $this->data);
	}

	public function email_template_manage()
	{
		$this->checksession();
		$this->data['data'] = $this->Customer_model->get_customer_email_template_by_project($_SESSION['customer_project']);
		$this->load->view('customer_email_template_view.php', $this->data);
	}

	// public function authenticate_call()
	// {
	// 	$this->checksession();
	// 	$record = $this->Customer_model->get_customer_balances_by_project($_SESSION['customer_project']);
	// 	if (!sizeof($record) || $record[0]['call_balance'] <= 0) {
	// 		$errors = array('error' => 'Insufficient Balance To Make Call Please Recharge!.');
	// 		print_r(json_encode($errors));
	// 		exit;
	// 	}

	// 	// URL to send the GET request to
	// 	$url = 'https://jet-dogfish-6047.twil.io/capability-token-1';
	// 	// Initialize cURL session
	// 	$ch = curl_init($url);
	// 	// Set cURL options
	// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response as a string
	// 	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow redirects
	// 	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL certificate verification (not recommended in production)
	// 	curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set a timeout (adjust as needed)
	// 	// Execute cURL request and store the response
	// 	$response = curl_exec($ch);
	// 	// Check the HTTP status code
	// 	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

	// 	if ($httpCode === 200) {
	// 		// Request was successful, process $response data here
	// 		curl_close($ch);

	// 		// Decode the JSON response
	// 		$responseData = json_decode($response, true);

	// 		if ($responseData !== null && isset($responseData['token'])) {
	// 			// Extract the token
	// 			$token = $responseData['token'];

	// 			// REDUCE CALL BALANCE
	// 			$result = $this->Customer_model->reduce_call_balance($_SESSION['customer_project']);
	// 			if ($result) {
	// 				$success = array('success' => 1, 'token' => $token);
	// 				print_r(json_encode($success));
	// 				exit;
	// 			} else {
	// 				$errors = array('error' => 'Error while saving record!.');
	// 				print_r(json_encode($errors));
	// 				exit;
	// 			}
	// 		} else {
	// 			// The response did not contain a valid token
	// 			$errors = array('error' => '<p>Invalid response from the server.</p>');
	// 			print_r(json_encode($errors));
	// 			exit;
	// 		}
	// 	} else {
	// 		// Request was not successful, handle the error
	// 		curl_close($ch);
	// 		echo "HTTP error code: $httpCode";
	// 		$errors = array('error' => $httpCode );
	// 		print_r(json_encode($errors));
	// 		exit;
	// 	}

	// 	// Reduce balance
	// 	// $result = $this->Customer_model->reduce_call_balance($_SESSION['customer_project']);
	// 	// if($result){
	// 	// 	// URL to send the GET request to
	// 	// 	$url = 'https://jet-dogfish-6047.twil.io/capability-token-1';
	// 	// 	// Initialize cURL session
	// 	// 	$ch = curl_init($url);
	// 	// 	// Set cURL options
	// 	// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response as a string
	// 	// 	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow redirects
	// 	// 	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL certificate verification (not recommended in production)
	// 	// 	curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set a timeout (adjust as needed)
	// 	// 	// Execute cURL request and store the response
	// 	// 	$response = curl_exec($ch);
	// 	// 	// Check the HTTP status code
	// 	// 	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);



	// 	// }else{
	// 	// 	$errors = array('error' => 'Balance Error!.');
	// 	// 	print_r(json_encode($errors));
	// 	// 	exit;
	// 	// }
	// 	// $this->data['data'] = $this->Customer_model->get_customer_email_template_by_project($_SESSION['customer_project']);
	// 	// $this->load->view('customer_email_template_view.php', $this->data);
	// }



	public function connect_email()
	{
		$this->checksession();
		$this->data['mailer'] = $this->Customer_model->get_mail_connector();
		$this->load->view('connect_email_view.php', $this->data);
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
		$this->data['password'] = $information['password'];
		$this->data['port'] = $information['port'];
		$this->data['host'] = $information['host'];
		$this->data['security'] = $information['security'];
		$this->data['email_send'] = $information['email_send'];
		$this->data['apikeysendgrid'] = $information['apikeysendgrid'];
		$this->data['connected_at'] = $this->__currentdatetime;

		$result = $this->Customer_model->connect_email($this->data);

		$mail_config['to'] = $information['email'];
		$mail_config['from'] = 'no-reply@veloracrm.com';
		$mail_config['subject'] = 'Connection Successfull';
		$mail_config['message'] = '<h1>This email address has been successfully conneted to Velora CRM</h1>';

		$this->send_email($mail_config);

		if ($result) {

			$_SESSION['mail_type'] = $this->data['mail_type'];
			$_SESSION['maileremail'] = $this->data['maileremail'];
			$_SESSION['mailerpassword'] = $this->data['password'];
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



	public function external_lead_setup()
	{
		$this->checksession();
		$this->data['form_ids'] = $this->Customer_model->get_project_form_ids();
		$this->load->view('external_leads_setup_view', $this->data);
	}

	public function connect_facebook()
	{
		$this->checksession();

		$code = $this->input->get('code');

		// Your Facebook App ID and App Secret
		$app_id = FB_APP_ID;
		$app_secret = FB_APP_SECRET;

		// Construct the access token URL
		$token_url = 'https://graph.facebook.com/v19.0/oauth/access_token';
		$token_params = array(
			'client_id' => $app_id,
			'client_secret' => $app_secret,
			'redirect_uri' => FB_REDIRECT_URI,
			'code' => $code
		);

		// Make a request to Facebook to exchange the authorization code for an access token
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $token_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $token_params);
		$response = curl_exec($ch);
		curl_close($ch);

		// Decode the JSON response
		$token_data = json_decode($response, true);

		// Access token obtained
		$access_token = $token_data['access_token'];

		if (!$access_token) {
			echo "Request Unsuccessfull";
		}

		// SAVE ACCESS TOKEN IN PROJECT

		$update['id'] = $_SESSION['customer_project'];
		$update['facebook_access_token'] = $access_token;
		$update['token_expire_date'] = date("Y-m-d H:i:s", strtotime("+2 months"));


		$result = $this->Customer_model->update_facebook_accesstoken($update);



		if ($result) {
			$_SESSION['facebook_access_token'] = $access_token;
			$_SESSION['token_expire_date'] = $update['token_expire_date'];

			header("Location: " . base_url() . 'customer-external-lead-setup?msg=Connected Successfull');
		} else {
			echo "Error While Updating";
		}



		// print_r($access_token);
		// $this->checksession();
		// $this->data['leads'] = $this->Customer_model->get_project_leads($_POST['selectedIds']);
		// $this->load->view('customer_faq', $this->data);
	}

	public function save_facebook_form()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('form_id', 'Form ID', 'required|trim|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$insert['form_id'] = $information['form_id'];
		$insert['project_id'] = $_SESSION['customer_project'];

		$result = $this->Customer_model->add_form_id($insert);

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

	public function delete_facebook_form()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'required|trim|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$update['id'] = $information['id'];
		$update['status'] = 0;

		$result = $this->Customer_model->delete_form_id($update);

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

	public function add_admin_task_comment()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'required|trim|numeric');
		$this->form_validation->set_rules('comments', 'Comments', 'required|trim');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$update['id'] = $information['id'];

		$task = $this->Customer_model->get_admin_task_by_id($update['id']);

		$comments = json_decode($task['comments']);
		$comments_arr = array(
			"username" => $_SESSION['customer_fullname'],
			"comment" => $information['comments']
		);
		array_push($comments, $comments_arr);

		$update['comments'] = json_encode($comments);

		$result = $this->Customer_model->add_comments($update);

		$message = "<h2>Hello Admin,</h2><br>";
		$message .= "<p>There has been new activity on a task by " . $_SESSION['customer_fullname'] . ". For detailed information on the updates, please check the CRM.</p>";
		$message .= "<br><br><h3>Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $_SESSION['project_email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "Activity on Task by " . $_SESSION['customer_fullname'] . ".";
		$mail_config['message'] = $message;

		$send_email = $this->sendActivityEmail($mail_config);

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

	public function add_task_comment()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'ID', 'required|trim|numeric');
		$this->form_validation->set_rules('comments', 'Comments', 'required|trim');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$update['id'] = $information['id'];

		$task = $this->Customer_model->get_agent_task_by_id($update['id']);

		$comments = json_decode($task['comments']);
		$comments_arr = array(
			"username" => $_SESSION['customer_fullname'],
			"comment" => $information['comments']
		);
		array_push($comments, $comments_arr);

		$update['comments'] = json_encode($comments);

		$result = $this->Customer_model->add_agent_comments($update);

		$message = "<h2>Hello Admin,</h2><br>";
		$message .= "<p>There has been new activity on a task by " . $_SESSION['customer_fullname'] . ". For detailed information on the updates, please check the CRM.</p>";
		$message .= "<br><br><h3>Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $_SESSION['project_email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "Activity on Task by " . $_SESSION['customer_fullname'] . ".";
		$mail_config['message'] = $message;

		$send_email = $this->sendActivityEmail($mail_config);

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
