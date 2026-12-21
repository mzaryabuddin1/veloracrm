<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/Exception.php';
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/PHPMailer.php';
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Admin extends MX_Controller {

	private $data;
	private $allowed_extensions;

	function __construct()
	{
		parent::__construct();

		date_default_timezone_set("Asia/Karachi");
		$this->load->model('Admin_model');
		$this->allowed_extensions = array('jpg', 'JPG', 'jpeg', 'JPEG', 'png', 'PNG', 'docx', 'pdf', 'webp');
		$this->__currentdatetime = date("Y-m-d H:i:s", time());

	}

	public function checksession()
	{
		if (empty($_SESSION['admin_id'])) {
			header("Location: " . base_url() . 'admin-login?msg=Please Login First');
			exit;
		}
	}

	public function dashboard()
	{
		$this->checksession();
		$this->data['leads'] = $this->Admin_model->get_leads();
		$this->data['customerscount'] = $this->Admin_model->customerscount();
		$this->data['agentscount'] = $this->Admin_model->agentscount();
		$this->data['smscount'] = $this->Admin_model->smscount();
		$this->data['emailcount'] = $this->Admin_model->emailcount();
		$this->data['callcount'] = $this->Admin_model->callcount();
		$this->load->view('dashboard_view', $this->data);
	}

	function sendActivityEmail($array) {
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
		$mail = new PHPMailer(true);
		$to_client = $params['to'];
		$subject_client = $params['subject'];
		$message_client = $params['message'];
		$From_client = $params['from'];
		try {
			$mail->SMTPDebug = 0;
			$mail->isSMTP();
			$mail->Host       = 'liveasoft.com';
			$mail->SMTPAuth   = true;
			$mail->Username   = 'noreply@liveasoft.com';
			$mail->Password   = 'UdlQO@OeuT4j';
			$mail->SMTPSecure = 'ssl';
			$mail->Port       = 465;
			$mail->setfrom($From_client, 'No reply - Velora CRM');
			$mail->addaddress($to_client);
			$mail->isHTML(true);
			$mail->Subject = $subject_client;
			$mail->Body    = $message_client;
			if ($mail->send()) {
				return true;
			} else {
				return false;
			};
		} catch (\Exception $e) {
			$result = array('status' => 1, 'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
			echo  json_encode($result);
			return false;
		}
	}

	public function index()
	{
		$this->load->view('login_view');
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


		$isAvailable = $this->Admin_model->login_submit($this->data);

		if (sizeof($isAvailable) > 0) {
			if(!$isAvailable[0]['status']){
				$errors = array('error' => '<p>Your account is blocked!.</p>');
				print_r(json_encode($errors));
				exit;
			}

			$_SESSION['admin_id'] = $isAvailable[0]['id'];
			$_SESSION['admin_email'] = $isAvailable[0]['email'];
			$_SESSION['admin_username'] = $isAvailable[0]['username'];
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
		unset($_SESSION['admin_id']);
		header("Location: " . base_url() . 'admin-login');
	}

	public function welcome()
	{
		$this->checksession();
		$this->load->view('welcome_view');
	}

	public function users()
	{
		$this->checksession();
		$this->data['data'] = $this->Admin_model->get_admin_users();
		$this->load->view('admin_users_view' , $this->data);
	}
	public function packages()
	{
		$this->checksession();
		$this->data['data'] = $this->Admin_model->get_admin_packages();

		$this->load->view('admin_packages' , $this->data);
	}
	
	public function customers()
	{
		$this->checksession();
		$this->data['data'] = $this->Admin_model->get_admin_customers();
		$this->load->view('admin_customers_view' , $this->data);
	}
	
	public function calender()
	{
		$this->checksession();
		$this->load->view('calender');
	}

	public function agents()
	{
		$this->checksession();
		$this->data['data'] = $this->Admin_model->get_admin_agents();
		$this->load->view('admin_agents_view' , $this->data);
	}

	public function admin_settings()
	{
		$this->checksession();
		$this->data['data'] = $this->Admin_model->get_admin_details_by_id($_SESSION['admin_id']);
		// $this->data['packages'] = $this->Admin_model->get_active_packages();
		$this->load->view('admin_settings_view', $this->data);
	}

	public function update_settings()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('username', 'Username', 'required|trim|alpha_numeric_spaces');
		$this->form_validation->set_rules('password', 'Password', 'trim|min_length[5]');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $_SESSION['admin_id'];
		$this->data['username'] = $information['username'];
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
			$uploaddir = $_SERVER["DOCUMENT_ROOT"] . '/asancrm/uploads/profile_picture/' . $newfilename;
			if (!move_uploaded_file($_FILES['logo']['tmp_name'], $uploaddir)) {
				$errors = array('error' => '<p>Error while uploading profile image!</p>');
				print_r(json_encode($errors));
				exit;
			} else {
				$this->data['profile_picture'] = $newfilename;
			}
		}

		$result = $this->Admin_model->edit_settings_submit($this->data);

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

	public function sales()
	{
		$this->checksession();
		$this->data['data'] = $this->Admin_model->get_admin_sells();
		$this->load->view('admin_sales_view' , $this->data);
	}

	public function add_admin()
	{
		$this->checksession();
		$this->load->view('add_admin_view.php');
	}

	public function add_admin_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('username', 'Username', 'required|trim|alpha');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[admin_users.email]');
		$this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[5]');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['username'] = $information['username'];
		$this->data['email'] = $information['email'];
		$this->data['password'] = md5($information['password']);
		$this->data['created_at'] = $this->__currentdatetime;


		$result = $this->Admin_model->add_admin_submit($this->data);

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

	/** Packages are price lists the admin assigns after an offline payment; nothing is charged online. */
	public function add_package_submit()
	{
		$this->checksession();
		$this->form_validation->set_rules('package_name', 'Package Name', 'required|trim');
		$this->form_validation->set_rules('package_price', 'Package Price', 'required|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('no_of_sms', 'No of SMS', 'required|is_natural');
		$this->form_validation->set_rules('no_of_calls', 'No of Calls', 'required|is_natural');
		$this->form_validation->set_rules('no_of_email', 'No of Emails', 'required|is_natural');
		$this->form_validation->set_rules('no_of_agents', 'No of Agents', 'required|is_natural');

		if ($this->form_validation->run() == false) {
			print_r(json_encode(array('error' => validation_errors())));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['package_name'] = $information['package_name'];
		$this->data['package_price'] = $information['package_price'];
		$this->data['no_of_sms'] = $information['no_of_sms'];
		$this->data['no_of_calls'] = $information['no_of_calls'];
		$this->data['no_of_email'] = $information['no_of_email'];
		$this->data['no_of_agents'] = $information['no_of_agents'];
		$this->data['short_desc'] = $information['short_desc'];
		$this->data['long_desc'] = $information['long_desc'];
		$this->data['status'] = 1;
		$this->data['created_at'] = $this->__currentdatetime;

		if ($this->Admin_model->add_package_submit($this->data)) {
			print_r(json_encode(array('success' => 1)));
		} else {
			print_r(json_encode(array('error' => '<p>Error while saving record!.</p>')));
		}
		exit;
	}
	
	public function edit_admin()
	{
		$this->checksession();
		$this->data['data'] = $this->Admin_model->get_admin_via_id($this->uri->segment(2));
		if (!$this->data['data']){
			header("Location: ". base_url(). 'admin-users');
            exit;
		}
		$this->load->view('edit_admin_view.php', $this->data);
	}
	public function edit_package()
	{
		$this->checksession();
		$this->data['data'] = $this->Admin_model->get_package_via_id($this->uri->segment(2));
		if (!$this->data['data']){
			header("Location: ". base_url(). 'admin-packages');
            exit;
		}
		$this->load->view('edit_package_view.php', $this->data);
	}
	public function edit_package_submit()
	{
		$this->checksession();
		$this->form_validation->set_rules('id', 'id', 'required|is_natural_no_zero');
		$this->form_validation->set_rules('package_name', 'Package Name', 'required|trim');
		$this->form_validation->set_rules('package_price', 'Package Price', 'required|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('no_of_sms', 'No of SMS', 'required|is_natural');
		$this->form_validation->set_rules('no_of_calls', 'No of Calls', 'required|is_natural');
		$this->form_validation->set_rules('no_of_email', 'No of Emails', 'required|is_natural');
		$this->form_validation->set_rules('no_of_agents', 'No of Agents', 'required|is_natural');
		$this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]');

		if ($this->form_validation->run() == false) {
			print_r(json_encode(array('error' => validation_errors())));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['package_name'] = $information['package_name'];
		$this->data['package_price'] = $information['package_price'];
		$this->data['no_of_sms'] = $information['no_of_sms'];
		$this->data['no_of_calls'] = $information['no_of_calls'];
		$this->data['no_of_email'] = $information['no_of_email'];
		$this->data['no_of_agents'] = $information['no_of_agents'];
		$this->data['short_desc'] = $information['short_desc'];
		$this->data['long_desc'] = $information['long_desc'];
		$this->data['id'] = $information['id'];
		$this->data['status'] = $information['status'];
		$this->data['updated_at'] = $this->__currentdatetime;

		if ($this->Admin_model->update_package_submit($this->data)) {
			print_r(json_encode(array('success' => 1)));
		} else {
			print_r(json_encode(array('error' => '<p>Error while saving record!.</p>')));
		}
		exit;
	}
	public function edit_admin_submit()
	{
		//VALIDATE FORM
		$this->form_validation->set_rules('id', 'id', 'required|trim|numeric');
		$this->form_validation->set_rules('status', 'Status', 'required|trim|in_list[0,1]');
		$this->form_validation->set_rules('username', 'Username', 'required|trim|alpha');
		$this->form_validation->set_rules('password', 'Password', 'trim|min_length[5]');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['id'];
		$this->data['status'] = $information['status'];
		$this->data['username'] = $information['username'];
		if($information['password']){
			$this->data['password'] = md5($information['password']);
		}

		$result = $this->Admin_model->edit_admin_submit($this->data);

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

	public function add_customer(){
		$this->checksession();
        $this->load->view('add_customer_view.php');
	}

	/** Admin-created clients start on the same free trial as public signups; set their plan afterwards. */
	public function add_customer_submit()
	{
		$this->checksession();
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[customers_users.email]|is_unique[projects.email]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('phone_number', 'Phone Number', 'required|trim');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required|trim');
		$this->form_validation->set_rules('brokerage_name', 'Company Name', 'required|trim');
		$this->form_validation->set_rules('brokerage_website', 'Website', 'trim');

		if ($this->form_validation->run() == false) {
			print_r(json_encode(array('error' => validation_errors())));
			exit;
		}

		$information = $this->security->xss_clean($this->input->post());
		$project_id = $this->Admin_model->add_project(array(
			'email' => $information['email'],
			'email_balance' => TRIAL_EMAIL_BALANCE,
			'sms_balance' => 0,
			'call_balance' => 0,
			'no_of_agents' => TRIAL_AGENTS,
			'is_demo' => 1,
			'demo_end_date' => date('Y-m-d H:i:s', strtotime('+' . TRIAL_DAYS . ' days')),
			'created_at' => $this->__currentdatetime,
		));
		if (!$project_id) {
			print_r(json_encode(array('error' => 'Something went wrong')));
			exit;
		}

		$result = $this->Admin_model->add_customer(array(
			'project' => $project_id,
			'email' => $information['email'],
			'password' => md5($information['password']),
			'phone_number' => $information['phone_number'],
			'fullname' => $information['fullname'],
			'brokerage_name' => $information['brokerage_name'],
			'brokerage_website' => $information['brokerage_website'] !== '' ? $information['brokerage_website'] : null,
			'datetime_on_boarding_call' => !empty($information['datetime_on_boarding_call']) ? $information['datetime_on_boarding_call'] : null,
			'status' => 1,
			'created_at' => $this->__currentdatetime,
		));

		$this->send_email(array(
			'to' => $information['email'],
			'from' => 'no-reply@veloracrm.com',
			'subject' => 'Your ' . APP_NAME . ' account',
			'message' => '<h1>Welcome to ' . APP_NAME . '</h1><p>Your account is ready. Sign in at ' . base_url() . 'customer-login.</p>',
		));

		if ($result) {
			print_r(json_encode(array('success' => 1, 'project' => $project_id)));
		} else {
			print_r(json_encode(array('error' => '<p>Error while saving record!.</p>')));
		}
		exit;
	}

	public function edit_customer(){
		$this->checksession();
        $this->data['data'] = $this->Admin_model->get_customer_via_id($this->uri->segment(2));
        $this->data['package'] = $this->Admin_model->get_packages();
        if (!$this->data['data']){
            header("Location: ". base_url(). 'admin-users');
            exit;
        }
        $this->load->view('edit_customer_view.php', $this->data);
	}

	public function edit_customer_submit(){
		//VALIDATE FORM
        $this->form_validation->set_rules('id', 'id','required|trim|numeric');
        $this->form_validation->set_rules('status', 'Status','required|trim|in_list[0,1]');
        $this->form_validation->set_rules('password', 'Password', 'trim|min_length[5]');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required|trim');
		$this->form_validation->set_rules('brokerage_name', 'Company Name', 'required');
		$this->form_validation->set_rules('brokerage_website', 'Website', 'trim');
		$this->form_validation->set_rules('phone_number', 'Phone Number', 'required');
		// $this->form_validation->set_rules('pkg', 'Package', 'required|in_list[silver,gold,platinum]');

		if ($this->form_validation->run() == false) {
            $errors = array('error' => validation_errors());
            print_r(json_encode($errors));
            exit;
        }
		$information = $this->security->xss_clean($this->input->post());
		$this->data['id'] = $information['id'];
		$this->data['status'] = $information['status'];
		if($information['password']){
            $this->data['password'] = md5($information['password']);
        }
		$this->data['fullname'] = $information['fullname'];
		$this->data['brokerage_name'] = $information['brokerage_name'];
		$this->data['brokerage_website'] = $information['brokerage_website'];
		$this->data['datetime_on_boarding_call'] = !empty($information['datetime_on_boarding_call']) ? $information['datetime_on_boarding_call'] : null;
		$this->data['phone_number'] = $information['phone_number'];
		// $this->data['pkg'] = $information['pkg'];
		$result = $this->Admin_model->edit_customer_submit($this->data);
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

	/** Plan screen for one client: assign a package after an offline payment, or extend the trial. */
	public function customer_plan()
	{
		$this->checksession();
		$customer = $this->Admin_model->get_customer_via_id($this->uri->segment(2));
		if (!$customer) {
			header("Location: " . base_url() . 'admin-customers');
			exit;
		}
		$project = plan_project($customer['project']);
		$this->data['customer'] = $customer;
		$this->data['project'] = $project;
		$this->data['state'] = plan_state($project);
		$this->data['days_left'] = plan_days_left($project);
		$this->data['packages'] = $this->Admin_model->get_active_packages();
		$this->data['history'] = $this->Admin_model->get_plan_history($customer['project']);
		$this->data['agents_used'] = $this->Admin_model->count_project_agents($customer['project']);
		$this->load->view('admin_customer_plan_view', $this->data);
	}

	public function customer_plan_submit()
	{
		$this->checksession();
		$action = $this->input->post('action');
		$this->form_validation->set_rules('customer_id', 'Client', 'required|is_natural_no_zero');
		$this->form_validation->set_rules('action', 'Action', 'required|in_list[assign,extend_trial]');
		if ($action === 'assign') {
			$this->form_validation->set_rules('package_id', 'Package', 'required|is_natural_no_zero');
			$this->form_validation->set_rules('amount', 'Amount received', 'required|numeric|greater_than_equal_to[0]');
			$this->form_validation->set_rules('valid_until', 'Valid until', 'trim');
			$this->form_validation->set_rules('note', 'Payment note', 'trim|max_length[255]');
		} else {
			$this->form_validation->set_rules('trial_until', 'Trial ends on', 'required|trim');
		}
		if ($this->form_validation->run() == false) {
			print_r(json_encode(array('error' => validation_errors())));
			exit;
		}

		$customer = $this->Admin_model->get_customer_via_id($this->input->post('customer_id'));
		if (!$customer) {
			print_r(json_encode(array('error' => '<p>Client not found.</p>')));
			exit;
		}
		$project_id = $customer['project'];
		$now = $this->__currentdatetime;

		if ($action === 'extend_trial') {
			$until = strtotime($this->input->post('trial_until') . ' 23:59:59');
			if (!$until || $until <= time()) {
				print_r(json_encode(array('error' => '<p>Pick a trial end date in the future.</p>')));
				exit;
			}
			$this->Admin_model->update_project($project_id, array(
				'is_demo' => 1,
				'demo_end_date' => date('Y-m-d H:i:s', $until),
				'plan_expires_at' => null,
				'updated_at' => $now,
			));
			print_r(json_encode(array('success' => 1)));
			exit;
		}

		$package = $this->Admin_model->get_package_via_id($this->input->post('package_id'));
		if (!$package) {
			print_r(json_encode(array('error' => '<p>Package not found.</p>')));
			exit;
		}
		$valid_until = trim((string) $this->input->post('valid_until'));
		$expires = null;
		if ($valid_until !== '') {
			$ts = strtotime($valid_until . ' 23:59:59');
			if (!$ts || $ts <= time()) {
				print_r(json_encode(array('error' => '<p>"Valid until" must be a future date, or left empty for no end date.</p>')));
				exit;
			}
			$expires = date('Y-m-d H:i:s', $ts);
		}

		// Seats left = package seats minus agents the client already has.
		$seats = max(0, (int) $package['no_of_agents'] - $this->Admin_model->count_project_agents($project_id));

		$this->db->trans_start();
		$this->Admin_model->update_project($project_id, array(
			'is_demo' => 0,
			'demo_end_date' => null,
			'plan_expires_at' => $expires,
			'email_balance' => (int) $package['no_of_email'],
			'sms_balance' => (int) $package['no_of_sms'],
			'call_balance' => (int) $package['no_of_calls'],
			'no_of_agents' => $seats,
			'updated_at' => $now,
		));
		$this->Admin_model->set_project_package($project_id, $package['id']);
		$this->Admin_model->add_sell_log(array(
			'package_id' => $package['id'],
			'customer_id' => $customer['id'],
			'project_id' => $project_id,
			'amount' => $this->input->post('amount'),
			'no_of_calls' => $package['no_of_calls'],
			'no_of_sms' => $package['no_of_sms'],
			'no_of_email' => $package['no_of_email'],
			'no_of_agents' => $package['no_of_agents'],
			'valid_until' => $expires,
			'note' => $this->security->xss_clean((string) $this->input->post('note')),
			'assigned_by' => $_SESSION['admin_id'],
			'created_at' => $now,
		));
		$this->db->trans_complete();

		if (!$this->db->trans_status()) {
			print_r(json_encode(array('error' => '<p>Could not save the plan. Nothing was changed.</p>')));
			exit;
		}

		$this->send_email(array(
			'to' => $customer['email'],
			'from' => 'no-reply@veloracrm.com',
			'subject' => 'Your ' . APP_NAME . ' plan is active',
			'message' => '<p>Your ' . html_escape($package['package_name']) . ' plan is now active'
				. ($expires ? ' until ' . date('j M Y', strtotime($expires)) : '') . '. Thank you!</p>',
		));
		print_r(json_encode(array('success' => 1)));
		exit;
	}

	public function assign_leads_to_customer()
	{
		$customer = $this->Admin_model->get_customer_via_id($this->uri->segment(2));
		$project_id = $customer['project'];
		$this->data['leads'] = $this->Admin_model->get_leads_via_project_assigned_by_admin($project_id);
		// print_r($this->data['leads']);exit;
		$this->load->view('admin_import_leads_view', $this->data);
	}

	public function import_leads_submit()
	{
		//	VALIDATE FORM
		$this->form_validation->set_rules('first_name[]', 'First Name', 'required');
		$this->form_validation->set_rules('last_name[]', 'Last Name', 'required');
		$this->form_validation->set_rules('phone_number[]', 'Phone Number', 'required');
		$this->form_validation->set_rules('email[]', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('customer_id', 'Customer', 'required|numeric');

		if ($this->form_validation->run() == false) {
			$errors = array('error' => validation_errors());
			print_r(json_encode($errors));
			exit;
		}

		$customer = $this->Admin_model->get_customer_via_id($this->input->post('customer_id'));
		$project_id = $customer['project'];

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
				'lead_project_id' => 24,
				'created_by' => $information['customer_id'],
				'created_at' => $this->__currentdatetime,
			);
			$i++;
			array_push($insert, $arr);
		}

		$message = "<h2>Hello Customer,</h2><br>";
		$message .= "<p>Admin assigned (" . $i . ") Leads to you please check.</p>";
		$message .= "<br><br><h3>Regards,</h3>";
		$message .= "<p>Velora CRM Support Team</p>";
		$message .= "<p>+1 888 315 2726</p>";
		$message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
		$message .= "<p>veloracrm.com</p>";

		$mail_config['to'] = $customer['email'];
		$mail_config['from'] = EMAIL_SENDGRID;
		$mail_config['subject'] = "Bulk Leads Added to the CRM.";
		$mail_config['message'] = $message;

		$this->sendActivityEmail($mail_config);

		$result = $this->Admin_model->import_leads_submit($insert);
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
