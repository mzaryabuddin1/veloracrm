<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/Exception.php';
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/PHPMailer.php';
require $_SERVER["DOCUMENT_ROOT"] . '/application/third_party/PHPmailer/src/SMTP.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require $_SERVER["DOCUMENT_ROOT"] . '/application/libraries/Twilio/autoload.php';
use Twilio\Rest\Client;
use Twilio\Jwt\ClientToken;
use Twilio\Jwt\AccessToken;
use Twilio\Jwt\Grants\VoiceGrant;

class FacebookController extends CI_Controller {

	private $Twillo_client;

    public function __construct() {
        parent::__construct();
        $this->__currentdatetime = date("Y-m-d H:i:s", time());
        $this->load->model('Facebook_model');

        $this->accountSid = TWILIO_ACCOUNT_SID; // credentials live in config/credentials.php
		$this->authToken = TWILIO_AUTH_TOKEN;
		$this->appSid = TWILIO_APP_SID;

        $this->Twillo_client = ($this->accountSid && $this->authToken) ? new Client($this->accountSid, $this->authToken) : null;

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

    public function sendSMS($phone, $sms, $from)
	{
		$phone = '+' . $phone;

		try {
			$message = $this->Twillo_client->messages->create(
				$phone,
				[
					'from' => $from,
					'body' => $sms
				]
			);
			$messageSid = $message->sid;
			return $messageSid;
		} catch (\Exception $e) {
			$error_msg = $e->getMessage();
			$errors = ['error' => "<p>Error while sending SMS: $error_msg</p>"];
			print_r(json_encode($errors));
			return false;
		}
	}

    public function send_email($params, $mail_type, $sendgridkey, $fromEmail, $mailer_mail, $mailer_password, $security, $port, $host)
	{
		if (!MAIL_ENABLED) { log_message('debug', 'MAIL_ENABLED is off, not sending: ' . __FUNCTION__); return true; } // see config/credentials.php
		$mail_type = $mail_type !== null? $mail_type : 'sendgrid';
		$sendgridkey = $sendgridkey !== null? $sendgridkey : API_KEY_SENDGRID;
		$fromEmail = $fromEmail !== null? $fromEmail : 'asancrm@gmail.com';
		
		$to_client = $params['to'];
		$subject_client = $params['subject'];
		$message_client = $params['message'];
		$mailer_mail = $mailer_mail != null ? $mailer_mail : 'support@veloracrm.com';

		if ($mail_type == 'sendgrid' || $mail_type == null || !isset($mail_type)) :
			try {
				$apiKey = isset($sendgridkey) || $sendgridkey != null ? $sendgridkey : API_KEY_SENDGRID;
				$recipientEmail = $to_client;
				$senderEmail = isset($fromEmail) || $fromEmail != null ? $fromEmail : 'asancrm1@gmail.com';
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
		if ($mail_type == 'phpmailer' && $mailer_mail != null) :
			$mail = new PHPMailer(true);
			try {
				// $mail->isSMTP();
				$mail->Host = $host;
				// $mail->SMTPAuth = true;
				$mail->Username = $mailer_mail;
				$mail->Password = $mailer_password;
				$mail->SMTPSecure = $security; // Enable TLS encryption; 'ssl' also accepted
				$mail->Port = $port; // TCP port to connect to
				$mail->setFrom($mailer_mail);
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

    public function handleWebhook() {
        
        // VERIFICATION
        if(isset($_REQUEST['hub_challenge']) && isset($_REQUEST['hub_verify_token'])){
            $challenge = $_REQUEST['hub_challenge'];
            $token = $_REQUEST['hub_verify_token'];
    
            if($token === "zaryab@@@@@"){
                echo $challenge;
                exit;
            }
        }

        $payload = @file_get_contents('php://input');

        if($payload){
            $filename = 'webhook_payload.txt';
            $timestampedPayload = "[" . date('Y-m-d H:i:s') . "] " . $payload . "\n";
            file_put_contents($filename, $timestampedPayload, FILE_APPEND);
            echo " Check The logs Buddy ";
        }

    }

    public function auth() {
        echo "HI";
      
    }
    public function privacy_policy() {
        $this->load->view("privacy_policy");
      
    }
    public function terms_and_conditions() {
        $this->load->view("terms_and_conditions");
      
    }

    public function dump_leads() {
        $projects = $this->Facebook_model->get_projects();
        $form_ids = $this->Facebook_model->get_form_ids($projects);
        foreach ($projects as $key => $value) {
            $chunk = date('dmy', time()) . rand(111111, 999999);
            $user = $this->Facebook_model->get_customer_via_email($value['email']);
            $filter = $value['id'];
            $filtered_forms = array_filter($form_ids, function($form) use ($filter) {
                return $form['project_id'] == $filter;
            });

            $phone_number = $value['buy_phonenumber'];
            $accsid = $this->accountSid;
            $auth = $this->authToken;

            $lookup_url = "https://lookups.twilio.com/v1/PhoneNumbers/$phone_number";
            $ch = curl_init($lookup_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, "$accsid:$auth");
            $response = curl_exec($ch);
            curl_close($ch);
            $response_data = json_decode($response, true);
            $phone = $response_data['phone_number'];

            foreach($filtered_forms as $row) {
                $access_token = $value['facebook_access_token'];
                $form_id = $row['form_id'];
                
                $leads = $this->Facebook_model->get_leads_via_form_id($form_id);
                
                // echo '<pre>';
                // print_r($leads);
                // continue;

                //CURL HERE
                $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://graph.facebook.com/v19.0/'.$form_id.'/leads?access_token='.$access_token.'&fields=created_time%2Cid%2Cad_id%2Cform_id%2Cfield_data',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_POSTFIELDS => 'access_token=%3CACCESS_TOKEN%3E&fields=created_time%2Cid%2Cad_id%2Cform_id%2Cfield_data',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/x-www-form-urlencoded',
                    'Cookie: ps_l=0; ps_n=0'
                ),
                ));

                $response = curl_exec($curl);

                curl_close($curl);
                $response = json_decode($response);

                foreach ($response->data as $res) {
                    $sortedFieldData = array();
                    foreach ($res->field_data as $field) {
                        if ($field->name === 'FULL_NAME') {
                            array_unshift($sortedFieldData, $field);
                        } else {
                            $sortedFieldData[] = $field;
                        }
                    }
                    $res->field_data = $sortedFieldData;
                }

                $insert = [];
                foreach ($response->data as $res) {
                    $leadKey = array_search($res->id, array_column($leads, 'facebook_lead_id'));
                    
                    if(gettype($leadKey) != "boolean"){
                        continue;
                    }

                    $temp = [];
                    foreach ($res->field_data as $field) {
                        $field_name = $field->name;
                        $field_value = $field->values[0]; // Assuming there's only one value
                        $name_split = 0;

                        if ($field_name == "FULL_NAME") {
                            $name_split = explode(' ', $field_value);
                            $temp['first_name'] = $name_split[0];
                            $temp['last_name'] = $name_split[1];
                        } else if ($field_name == "EMAIL") {
                            $temp['email'] = $field_value;


                            // $mail_config['to'] = 'm.ziaroshan7@gmail.com';
                            $mail_config['to'] = $temp['email'];
                            $mail_config['from'] = $user['email'];
                            $mail_config['subject'] = 'Thankyou for your Interest on our listing  - Let`s Discuss';
                            $mail_config['message'] = "<p>Hi </p>";
                            $mail_config['message'] .= "<p><b>". $temp['first_name'] . " " . $temp['last_name'] ."</b>, this is ". $user['fullname'] .". </p>";
                            $mail_config['message'] .= "<p>Thanks for expressing interest. I'd love to help you find the perfect property . When are you available for a quick chat? Please call me at </p>";
                            $mail_config['message'] .= "<p>".$phone."</p>";

                            $mail = $this->send_email($mail_config, $value['mail_type'], $value['apikeysendgrid'], $value['email_send'], $value['maileremail'], $value['password'], $value['security'], $value['port'], $value['host']);
                            
                            $filename = 'mail_leads.txt';
                            $timestampedPayload = "[" . date('Y-m-d H:i:s') . "] " . $mail? "Mail Sent": "Mail Not Sent" . "\n";
                            file_put_contents($filename, $timestampedPayload, FILE_APPEND);

                        } else if ($field_name == "PHONE") {
                            $temp['phone_number'] = $field_value;

                            $sms = "Hi ". $temp['first_name'] . " ". $temp['last_name']  ." , it's ". $user['fullname'] ." from ". $user['brokerage_name'] .". Please let me know when ready to chat? Call ". $phone .". Cheers!";
                            $sid = $this->sendSMS($temp['phone_number'], $sms, $phone);
                            // $sid = $this->sendSMS('923208750853', $sms, $phone);

                            $filename = 'sms_leads.txt';
                            $timestampedPayload = "[" . date('Y-m-d H:i:s') . "] " . $sid? $sid . "  SMS SENT": "SMS Not Sent" . "\n";
                            file_put_contents($filename, $timestampedPayload, FILE_APPEND);

                        }
                    }
                    $temp['chunk'] = $chunk;
                    $temp['from_facebook'] = 1;
                    $temp['facebook_lead_id'] = $res->id;
                    $temp['facebook_form_id'] = $form_id;
                    $temp['lead_project_id'] = 0;
                    $temp['lead_source'] = "FACEBOOK";
                    $temp['created_by'] = $value['id'];
                    $temp['created_at'] = date('Y-m-d H:i:s', strtotime($res->created_time));
                    
                    array_push($insert, $temp);
                }

                if(sizeof($insert) > 0){
                    $pool = $this->Facebook_model->insert_leads($insert);

                    $message = "<h2>Hello Admin,</h2><br>";
                    $message .= "<p>". sizeof($insert) ." leads has successfully imported from Facebook. Please check the CRM for more information.</p>";
                    $message .= "<br><br><h3>Regards,</h3>";
                    $message .= "<p>Velora CRM Support Team</p>";
                    $message .= "<p>+1 888 315 2726</p>";
                    $message .= "<p><a href='mailto:support@veloracrm.com'>support@veloracrm.com</a></p>";
                    $message .= "<p>veloracrm.com</p>";

                    $mail_config['to'] = "m.ziaroshan7@gmail.com";
                    $mail_config['from'] = EMAIL_SENDGRID;
                    $mail_config['subject'] = "Facebook Leads Imported.";
                    $mail_config['message'] = $message;

                    $send_email = $this->sendActivityEmail($mail_config);
                    
                    $filename = 'cron_error_logs.txt';
                    $timestampedPayload = "[" . date('Y-m-d H:i:s') . "] " . $pool . "\n";
                    file_put_contents($filename, $timestampedPayload, FILE_APPEND);
                }
            }
        }

        echo "DONE";
        
    }
}
