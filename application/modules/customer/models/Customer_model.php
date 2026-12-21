<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set("Asia/Karachi");
        $this->__currentdatetime = date("Y-m-d h:i:s", time());
    }

    public function application_configs()
    {
        // echo "HY";
    }

    public function register_project($params)
    {
        $this->db->insert('projects', $params);
        return $this->db->insert_id();
    }
    
    public function register_customer($params)
    {
        $this->db->insert('customers_users', $params);
        return $this->db->insert_id();
    }

    public function login_submit($params)
    {
        return ($this->db->select('customers_users.*, projects.*, projects.email as project_email, customers_users.id as customer_id, packages.package_name as package_name')
        ->from('customers_users')
        ->join('projects', 'projects.id = customers_users.project', 'left')
        ->join('packages', 'packages.id = customers_users.pkg', 'left')
        ->where('customers_users.email', $params['email'])
        ->where('customers_users.password', $params['password'])
        ->get()
        ->result_array());
    }

    public function get_customer_admins_by_project($params)
    {
        return $this->db->select('
        `id`, 
        `fullname`, 
        `email`, 
        `project`, 
        `phone_number`, 
        `status`
        ')->from('customers_users')
            ->where('project', $params)
            ->get()
            ->result_array();
    }

    
    public function insert_email_log($params)
    {
        return $this->db->insert('email_log', $params);
    }

    public function delete_lead_task($params)
    {
        return $this->db->delete('lead_task_management', array('id' => $params));
    }

    public function update_lead_task($params)
    {
        return $this->db->update_batch('lead_task_management', $params, 'lead_id');

    }

    public function get_customer_agents_by_project($params)
    {
        return $this->db->select('agents_users.id, agents_users.last_logged_in, agents_users.`fullname`, agents_users.`email`, agents_users.`status`, agents_users.`phone_number`')->from('agents_users')
            ->join('customers_users', 'customers_users.id = agents_users.created_by')
            ->where('customers_users.project', $params)
            ->get()
            ->result_array();
    }

    public function get_email_template_by_id($params)
    {
        return $this->db->select('email_template.*')->from('email_template')
            ->where('email_template.id', $params)
            ->get()
            ->result_array();
    }

    public function getemaillogbyid($params)
    {
        return $this->db->select('email_log.*')->from('email_log')
            ->where('email_log.id', $params)
            ->get()
            ->row_array();
    }

    public function get_admin_via_id($params)
    {
        return $this->db->select('*')->from('customers_users')->where('id', $params)->where('project', $_SESSION['customer_project'])->get()->row_array();
    }

    public function add_admin_submit($params)
    {
        return $this->db->insert('customers_users', $params);
    }

    public function edit_admin_submit($params)
    {
        return $this->db->where('id', $params['id'])->where('project', $_SESSION['customer_project'])->update('customers_users', $params);
    }

    public function update_software_logo($params)
    {
        return $this->db->where('id', $_SESSION['customer_project'])->update('projects', $params);
    }

    public function reset_password($params)
    {
        return $this->db->where('email', $params['email'])->update('customers_users', $params);
    }

    public function add_agent_submit($params)
    {
        // print_r($params);
        return $this->db->insert('agents_users', $params);
    }

    public function minus_agent_balance()
    {
        $project = $this->db->select('projects.*')->from('customers_users')->join('projects', 'projects.id = customers_users.project')->where('customers_users.id', $_SESSION['customer_id'])->get()->row_array();
        if($project['no_of_agents'] > 0)
            return $this->db->set('no_of_agents', ((int)$project['no_of_agents'] - 1))->where('id', $project['id'])->update('projects');
        else
            return false;
    }

    public function get_agent_via_id($params)
    {
        return $this->db->select('agents_users.*')->from('agents_users')
            ->join('customers_users', 'customers_users.id = agents_users.created_by')
            ->where('agents_users.id', $params)
            ->where('customers_users.project', $_SESSION['customer_project'])
            ->get()->row_array();
    }

    public function get_agent_via_project($params)
    {
        return $this->db->select('agents_users.email')->from('agents_users')
            ->join('customers_users', 'customers_users.id = agents_users.created_by')
            ->where('customers_users.project', $params)
            ->get()->result_array();
    }

    public function edit_agent_submit($params)
    {
        $sql = "UPDATE agents_users 
        JOIN customers_users ON agents_users.created_by = customers_users.id
        SET agents_users.status = '" . $params['status'] . "', 
            agents_users.fullname = '" . $params['fullname'] . "', 
            agents_users.phone_number = '" . $params['phone_number'] . "'
            " . ((isset($params['password'])) ? ', agents_users.password = "' . $params['password'] . '"' : '') . "
            WHERE agents_users.id = '" . $params['id'] . "' AND customers_users.project = '" . $_SESSION['customer_project'] . "';
        ";
        return $this->db->query($sql);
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

    public function get_customer_leads_by_project($params)
    {
        return $this->db->select('
                leads.`id`, leads.`first_name`, leads.`last_name`, leads.lead_source, leads.is_sms_verified, leads.is_call_verified, lead_status.name as lead_status_name, leads.is_email_verified, agents_users.`fullname` as agentname, leads.`phone_number`, leads.`email`, leads.`lead_project_id`, lead_project.`name` as project_name, leads.`created_by`, leads.`created_at`, leads.`updated_by`, leads.`updated_at`, leads.email
            ')->from('leads')
                ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
                ->join('lead_project', 'lead_project.id = leads.lead_project_id', 'left')
                ->join('agents_users', 'agents_users.id = leads.assign_to', 'left')
                ->join('lead_status', 'lead_status.id = leads.lead_status_id', 'left')
                ->where('customers_users.project', $params)
                ->order_by('leads.created_at', 'DESC') // Order by created_at in descending order (newest first)
                ->limit(50) // Limit the result to 50 rows
                ->get()
                ->result_array();
    }

    public function gettasks($params)
    {
        return $this->db->select('task_management.*, agents_users.*')
        ->from('task_management')
        ->join('customers_users', 'customers_users.id = task_management.created_by', 'left')
        ->join('agents_users', 'agents_users.id = task_management.assign_to', 'left')
        ->where('customers_users.project', $params)
        ->where('task_management.status', 1)->get();
    }
    
    public function gettasksown($params)
    {
        return $this->db->select('task_management_admins.*')
        ->from('task_management_admins')
        ->where('task_management_admins.created_by', $params)
        ->where('task_management_admins.status', 1)->get()->result_array();
    }

    public function mark_completed($params)
    {
        $sql = "UPDATE `task_management_admins` SET `is_completed` = 1 WHERE `id` = '". $params['id']. "';";
        return $this->db->query($sql);
    }

    public function mark_completed_admin($params)
    {
        $sql = "UPDATE `task_management_admins` 
        LEFT JOIN `customers_users` ON `customers_users`.id = `task_management_admins`.assign_by
        SET `task_management_admins`.`is_completed` = 1
        WHERE `task_management_admins`.`id` = '".$params['id']."' AND `customers_users`.`project` = '".$_SESSION['customer_project']."';";
        return $this->db->query($sql);
    }
    
    public function get_customer_sms_by_project($params)
    {
        return $this->db->select('sms_log.id, leads.first_name, leads.last_name, leads.phone_number, leads.email ,sms_log.sms, sms_log.created_at')
        ->from('sms_log')
        ->join('leads', 'leads.id = sms_log.lead_id', 'left')
        ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
        ->where('customers_users.project', $params)->get();
    }
    public function get_customer_calls_by_project($params)
    {
        return $this->db->select('call_log.id, call_log.created_at, leads.first_name, leads.last_name, leads.phone_number, leads.email')
        ->from('call_log')
        ->join('leads', 'leads.id = call_log.lead_id', 'left')
        ->where('leads.created_by', $params)->get();
    }
    public function get_customer_emails_by_project($params)
    {
        return $this->db->select('email_log.id, email_log.email, email_log.created_at, leads.first_name, leads.last_name, leads.phone_number, leads.email as lead_email')
        ->from('email_log')
        ->join('leads', 'leads.id = email_log.lead_id', 'left')
        ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
        ->where('customers_users.project', $params)->get();
    }
    public function get_customer_balances_by_project($params)
    {
        return $this->db->select('*')
        ->from('projects')
        ->where('id', $params)->get()->result_array();
    }

    public function get_project_leads($params)
    {
        return $this->db->select('*')->from('leads')->where_in('id', $params)->get()->result_array();
    }

    public function get_lead_statuses()
    {
        return $this->db->select('*')->from('lead_status')->get()->result_array();
    }
    
    public function get_lead_via_id($params)
    {
        return $this->db->select('first_name, last_name')->from('leads')->where('id', $params)->get()->row_array();
    }

    public function get_customer_details_by_id($params)
    {
        return $this->db->select('customers_users.*, packages.package_name')
        ->from('customers_users')
        ->join('packages', 'packages.id = customers_users.pkg', 'left')
        ->where('customers_users.id', $params)
        ->get()->result_array();
    }

    public function get_customer_by_email($params)
    {
        return $this->db->select('*')->from('customers_users')->where('email', $params)->get()->result_array();
    }

    public function get_active_packages()
    {
        return $this->db->select('*')->from('packages')->where('status', 1)->get()->result_array();
    }

    public function get_customer_balance_by_project()
    {
        return $this->db->select('*')->from('projects')->where('id', $_SESSION['customer_project'])->get()->row_array();
    }

    public function get_active_packages_by_id($params)
    {
        return $this->db->select('*')->from('packages')->where('status', 1)->where('id', $params)->get()->row_array();
    }

    public function customer_leads_filter_submit($params)
    {
        $this->db->select('leads.*, lead_project.`name` as project_name, lead_status.name as lead_status_name')->from('leads');
        $this->db->join('customers_users', 'customers_users.id = leads.created_by', 'left');
        $this->db->join('lead_project', 'lead_project.id = leads.lead_project_id', 'left');
        $this->db->join('lead_status', 'lead_status.id = leads.lead_status_id', 'left');
        if ($params['from_date']) {
            $this->db->where('leads.created_at >=', $params['from_date']);
        }
        if ($params['to_date']) {
            $this->db->where('leads.created_at <=', $params['to_date']);
        }
        if ($params['customer_name']) {
            $name_parts = explode(' ', $params['customer_name']);
            $provided_first_name = $name_parts[0];
            $provided_last_name = isset($name_parts[1]) ? $name_parts[1] : '';
            $this->db->where('(leads.first_name = "' . $provided_first_name . '" AND leads.last_name = "' . $provided_last_name . '")');
            $this->db->or_where('(leads.first_name = "' . $provided_first_name . '" AND "' . $provided_last_name . '" = "")');
        }
        if ($params['phone']) {
            $this->db->where('leads.phone_number =', $params['phone']);
        }
        if ($params['email']) {
            $this->db->where('leads.email =', $params['email']);
        }
        if ($params['lead_project_id']) {
            $this->db->where('leads.lead_project_id =', $params['lead_project_id']);
        }
        if ($params['lead_status_id']) {
            $this->db->where('leads.lead_status_id =', $params['lead_status_id']);
        }
        if ($params['lead_source']) {
            $this->db->where('leads.lead_source =', $params['lead_source']);
        }
        if (isset($params['page']) && $params['page'] == "assign") {
            $this->db->where('leads.assign_to is NULL');
        }
        $this->db->where('customers_users.project =', $_SESSION['customer_project']);
        return $this->db->get()->result_array();
    }

    public function get_customer_projects_by_project($params)
    {
        return $this->db->select('
        lead_project.*
        ')->from('lead_project')
            ->join('customers_users', 'customers_users.id = lead_project.created_by', 'left')
            ->where('customers_users.project', $params)
            ->get()
            ->result_array();
    }

    public function get_customer_tasks_by_project($params)
    {
        return $this->db->select('
        task_management.* , agents_users.email as agent_email
        ')->from('task_management')
            ->join('agents_users', 'agents_users.id = task_management.assign_to', 'left')
            ->join('customers_users', 'customers_users.id = task_management.created_by', 'left')
            ->where('customers_users.project', $params)
            ->get()
            ->result_array();
    }

    public function get_customer_admins_tasks_by_project($params)
    {
        return $this->db->select('
        task_management_admins.* , customers_users.email as customer_email
        ')->from('task_management_admins')
            ->join('customers_users', 'customers_users.id = task_management_admins.assign_to', 'left')
            ->where('customers_users.project', $params)
            ->get()
            ->result_array();
    }

    public function get_customer_email_template_by_project($params)
    {
        return $this->db->select('
        email_template.* 
        ')->from('email_template')
            ->join('customers_users', 'customers_users.id = email_template.created_by', 'left')
            ->where('customers_users.project', $params)
            ->get()
            ->result_array();
    }

    public function get_customer_leads_by_project_unassign($params)
    {
        return $this->db->select('
        leads.`id`, leads.`first_name`, leads.`last_name`, leads.lead_source, agents_users.`fullname` as agentname, leads.`phone_number`, leads.`email`, leads.`lead_project_id`, lead_project.`name` as project_name, leads.`created_by`, leads.`created_at`, leads.`updated_by`, leads.`updated_at`, leads.email
        ')->from('leads')
            ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
            ->join('lead_project', 'lead_project.id = leads.lead_project_id', 'left')
            ->join('agents_users', 'agents_users.id = leads.assign_to', 'left')
            ->where('customers_users.project', $params)
            ->where('leads.assign_to is NULL')
            ->get()
            ->result_array();
    }

    public function get_customer_leads_by_project_assign($params)
    {
        return $this->db->select('
        leads.`id`, leads.`first_name`, leads.`last_name`, agents_users.`fullname` as agentname, leads.`phone_number`, leads.`email`, leads.`lead_project_id`, lead_project.`name` as project_name, leads.`created_by`, leads.`created_at`, leads.`updated_by`, leads.`updated_at`, leads.email
        ')->from('leads')
            ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
            ->join('lead_project', 'lead_project.id = leads.lead_project_id', 'left')
            ->join('agents_users', 'agents_users.id = leads.assign_to', 'left')
            ->where('customers_users.project', $params)
            ->where('leads.assign_to is not NULL')
            ->get()
            ->result_array();
    }



    public function get_project_by_customer_project($params)
    {
        return $this->db->select('lead_project.*')->from('lead_project')
            ->join('customers_users', 'customers_users.id = lead_project.created_by', 'left')
            ->where('customers_users.project', $params)
            ->get()
            ->result();
    }

    public function get_lead_by_id($params)
    {
        return $this->db
            ->select('*')
            ->from('leads')
            ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
            ->where('customers_users.project', $_SESSION['customer_project'])
            ->where('leads.id', $params)
            ->get()->row_array();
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

    public function get_sms_logs_by_project($params)
    {
        // echo $params;
        // exit;
        return $this->db
            ->select('*')
            ->from('sms_log')
            ->where('lead_id', $params)
            ->get()->result_array();
    }

    public function get_customer_email_templates_by_project($params)
    {
        return $this->db
            ->select('email_template.*')
            ->from('email_template')
            ->join('customers_users', 'customers_users.id = email_template.created_by', 'left')
            ->where('customers_users.project', $_SESSION['customer_project'])
            ->where('email_template.status', 1)
            ->get()->result_array();
    }

    public function import_leads_submit($params)
    {
        return $this->db->insert_batch('leads', $params);
    }

    public function leads_assign_submit($params)
    {
        return $this->db->update_batch('leads', $params, 'id');
    }

    public function bulk_edit_leads_submit($params)
    {
        return $this->db->update_batch('leads', $params, 'id');
    }

    public function get_countries()
    {
        return $this->db->select('*')->from('country')->get()->result();
    }

    public function get_cities($params)
    {
        return $this->db->select('*')->from('cities')->where('country_code = ', $params)->get()->result_array();
    }

    public function get_leads_by_id($params)
    {
        return $this->db->select('leads.*, country.nicename, country.nicename as country_id, cities.name as cityname, cities.id as city_id, agents_users.fullname as agentname')->from('leads')->where('leads.id', $params)
        ->join('country', 'country.id = leads.country', 'left')
        ->join('cities', 'cities.id = leads.city', 'left')
        ->join('agents_users', 'agents_users.id = leads.assign_to', 'left')
        ->get()->row();
    }

    public function get_tempalte_by_id($params)
    {
        return $this->db->select('*')->from('email_template')->where('id', $params)->get()->row();
    }

    public function get_project_by_id($params)
    {
        return $this->db->select('*')->from('lead_project')->where('id', $params)->get()->row_array();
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
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['customer_project'] . "';
        ";
        return $this->db->query($sql);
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
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['customer_project'] . "';
        ";
        return $this->db->query($sql);
    }

    public function update_call_lead($params)
    {
        $sql = "UPDATE `leads` le
        LEFT JOIN customers_users cu ON cu.`id` = le.`created_by`
        SET le.`log` = '" . $params['log'] . "'
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['customer_project'] . "';
        ";
        return $this->db->query($sql);
    }

    public function update_call_log($params)
    {
        $data = array(
            'lead_id' => $params
        );
        return $this->db->insert('call_log', $data);
    }

    public function insert_number_purchase_log($params)
    {
        return $this->db->insert('phone_number_buy_log', $params);
    }


    public function verify_call_lead($params)
    {
        $sql = "UPDATE `leads` le
        LEFT JOIN customers_users cu ON cu.`id` = le.`created_by`
        SET le.`is_call_verified` = 1
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['customer_project'] . "';
        ";
        return $this->db->query($sql);
    }

    public function verify_email_lead($params)
    {
        $sql = "UPDATE `leads` le
        LEFT JOIN customers_users cu ON cu.`id` = le.`created_by`
        SET le.`is_email_verified` = 1
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['customer_project'] . "';
        ";
        return $this->db->query($sql);
    }

    public function update_sms_lead_verification($params)
    {
        $sql = "UPDATE `leads` SET `is_sms_verified`= 1 WHERE id = '" . $params . "'";
        return $this->db->query($sql);
    }

    public function edit_project_submit($params)
    {
        return $this->db->where('id', $params['id'])->where('project_id', $_SESSION['customer_project'])->update('lead_project', $params);
    }
    

    public function update_facebook_accesstoken($params)
    {
        return $this->db->where('id', $params['id'])->update('projects', $params);
    }
    
    public function update_customer_balances($params)
    {
        $sql = "UPDATE `projects` SET `email_balance`= `email_balance` + '".$params['email_balance']."' ,`call_balance`=`call_balance` + '".$params['call_balance']."' ,`sms_balance`=`sms_balance` + '".$params['sms_balance']."',`no_of_agents`=`no_of_agents` + '".$params['no_of_agents']."', `updated_at`= '".$params['updated_at']."', is_demo = 0 WHERE id = '".$params['id']."'";
        return $this->db->query($sql);
    }

    public function update_customer_pkg_all($params)
    {
        $sql = "UPDATE `customers_users` SET `pkg`= '".$params['pkg']."' WHERE project = '".$params['project']."'";
        return $this->db->query($sql);
    }

    public function add_leads_submit($params)
    {
        return $this->db->insert('leads', $params);
    }

    public function save_purchase($params)
    {
        return $this->db->insert('packages_sell_logs', $params);
    }

    public function get_leads($params)
    {
        // return $this->db->select('*')->from('leads')->where('lead_project_id', $params)->get();
        return $this->db->select('leads.*')
        ->from('leads')
        ->join('customers_users', 'customers_users.id = leads.created_by', 'left')
        ->where('customers_users.project', $params)
        ->get();
    }

    public function get_users($params)
    {
        return $this->db->select('*')->from('customers_users')->where('project', $params)->get()->result_array();
    }

    public function get_agent_users($params)
    {
        return $this->db->select('agents_users.*')
        ->from('agents_users')
        ->join('customers_users', 'customers_users.id = agents_users.created_by', 'left')
        ->where('customers_users.project', $params)
        ->get()->result_array();
    }


    public function get_projects($params)
    {
        return $this->db
            ->select('*')
            ->from('lead_project')
            ->join('customers_users', 'customers_users.id = lead_project.created_by', 'left')
            ->where('customers_users.project', $params)
            ->get();
    }

    public function insert_sms_log($params)
    {
        return $this->db->insert('sms_log', $params);
    }

    public function add_project_submit($params)
    {
        return $this->db->insert('lead_project', $params);
    }

    public function add_email_template_submit($params)
    {
        return $this->db->insert('email_template', $params);
    }

    public function add_task_submit($params)
    {
        return $this->db->insert_batch('task_management', $params);
    }

    public function add_lead_task_submit($params)
    {
        return $this->db->insert_batch('lead_task_management', $params);
    }

    public function add_admin_task_submit($params)
    {
        return $this->db->insert_batch('task_management_admins', $params);
    }

    public function get_task_by_id($params)
    {
        return $this->db->select('*')->from('task_management')->where('id', $params)->get()->row_array();
    }

    public function get_lead_tasks($params)
    {
        return $this->db->select('*')->from('lead_task_management')->where('lead_id', $params)->get()->result_array();
    }

    public function get_admin_task_by_id($params)
    {
        return $this->db->select('*')->from('task_management_admins')->where('id', $params)->get()->row_array();
    }

    public function get_agent_task_by_id($params)
    {
        return $this->db->select('*')->from('task_management')->where('id', $params)->get()->row_array();
    }

    public function edit_task_submit($params)
    {
        $sql = "UPDATE `task_management` le
        LEFT JOIN customers_users cu ON cu.`id` = le.`created_by`
        SET le.`task_heading` = '" . $params['task_heading'] . "', 
            le.`task_description` = '" . $params['task_description'] . "', 
            le.`color` = '" . $params['color'] . "', 
            le.`from_date` = '" . $params['from_date'] . "', 
            le.`to_date` = '" . $params['to_date'] . "', 
            le.`updated_by` = '" . $params['updated_by'] . "', 
            le.`updated_at` = '" . $params['updated_at'] . "',
            le.`status` = '" . $params['status'] . "'
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['customer_project'] . "';
        ";
        return $this->db->query($sql);
    }

    public function edit_admin_task_submit($params)
    {
        $sql = "UPDATE `task_management_admins` le
        LEFT JOIN customers_users cu ON cu.`id` = le.`created_by`
        SET le.`task_heading` = '" . $params['task_heading'] . "', 
            le.`task_description` = '" . $params['task_description'] . "', 
            le.`color` = '" . $params['color'] . "', 
            le.`from_date` = '" . $params['from_date'] . "', 
            le.`to_date` = '" . $params['to_date'] . "', 
            le.`updated_by` = '" . $params['updated_by'] . "', 
            le.`updated_at` = '" . $params['updated_at'] . "',
            le.`status` = '" . $params['status'] . "'
        WHERE le.`id` = '" . $params['id'] . "' AND cu.`project` = '" . $_SESSION['customer_project'] . "';
        ";
        return $this->db->query($sql);
    }

    public function get_property_types()
    {
        return $this->db->select('*')->from('property_types')->get()->result_array();
    }

    public function add_property_submit($params)
    {
        return $this->db->insert('property_listing', $params);
    }

    public function get_customer_properties_by_project($params)
    {
        return $this->db->select('property_listing.*, property_types.name as type_name')->from('property_listing')
            ->join('property_types', 'property_types.id = property_listing.type', 'left')
            ->where('property_listing.project_id', $params)
            ->get()
            ->result_array();
    }

    public function update_project($params){
        return $this->db->where('id', $_SESSION['customer_project'])->update('projects', $params);
    }

    public function get_property_by_id($params)
    {
        return $this->db->select('*')->from('property_listing')->where('id', $params)->get()->row_array();
    }

    public function edit_property_submit($params)
    {
        return $this->db->where('id', $params['id'])->where('project_id', $_SESSION['customer_project'])->update('property_listing', $params);
    }

    public function connect_email($params)
    {
        return $this->db->where('id', $_SESSION['customer_project'])->update('projects', $params);
    }

    public function get_mail_connector()
    {
        return $this->db->select('*')->from('projects')->where('id', $_SESSION['customer_project'])->get()->row_array();
    }

    public function get_project_form_ids()
    {
        return $this->db->select('*')->from('facebook_form_ids')->where('project_id', $_SESSION['customer_project'])->where('status =', 1)->get()->result_array();
    }

    public function add_form_id($params)
    {
        return $this->db->insert('facebook_form_ids', $params);
    }

    public function delete_form_id($params)
    {
        return $this->db->where('id', $params['id'])->update('facebook_form_ids', $params);
    }

    public function add_comments($params)
    {
        return $this->db->where('id', $params['id'])->update('task_management_admins', $params);
    }

    public function add_agent_comments($params)
    {
        return $this->db->where('id', $params['id'])->update('task_management', $params);
    }
}
