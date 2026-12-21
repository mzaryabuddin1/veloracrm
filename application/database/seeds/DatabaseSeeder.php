<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Local development seed data. Safe to re-run: every table it touches is emptied first.
 *
 * Test logins (all passwords are "L0cat3me"; the app stores md5 hashes):
 *   Admin    /admin-login     admin@velora.test
 *   Customer /customer-login  customer@velora.test   paid (Standard), everything unlocked
 *   Customer /customer-login  trial@velora.test      free trial, calls/SMS locked
 *   Customer /customer-login  expired@velora.test    trial ended, CRM locked
 *   Agent    /agent-login     agent@velora.test      works under customer@velora.test
 */
class DatabaseSeeder
{
    /** @var CI_DB_query_builder */
    private $db;
    private $now;

    public function __construct($db)
    {
        $this->db = $db;
        $this->now = date('Y-m-d H:i:s');
    }

    public function run()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach (array(
            'admin_users', 'packages', 'projects', 'customers_users', 'agents_users', 'lead_status',
            'country', 'cities', 'lead_project', 'leads', 'email_template', 'property_types',
            'property_listing', 'task_management', 'task_management_admins', 'lead_task_management',
            'packages_sell_logs', 'sms_log', 'call_log', 'email_log', 'facebook_form_ids',
        ) as $table) {
            $this->db->truncate($table);
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        $password = md5('L0cat3me');

        $this->db->insert('admin_users', array(
            'username' => 'admin', 'fullname' => 'Super Admin', 'email' => 'admin@velora.test',
            'password' => $password, 'status' => 1, 'created_at' => $this->now,
        ));

        // Packages are assigned by an admin after an offline payment (Admin > Clients > Plan).
        $this->db->insert_batch('packages', array(
            array('id' => 1, 'package_name' => 'Basic', 'package_price' => 49, 'no_of_sms' => 500, 'no_of_calls' => 200, 'no_of_email' => 1000, 'no_of_agents' => 3, 'short_desc' => 'For small teams', 'status' => 1, 'created_at' => $this->now),
            array('id' => 2, 'package_name' => 'Standard', 'package_price' => 99, 'no_of_sms' => 1500, 'no_of_calls' => 600, 'no_of_email' => 5000, 'no_of_agents' => 10, 'short_desc' => 'For growing brokerages', 'status' => 1, 'created_at' => $this->now),
            array('id' => 3, 'package_name' => 'Premium', 'package_price' => 199, 'no_of_sms' => 5000, 'no_of_calls' => 2000, 'no_of_email' => 20000, 'no_of_agents' => 30, 'short_desc' => 'For large agencies', 'status' => 1, 'created_at' => $this->now),
        ));

        $this->db->insert('projects', array(
            'id' => 1, 'email' => 'customer@velora.test',
            'email_balance' => 5000, 'sms_balance' => 1500, 'call_balance' => 600, 'no_of_agents' => 9,
            'is_demo' => 0, 'plan_expires_at' => date('Y-m-d H:i:s', strtotime('+1 month')), 'created_at' => $this->now,
        ));
        // A client on an active free trial, and one whose trial has ended.
        $this->db->insert_batch('projects', array(
            array('id' => 2, 'email' => 'trial@velora.test', 'email_balance' => TRIAL_EMAIL_BALANCE, 'sms_balance' => 0, 'call_balance' => 0,
                  'no_of_agents' => TRIAL_AGENTS, 'is_demo' => 1, 'demo_end_date' => date('Y-m-d H:i:s', strtotime('+' . TRIAL_DAYS . ' days')), 'created_at' => $this->now),
            array('id' => 3, 'email' => 'expired@velora.test', 'email_balance' => TRIAL_EMAIL_BALANCE, 'sms_balance' => 0, 'call_balance' => 0,
                  'no_of_agents' => TRIAL_AGENTS, 'is_demo' => 1, 'demo_end_date' => date('Y-m-d H:i:s', strtotime('-2 days')), 'created_at' => date('Y-m-d H:i:s', strtotime('-17 days'))),
        ));

        $this->db->insert('customers_users', array(
            'id' => 1, 'project' => 1, 'pkg' => 2, 'fullname' => 'Demo Customer', 'email' => 'customer@velora.test',
            'password' => $password, 'phone_number' => '+15550000001', 'brokerage_name' => 'Demo Realty',
            'brokerage_website' => 'https://demo-realty.test', 'status' => 1, 'created_at' => $this->now,
        ));
        $this->db->insert_batch('customers_users', array(
            array('id' => 2, 'project' => 2, 'pkg' => null, 'fullname' => 'Trial Client', 'email' => 'trial@velora.test',
                  'password' => $password, 'phone_number' => '+15550000003', 'brokerage_name' => 'Trial Homes', 'status' => 1, 'created_at' => $this->now),
            array('id' => 3, 'project' => 3, 'pkg' => null, 'fullname' => 'Expired Client', 'email' => 'expired@velora.test',
                  'password' => $password, 'phone_number' => '+15550000004', 'brokerage_name' => 'Past Trial Realty', 'status' => 1, 'created_at' => $this->now),
        ));

        $this->db->insert('agents_users', array(
            'id' => 1, 'created_by' => 1, 'fullname' => 'Demo Agent', 'email' => 'agent@velora.test',
            'password' => $password, 'phone_number' => '+15550000002', 'status' => 1, 'created_at' => $this->now,
        ));

        $this->db->insert('packages_sell_logs', array(
            'package_id' => 2, 'customer_id' => 1, 'project_id' => 1, 'amount' => 99,
            'no_of_calls' => 600, 'no_of_sms' => 1500, 'no_of_email' => 5000, 'no_of_agents' => 10,
            'valid_until' => date('Y-m-d H:i:s', strtotime('+1 month')), 'note' => 'Bank transfer (seed data)', 'assigned_by' => 1, 'created_at' => $this->now,
        ));

        $statuses = array('New', 'Contacted', 'Interested', 'Follow Up', 'Site Visit', 'Negotiation', 'Closed Won', 'Closed Lost');
        $this->db->insert_batch('lead_status', array_map(function ($n) { return array('name' => $n); }, $statuses));

        $this->db->insert_batch('country', array(
            array('id' => 1, 'iso' => 'PK', 'name' => 'PAKISTAN', 'nicename' => 'Pakistan', 'iso3' => 'PAK', 'numcode' => 586, 'phonecode' => 92),
            array('id' => 2, 'iso' => 'US', 'name' => 'UNITED STATES', 'nicename' => 'United States', 'iso3' => 'USA', 'numcode' => 840, 'phonecode' => 1),
            array('id' => 3, 'iso' => 'GB', 'name' => 'UNITED KINGDOM', 'nicename' => 'United Kingdom', 'iso3' => 'GBR', 'numcode' => 826, 'phonecode' => 44),
            array('id' => 4, 'iso' => 'AE', 'name' => 'UNITED ARAB EMIRATES', 'nicename' => 'United Arab Emirates', 'iso3' => 'ARE', 'numcode' => 784, 'phonecode' => 971),
            array('id' => 5, 'iso' => 'CA', 'name' => 'CANADA', 'nicename' => 'Canada', 'iso3' => 'CAN', 'numcode' => 124, 'phonecode' => 1),
        ));
        $cities = array(
            'PK' => array('Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad'),
            'US' => array('New York', 'Los Angeles', 'Chicago', 'Houston', 'Miami'),
            'GB' => array('London', 'Manchester', 'Birmingham'),
            'AE' => array('Dubai', 'Abu Dhabi', 'Sharjah'),
            'CA' => array('Toronto', 'Vancouver', 'Montreal'),
        );
        $rows = array();
        foreach ($cities as $code => $names) {
            foreach ($names as $n) {
                $rows[] = array('name' => $n, 'country_code' => $code);
            }
        }
        $this->db->insert_batch('cities', $rows);

        $this->db->insert_batch('lead_project', array(
            array('id' => 1, 'project_id' => 1, 'name' => 'Palm Residency', 'unique_no' => 'PRJ-001', 'type' => 'Residential', 'status_prop' => 'For Sale', 'price' => '250000', 'city' => 'Karachi', 'status' => 1, 'created_by' => 1, 'created_at' => $this->now),
            array('id' => 2, 'project_id' => 1, 'name' => 'Skyline Towers', 'unique_no' => 'PRJ-002', 'type' => 'Commercial', 'status_prop' => 'For Rent', 'price' => '4000', 'city' => 'Lahore', 'status' => 1, 'created_by' => 1, 'created_at' => $this->now),
        ));

        $sources = array('Website', 'Facebook', 'Referral', 'Walk-in', 'Import');
        $first = array('Ali', 'Sara', 'John', 'Ayesha', 'Omar', 'Emily', 'Hassan', 'Fatima', 'David', 'Zainab');
        $last = array('Khan', 'Ahmed', 'Smith', 'Malik', 'Raza', 'Brown', 'Iqbal', 'Shah', 'Lee', 'Hussain');
        $leads = array();
        for ($i = 0; $i < 10; $i++) {
            $leads[] = array(
                'first_name' => $first[$i], 'last_name' => $last[$i],
                'email' => strtolower($first[$i] . '.' . $last[$i]) . '@example.test',
                'phone_number' => '+1555010' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'lead_project_id' => ($i % 2) + 1, 'lead_status_id' => ($i % 4) + 1,
                'lead_source' => $sources[$i % count($sources)],
                'assign_to' => $i < 5 ? 1 : null,
                'country' => 1, 'city' => 1,
                'created_by' => 1, 'created_at' => date('Y-m-d H:i:s', strtotime("-{$i} days")),
            );
        }
        $this->db->insert_batch('leads', $leads);

        $this->db->insert('email_template', array(
            'template_name' => 'Welcome', 'subject' => 'Thanks for your interest',
            'template_html' => '<p>Hi {first_name},</p><p>Thanks for reaching out. An agent will contact you shortly.</p>',
            'status' => 1, 'created_by' => 1, 'created_at' => $this->now,
        ));

        $this->db->insert_batch('property_types', array_map(function ($n) { return array('name' => $n); },
            array('House', 'Apartment', 'Villa', 'Plot', 'Office', 'Shop')));

        $this->db->insert('property_listing', array(
            'project_id' => 1, 'title' => '3 Bed Apartment, Palm Residency', 'unique_no' => 'PROP-001', 'type' => 2,
            'status_prop' => 'For Sale', 'price' => '180000', 'area' => '1500', 'rooms' => '5', 'bedrooms' => '3',
            'bathrooms' => '2', 'garages' => '1', 'address' => 'Block 5, Clifton', 'city' => 'Karachi', 'state' => 'Sindh',
            'zip' => '75600', 'desc' => 'Sea-facing apartment.', 'images' => '[]',
            'created_by' => 1, 'created_at' => $this->now,
        ));

        $this->db->insert('task_management', array(
            'task_heading' => 'Call new leads', 'task_description' => 'Follow up on this week\'s website leads.',
            'color' => '#3788d8', 'from_date' => $this->now, 'to_date' => date('Y-m-d H:i:s', strtotime('+2 days')),
            'assign_to' => 1, 'assign_by' => 1, 'status' => 1, 'created_by' => 1, 'created_at' => $this->now,
        ));
    }
}
