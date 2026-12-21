<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Facebook_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set("Asia/Karachi");
        $this->__currentdatetime = date("Y-m-d h:i:s", time());
    }

    public function get_projects() {
        return $this->db->select('*')->from('projects')->where('facebook_access_token IS NOT NULL')->where('token_expire_date >=', $this->__currentdatetime)->get()->result_array();
    }

    public function get_customer_via_email($email) {
        return $this->db->select('*')->from('customers_users')->where('email', $email)->get()->row_array();
    }

    public function insert_leads($insert) {
        return $this->db->insert_batch('leads', $insert);
    }

    public function get_form_ids($projects) {
        $projectIds = array_column($projects, 'id');
        return $this->db->select('project_id, form_id')->from('facebook_form_ids')->where_in('project_id', $projectIds)->where('status', 1)->get()->result_array();
    }

    public function get_leads_via_form_id($form_id) {
        return $this->db->select('facebook_lead_id')->from('leads')->where('facebook_form_id', $form_id)->get()->result_array();
    }
}
