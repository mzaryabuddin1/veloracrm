<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agent_model extends CI_Model {

	public function __construct(){
        parent::__construct();
        date_default_timezone_set("Asia/Karachi");
        $this->__currentdatetime = date("Y-m-d h:i:s", time());
    }

    public function application_configs(){
        // echo "HY";
    }

    public function login_submit($params){
        return (
            $this->db->select('agents_users.*, logo_image, projects.email as project_email, projects.id as project_id, projects.buy_phonenumber, projects.is_demo, projects.demo_end_date, projects.contact_number_appsid, projects.email_balance, projects.call_balance, projects.sms_balance')
            ->from('agents_users')
            ->join('customers_users', 'customers_users.id = agents_users.created_by', 'left')
            ->join('projects', 'projects.id = customers_users.project', 'left')
            ->where('agents_users.email', $params['email'])
            ->where('agents_users.password', $params['password'])
            ->get()
            ->result_array());
    }

    public function get_agent_leads_by_id($params)
    {
        return $this->db->select('
        leads.`id`, leads.`first_name`, leads.`log`,leads.`last_name`, agents_users.`fullname` as agentname, leads.`phone_number`, leads.`email`, leads.`lead_project_id`, lead_project.`name` as project_name, leads.`created_by`, leads.`created_at`, leads.`updated_by`, leads.`updated_at`, leads.email
        ')->from('leads')
            ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
            ->join('lead_project', 'lead_project.id = leads.lead_project_id', 'left')
            ->join('agents_users', 'agents_users.id = leads.assign_to', 'left')
            ->where('leads.assign_to', $params)
            ->get()
            ->result_array();
    }
    
    public function get_customer_sms_by_project($params)
    {
        return $this->db->select('sms_log.id, leads.first_name, leads.last_name, leads.phone_number, leads.email ,sms_log.sms, sms_log.created_at')
        ->from('sms_log')
        ->join('leads', 'leads.id = sms_log.lead_id', 'left')
        ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
        ->where('customers_users.project', $params)->get();
    }

    public function add_leads_submit($params)
    {
        $this->db->insert('leads', $params);
        return $this->db->insert_id();
    }
    
    public function get_customer_by_agent($params)
    {
        return $this->db->select('agents_users.*, customers_users.id as agent_customer')
        ->from('agents_users')
        ->join('customers_users', 'customers_users.id = agents_users.created_by', 'left')
        ->where('agents_users.id', $params)->get()->result_array();
    }

    public function get_customer_calls_by_project($params)
    {
        return $this->db->select('call_log.id, call_log.created_at, leads.first_name, leads.last_name, leads.phone_number, leads.email')
        ->from('call_log')
        ->join('leads', 'leads.id = call_log.lead_id', 'left')
        ->where('leads.lead_project_id', $params)->get();
    }

    public function get_customer_emails_by_project($params)
    {
        return $this->db->select('email_log.id, email_log.email, email_log.created_at, leads.first_name, leads.last_name, leads.phone_number, leads.email as lead_email')
        ->from('email_log')
        ->join('leads', 'leads.id = email_log.lead_id', 'left')
        ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
        ->where('customers_users.project', $params)->get();
    }

    public function get_balances_by_project($params)
    {
        return $this->db->select('*')
        ->from('projects')
        ->where('id', $params)->get()->result_array();
    }

    public function reduce_call_balance($params)
    {
        $sql = "UPDATE `projects` SET `call_balance` = `call_balance` - 1 WHERE `id` = '".$params."' ";
        return $this->db->query($sql);
    }

    
    public function reduce_sms_balance($params)
    {
        $sql = "UPDATE `projects` SET `sms_balance` = `sms_balance` - 1 WHERE `id` = '".$params."' ";
        return $this->db->query($sql);
    }

    public function reduce_email_balance($params)
    {
        $sql = "UPDATE `projects` SET `email_balance` = `email_balance` - 1 WHERE `id` = '".$params."' ";
        return $this->db->query($sql);
    }

    public function get_agent_tasks_by_id($params)
    {
        return $this->db->select('
        task_management.*
        ')->from('task_management')
            ->join('customers_users', 'customers_users.id = task_management.created_by', 'left')
            ->join('agents_users', 'agents_users.id = task_management.assign_to', 'left')
            ->where('task_management.assign_to', $params)
            ->where('task_management.status', 1)
            ->get()
            ->result_array();
    }

    public function get_agent_leads_tasks_by_id($params)
    {
        return $this->db->select('
        lead_task_management.*
        ')->from('lead_task_management')
            ->join('customers_users', 'customers_users.id = lead_task_management.created_by', 'left')
            ->join('agents_users', 'agents_users.id = lead_task_management.assign_to', 'left')
            ->where('lead_task_management.assign_to', $params)
            ->where('lead_task_management.status', 1)
            ->get()
            ->result_array();
    }
    public function get_agent_tasks_by_id_2($params)
    {
        return $this->db->select('
        task_management.*
        ')->from('task_management')
            ->join('customers_users', 'customers_users.id = task_management.created_by', 'left')
            ->join('agents_users', 'agents_users.id = task_management.assign_to', 'left')
            ->where('task_management.assign_to', $params)
            ->where('task_management.status', 1)
            ->get();
    }
    
    public function mark_completed($params)
    {
        $sql = "UPDATE `task_management` SET `is_completed` = 1 WHERE `id` = '". $params['id']. "' AND assign_to = '". $_SESSION['agent_id']. "';";
        return $this->db->query($sql);
    }

    public function mark_completed_lead_task($params)
    {
        $sql = "UPDATE `lead_task_management` SET `is_completed` = 1 WHERE `id` = '". $params['id']. "' AND assign_to = '". $_SESSION['agent_id']. "' AND lead_id = '". $params['lead_id'] ."';";
        return $this->db->query($sql);
    }

    // public function get_lead_by_id($params)
    // {
    //     return $this->db
    //     ->select('*')
    //     ->from('leads')
    //     ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
    //     ->where('customers_users.project', $_SESSION['customer_project'])
    //     ->where('leads.id', $params)
    //     ->get()->row_array();
    // }

    public function get_project_by_agent_project($params)
    {
        return $this->db->select('lead_project.*')->from('lead_project')
            ->join('customers_users', 'customers_users.id = lead_project.created_by', 'left')
            ->where('customers_users.project', $params)
            ->get()
            ->result();
    }

    public function edit_leads_submit($params)
    {

        $sql = "UPDATE `leads` le
        LEFT JOIN customers_users cu ON cu.`id` = le.`created_by`
        SET le.`first_name` = '" . $params['first_name'] . "', 
            le.`last_name` = '" . $params['last_name'] . "', 
            le.`phone_number` = '" . $params['phone_number'] . "', 
            le.`lead_project_id` = '" . $params['lead_project_id'] . "', 
            le.`lead_status_id` = '" . $params['lead_status_id'] . "', 
            le.`email` = '" . $params['email'] . "',
            le.`lead_source` = '" . $params['lead_source'] . "',
            le.`remarks` = '" . $params['remarks'] . "',
            le.`country` = '" . $params['country'] . "',
            le.`city` = '" . $params['city'] . "',
            le.`address` = '" . $params['address'] . "',
            le.`zip` = '" . $params['zip'] . "',
            le.`updated_by` = '" . $params['updated_by'] . "'
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['agent_project'] . "';
        ";
        return $this->db->query($sql);
    }

    public function get_leads_by_id($params)
    {
        return $this->db->select('leads.*, country.nicename, country.nicename as country_id, cities.name as cityname, cities.id as city_id, agents_users.fullname as agentname')->from('leads')->where('leads.id', $params)
        ->join('country', 'country.id = leads.country', 'left')
        ->join('cities', 'cities.id = leads.city', 'left')
        ->join('agents_users', 'agents_users.id = leads.assign_to', 'left')
        ->get()->row();
    }
   

    
    public function import_leads_submit($params)
    {
        return $this->db->insert_batch('leads', $params);
    }

    public function update_call_lead($params)
    {
        $sql = "UPDATE `leads` SET `log` = '". $params['log']. "' WHERE `id` = '". $params['id']. "' AND assign_to = '". $_SESSION['agent_id']. "' ; ";
        return $this->db->query($sql);
    }

    public function update_call_lead_agent($params)
    {
        $sql = "UPDATE `leads` SET assign_to = '". $_SESSION['agent_id']. "' WHERE `id` = '". $params. "' ; ";
        return $this->db->query($sql);
    }

    public function update_last_login($params)
    {
        $sql = "UPDATE `agents_users` SET last_logged_in = '". $params['last_logged_in'] . "' WHERE `id` = '". $params['id']. "' ; ";
        return $this->db->query($sql);
    }

    public function insert_sms_log($params)
    {
        return $this->db->insert('sms_log', $params);
    }

    public function insert_call_log($params)
    {
        return $this->db->insert('call_log', $params);
    }

    public function insert_email_log($params)
    {
        return $this->db->insert('email_log', $params);
    }

    public function get_sms_by_lead_id($params)
    {
        // echo $params;
        // exit;
        return $this->db
            ->select('*')
            ->from('sms_log')
            ->where('lead_id', $params)
            ->get()->result_array();
    }

    
    public function get_email_template_by_id($params)
    {
        return $this->db->select('email_template.*')->from('email_template')
            ->where('email_template.id', $params)
            ->get()
            ->result_array();
    }

    public function get_agent_details_by_id($params)
    {
        return $this->db->select('*')->from('agents_users')->where('id', $params)->get()->result_array();
    }

        
    public function edit_settings_submit($params)
    {
        return $this->db->where('id', $params['id'])->update('agents_users', $params);
    }

    public function get_agent_by_email($params)
    {
        return $this->db->select('*')->from('agents_users')->where('email', $params)->get()->result_array();
    }

    
    public function reset_password($params)
    {
        return $this->db->where('email', $params['email'])->update('agents_users', $params);
    }

    
    public function get_email_assign_by_id($params)
    {
        return $this->db
        ->select('customers_users.email as customeremail, agents_users.email as agentemail')
        ->from('task_management')
        ->join('customers_users', 'customers_users.id = task_management.created_by', 'left')
        ->join('agents_users', 'agents_users.id = task_management.assign_to', 'left')
        ->where('customers_users.project', $_SESSION['customer_project'])
        ->where('task_management.id', $params)
        ->get()->result_array();
        // return $this->db->select('*')->from('task_management')->where('id', $params)->get()->row_array();
    }
    public function get_lead_by_id($params)
    {
        return $this->db
            ->select('*')
            ->from('leads')
            ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
            // ->where('customers_users.project', $_SESSION['customer_project'])
            ->where('leads.id', $params)
            ->get()->row_array();
    }

    public function get_agent_email_templates_by_agent_id($params)
    {
        return $this->db->select('email_template.*')
        ->from('email_template')
        ->join('agents_users', 'agents_users.created_by = email_template.created_by', 'left')
        ->where('agents_users.id', $params)
        ->get()
        ->result_array();
    }

    
    public function get_lead_statuses()
    {
        return $this->db->select('*')->from('lead_status')->get()->result_array();
    }

    
    public function get_countries()
    {
        return $this->db->select('*')->from('country')->get()->result();
    }

    
    public function get_agent_email_template_by_project($params)
    {
        return $this->db->select('
        email_template.* 
        ')->from('email_template')
            ->join('customers_users', 'customers_users.id = email_template.created_by', 'left')
            ->where('customers_users.project', $params)
            ->get()
            ->result_array();
    }

    public function add_email_template_submit($params)
    {
        return $this->db->insert('email_template', $params);
    }

    
    public function get_tempalte_by_id($params)
    {
        return $this->db->select('*')->from('email_template')->where('id', $params)->get()->row();
    }
    
    public function edit_email_template_submit($params)
    {
        $sql = "UPDATE `email_template` le
        LEFT JOIN customers_users cu ON cu.`id` = le.`created_by`
        SET le.`template_name` = '" . $params['template_name'] . "', 
            le.`subject` = '" . $params['subject'] . "', 
            le.`template_html` = '" . $params['template_html'] . "', 
            le.`status` = '" . $params['status'] . "', 
            le.`updated_at` = '" . $params['updated_at'] . "',
            le.`updated_by` = '" . $params['updated_by'] . "'
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['agent_project'] . "';
        ";
        return $this->db->query($sql);
    }

    
    public function get_mail_connector()
    {
        return $this->db->select('*')->from('agents_users')->where('id', $_SESSION['agent_id'])->get()->row_array();
    }

    public function connect_email($params)
    {
        return $this->db->where('id', $_SESSION['agent_id'])->update('agents_users', $params);
    }

    public function get_lead_task_by_id($params)
    {
        return $this->db->select('*')->from('lead_task_management')->where('lead_id', $params['lead_id'])->where('id', $params['id'])->get()->row_array();
    }
    
    public function add_lead_task_comments($params)
    {
        return $this->db->where('id', $params['id'])->where('lead_id', $params['lead_id'])->update('lead_task_management', $params);
    }
    
    public function get_agent_task_by_id($params)
    {
        return $this->db->select('*')->from('task_management')->where('id', $params['id'])->get()->row_array();
    }
    
    public function add_agent_task_comments($params)
    {
        return $this->db->where('id', $params['id'])->update('task_management', $params);
    }

    public function add_task_submit($params)
    {
        return $this->db->insert('task_management', $params);
    }

}