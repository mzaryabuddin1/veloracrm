<?php
defined('BASEPATH') or exit('No direct script access allowed');

/** Public product page at "/". Sign in / Sign up lead into the CRM. */
class Landing extends CI_Controller
{
	public function index()
	{
		$data['packages'] = $this->db->where('status', 1)->order_by('package_price', 'ASC')->get('packages')->result_array();
		$data['signed_in'] = !empty($_SESSION['customer_id']);
		$this->load->view('landing_view', $data);
	}
}
