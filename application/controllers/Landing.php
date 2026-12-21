<?php
defined('BASEPATH') or exit('No direct script access allowed');

/** Public product page at "/". Sign in / Sign up lead into the CRM. */
class Landing extends CI_Controller
{
	public function index()
	{
		$packages = $this->db->where('status', 1)->order_by('package_price', 'ASC')->get('packages');
		if ($packages === false) {
			error_log('CRM landing page could not load packages. Check database connectivity and migrations.');
			show_error('The CRM is temporarily unavailable.', 503);
			return;
		}
		$data['packages'] = $packages->result_array();
		$data['signed_in'] = !empty($_SESSION['customer_id']);
		$this->load->view('landing_view', $data);
	}
}
