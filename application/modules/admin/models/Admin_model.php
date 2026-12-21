<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {

	public function __construct(){
        parent::__construct();
        date_default_timezone_set("Asia/Karachi");
        $this->__currentdatetime = date("Y-m-d h:i:s", time());
    }

    public function application_configs(){
        // echo "HY";
    }

    public function login_submit($params){
        return ($this->db->select('`id`, `status`, username, email')->from('admin_users')->where('email', $params['email'])->where('password', $params['password'])->get()->result_array());

    }

    public function add_admin_submit($params){
        return $this->db->insert('admin_users', $params);
    }
    public function add_package_submit($params){
        return $this->db->insert('packages', $params);
    }
    
    public function get_admin_via_id($params){
        return $this->db->select('*')->from('admin_users')->where('id', $params)->get()->row_array();
    }
    public function get_package_via_id($params){
        return $this->db->select('*')->from('packages')->where('id', $params)->get()->row_array();
    }

    public function get_packages(){
        return $this->db->select('*')->from('packages')->get()->result_array();
    }

    
    public function edit_admin_submit($params){
        return $this->db->where('id', $params['id'])->update('admin_users', $params);
    }
    public function update_package_submit($params){
        return $this->db->where('id', $params['id'])->update('packages', $params);
    }
    
    public function get_admin_users(){
        return $this->db->select('*')->from('admin_users')->get()->result_array();
    }
    public function get_admin_packages(){
        return $this->db->select('*')->from('packages')->get()->result_array();
    }
    
    public function get_leads(){
        return $this->db->select('*')->from('leads')->get()->result_array();
    }

    public function customerscount(){
        return $this->db->select('COUNT(*) as customers_count')->from('customers_users')->get()->row()->customers_count;
    }

    public function agentscount(){
        return $this->db->select('COUNT(*) as agents_count')->from('agents_users')->get()->row()->agents_count;
    }

    public function smscount(){
        return $this->db->select('COUNT(*) as smscount')->from('sms_log')->get()->row()->smscount;
    }

    public function emailcount(){
        return $this->db->select('COUNT(*) as emailcount')->from('email_log')->get()->row()->emailcount;
    }

    public function callcount(){
        return $this->db->select('COUNT(*) as callcount')->from('call_log')->get()->row()->callcount;
    }


    public function get_admin_customers(){
       $sql = 'SELECT cu.*, packages.package_name, pj.is_demo, pj.demo_end_date, pj.plan_expires_at,
                      CASE WHEN pj.email = cu.email THEN "Owner" ELSE "Admin" END AS role
               FROM customers_users cu
               LEFT JOIN projects pj ON pj.id = cu.project
               LEFT JOIN packages ON packages.id = cu.pkg
               ORDER BY cu.created_at DESC';
       return $this->db->query($sql)->result_array();
    }

    public function get_admin_agents(){
        return $this->db->select('au.*, cu.fullname as creator')->from('agents_users au')->join('customers_users cu', 'cu.id = au.created_by', 'left')->get()->result_array();
    }

    public function get_admin_sells(){
        return $this->db->select('packages_sell_logs.*, customers_users.email as buyed_by, customers_users.fullname, packages.package_name')->from('packages_sell_logs')
        ->join('customers_users', 'customers_users.id = packages_sell_logs.customer_id', 'left')
        ->join('projects', 'projects.id = customers_users.project', 'left')
        ->join('packages', 'packages.id = packages_sell_logs.package_id', 'left')
        ->get()->result_array();
    }

    public function get_admin_details_by_id($params)
    {
        return $this->db->select('*')->from('admin_users')->where('id', $params)->get()->result_array();
    }

    
    public function edit_settings_submit($params)
    {
        return $this->db->where('id', $params['id'])->update('admin_users', $params);
    }


    public function add_project($params)
    {
        $this->db->insert('projects', $params);
        return $this->db->insert_id();
    }

    public function add_customer($params)
    {
        return $this->db->insert('customers_users', $params);
    }

    public function get_customer_via_id($params)
    {
        return $this->db->select('*')->from('customers_users')->where('id', $params)->get()->row_array();
    }
    
    public function edit_customer_submit($params){
        return $this->db->where('id', $params['id'])->update('customers_users', $params);
    }

    public function import_leads_submit($params)
    {
        return $this->db->insert_batch('leads', $params);
    }

    public function get_leads_via_project_assigned_by_admin($params)
    {
        // return $this->db->select('*')->from('leads')->where('lead_project_id', $params)->get();
        return $this->db->select('leads.*, customers_users.fullname as customer_name')
        ->from('leads')
        ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
        ->where('customers_users.project', $params)
        ->where('leads.lead_project_id', 24)
        ->get()
        ->result_array();
    }


    // ---- Plans (manual, offline payments) ----

    public function get_active_packages()
    {
        return $this->db->where('status', 1)->order_by('package_price', 'ASC')->get('packages')->result_array();
    }

    public function count_project_agents($project_id)
    {
        return (int) $this->db->from('agents_users')
            ->join('customers_users', 'customers_users.id = agents_users.created_by')
            ->where('customers_users.project', $project_id)
            ->count_all_results();
    }

    public function update_project($project_id, $fields)
    {
        return $this->db->where('id', $project_id)->update('projects', $fields);
    }

    /** Every user of the client account shows the same package. */
    public function set_project_package($project_id, $package_id)
    {
        return $this->db->where('project', $project_id)->update('customers_users', array('pkg' => $package_id));
    }

    public function add_sell_log($row)
    {
        return $this->db->insert('packages_sell_logs', $row);
    }

    public function get_plan_history($project_id)
    {
        return $this->db->select('packages_sell_logs.*, packages.package_name, admin_users.username AS assigned_by_name')
            ->from('packages_sell_logs')
            ->join('packages', 'packages.id = packages_sell_logs.package_id', 'left')
            ->join('admin_users', 'admin_users.id = packages_sell_logs.assigned_by', 'left')
            ->where('packages_sell_logs.project_id', $project_id)
            ->order_by('packages_sell_logs.created_at', 'DESC')
            ->get()->result_array();
    }
}