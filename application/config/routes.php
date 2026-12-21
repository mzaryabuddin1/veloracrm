<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'landing'; // product landing page at /
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

//MAIN
$route['getting-started'] = 'customer/Customer/getting_started'; 

// ADMIN
$route['admin-login'] = 'admin/Admin';
$route['admin-login-submit'] = 'admin/Admin/login_submit';
$route['admin-logout'] = 'admin/Admin/logout';
$route['admin-welcome'] = 'admin/Admin/welcome';
$route['admin-users'] = 'admin/Admin/users';
$route['admin-customers'] = 'admin/Admin/customers';
$route['admin-agents'] = 'admin/Admin/agents';
$route['admin-sales'] = 'admin/Admin/sales';
$route['add-admin'] = 'admin/Admin/add_admin';
$route['add-admin-submit'] = 'admin/Admin/add_admin_submit';
$route['edit-admin/(:num)'] = 'admin/Admin/edit_admin';
$route['edit-admin-submit'] = 'admin/Admin/edit_admin_submit';
$route['add-customer'] = 'admin/Admin/add_customer';
$route['add-customer-submit'] = 'admin/Admin/add_customer_submit';
$route['edit-customer/(:num)'] = 'admin/Admin/edit_customer';
$route['edit-customer-submit'] = 'admin/Admin/edit_customer_submit';
$route['calender'] = 'admin/Admin/calender';
$route['admin-dashboard'] = 'admin/Admin/dashboard';
$route['admin-packages'] = 'admin/Admin/packages';
$route['add-package-submit'] = 'admin/Admin/add_package_submit';
$route['edit-package/(:num)'] = 'admin/Admin/edit_package';
$route['admin-settings'] = 'admin/Admin/admin_settings';
$route['admin-update-settings'] = 'admin/Admin/update_settings';
$route['assign-leads-to-customer/(:num)'] = 'admin/Admin/assign_leads_to_customer';
$route['admin-import-leads-submit'] = 'admin/Admin/import_leads_submit';

$route['edit-package-submit'] = 'admin/Admin/edit_package_submit';
$route['admin-customer-plan/(:num)'] = 'admin/Admin/customer_plan';
$route['admin-customer-plan-submit'] = 'admin/Admin/customer_plan_submit';

//CUSTOMER
$route['customer-login'] = 'customer/Customer';
$route['customer-login-submit'] = 'customer/Customer/login_submit';
$route['customer-logout'] = 'customer/Customer/logout';
$route['customer-welcome'] = 'customer/Customer/welcome';
$route['customer-register'] = 'customer/Customer/register';
$route['customer-register-submit'] = 'customer/Customer/register_submit';

$route['customer-dashboard'] = 'customer/Customer/dashboard';

$route['customer-admins'] = 'customer/Customer/admins';
$route['customer-add-admin'] = 'customer/Customer/add_admin';
$route['customer-add-admin-submit'] = 'customer/Customer/add_admin_submit';
$route['customer-edit-admin/(:num)'] = 'customer/Customer/edit_admin';
$route['customer-edit-admin-submit'] = 'customer/Customer/edit_admin_submit';

$route['customer-agents'] = 'customer/Customer/agents';
$route['customer-add-agents'] = 'customer/Customer/add_agents';
$route['customer-add-agent-submit'] = 'customer/Customer/add_agent_submit';
$route['customer-edit-agent/(:num)'] = 'customer/Customer/edit_agent';
$route['customer-edit-agent-submit'] = 'customer/Customer/edit_agent_submit';

$route['customer-project-manage'] = 'customer/Customer/projects';
$route['customer-add-project-view'] = 'customer/Customer/add_project_view';
$route['customer-add-project-submit'] = 'customer/Customer/add_project_submit';
$route['customer-edit-project-view/(:num)'] = 'customer/Customer/edit_project_view';
$route['customer-edit-project-submit'] = 'customer/Customer/edit_project_submit';

$route['customer-tasks-manage'] = 'customer/Customer/tasks';
$route['customer-add-task-view'] = 'customer/Customer/add_task_view';
$route['customer-add-task-submit'] = 'customer/Customer/add_task_submit';
$route['customer-edit-task-view/(:num)'] = 'customer/Customer/edit_task_view';
$route['customer-edit-admin-task-view/(:num)'] = 'customer/Customer/edit_admin_task_view';
$route['customer-edit-task-submit'] = 'customer/Customer/edit_task_submit';
$route['customer-edit-admin-task-submit'] = 'customer/Customer/edit_admin_task_submit';
$route['customer-add-lead-task-view/(:num)'] = 'customer/Customer/add_lead_task_view';
$route['customer-add-lead-task-submit'] = 'customer/Customer/add_lead_task_submit';
$route['customer-delete-lead-task'] = 'customer/Customer/delete_lead_task';

$route['customer-tasks-manage-admins'] = 'customer/Customer/tasks_admins';
$route['customer-admin-add-task-view'] = 'customer/Customer/add_admin_task_view';
$route['customer-admin-add-task-submit'] = 'customer/Customer/add_admin_task_submit';

$route['customer-property-manage'] = 'customer/Customer/properties';
$route['customer-add-property-view'] = 'customer/Customer/add_property_view';
$route['customer-add-property-submit'] = 'customer/Customer/add_property_submit';
$route['customer-edit-property-view/(:num)'] = 'customer/Customer/edit_property_view';
$route['customer-edit-property-submit'] = 'customer/Customer/edit_property_submit';


$route['customer-leads-manage'] = 'customer/Customer/leads';
$route['customer-import-leads'] = 'customer/Customer/import_leads';
$route['customer-import-leads-submit'] = 'customer/Customer/import_leads_submit';
$route['customer-add-leads-view'] = 'customer/Customer/add_leads_view';
$route['customer-add-leads-submit'] = 'customer/Customer/add_leads_submit';
$route['customer-edit-leads-view/(:num)'] = 'customer/Customer/edit_leads_view';
$route['customer-edit-leads-submit'] = 'customer/Customer/edit_leads_submit';
$route['customer-bulk-edit-leads'] = 'customer/Customer/bulk_edit_leads';
$route['customer-bulk-edit-leads-submit'] = 'customer/Customer/bulk_edit_leads_submit';
$route['customer-leads-filter-submit'] = 'customer/Customer/customer_leads_filter_submit';

$route['customer-leads-assign'] = 'customer/Customer/leads_assign';
$route['customer-leads-assign-submit'] = 'customer/Customer/leads_assign_submit';
$route['customer-leads-reassign'] = 'customer/Customer/leads_reassign';
$route['customer-leads-reassign-submit'] = 'customer/Customer/leads_reassign_submit';

$route['customer-leads-track/(:num)'] = 'customer/Customer/lead_track';
$route['customer-sms-log-view/(:num)'] = 'customer/Customer/lead_sms';

$route['customer-update-call-lead'] = 'customer/Customer/update_call_lead';
$route['customer-make-call-lead'] = 'customer/Customer/make_call_lead';
$route['customer-send-email-submit'] = 'customer/Customer/send_email_submit';
$route['customer-send-bulk-email-submit'] = 'customer/Customer/send_bulk_email_submit';
$route['customer-send-sms-submit'] = 'customer/Customer/send_sms_submit';
$route['customer-email-template-manage'] = 'customer/Customer/email_template_manage';
$route['customer-add-email-template-view'] = 'customer/Customer/add_email_template';
$route['customer-add-email-template-submit'] = 'customer/Customer/add_email_template_submit';
$route['customer-edit-email-template-view/(:num)'] = 'customer/Customer/edit_email_template_view';
$route['customer-edit-email-template-submit'] = 'customer/Customer/edit_email_template_submit';

$route['customer-emails'] = 'customer/Customer/emails';
$route['customer-connect-email'] = 'customer/Customer/connect_email';
$route['customer-connect-email-submit'] = 'customer/Customer/connect_email_submit';
$route['customer-get-email-template-by-id'] = 'customer/Customer/get_email_template_by_id';

$route['customer-leads-sms-log'] = 'customer/Customer/sms_logs';
$route['customer-leads-email-log'] = 'customer/Customer/email_logs';
$route['customer-leads-call-log'] = 'customer/Customer/call_logs';
$route['customer-settings'] = 'customer/Customer/customer_settings';
$route['customer-update-settings'] = 'customer/Customer/update_settings';
$route['customer-forgot'] = 'customer/Customer/forgot_password';

$route['customer-twilio-call-log'] = 'customer/Customer/twilo_call_logs';
$route['customer-capability-token'] = 'customer/Customer/capability_token';

$route['get-lead-via-id'] = 'customer/Customer/get_lead_via_id';


$route['customer-plan'] = 'customer/Customer/plan';
$route['customer-buy-premium'] = 'customer/Customer/plan'; // old link, kept so bookmarks still work
$route['customer-lead-detail/(:num)'] = 'customer/Customer/leaddetail';

$route['getemaillogbyid'] = 'customer/Customer/getemaillogbyid';
$route['get-cities-via-countryiso'] = 'customer/Customer/get_cities_via_countryiso';


$route['customer-forgot-password-submit'] = 'customer/Customer/forgot_password_submit';
$route['customer-reset-password'] = 'customer/Customer/reset_password';

$route['customer-authenticate-call'] = 'customer/Customer/authenticate_call';

$route['customer-reporting'] = 'customer/Customer/reporting';
$route['customer-faq'] = 'customer/Customer/faq';
$route['get-dashboard-data-via-daterange'] = 'customer/Customer/get_dashboard_data_via_daterange';

$route['customer-contact-number-manage'] = 'customer/Customer/buy_contact_number';
$route['customer-contact-number-suggest'] = 'customer/Customer/buy_contact_number_suggest';
$route['customer-contact-number-buy-submit'] = 'customer/Customer/buy_contact_number_submit';

$route['customer-twilio-message-log'] = 'customer/Customer/message_log';
$route['beta'] = 'customer/Customer/register'; // old demo-signup link

$route['customer-calander-manage'] = 'customer/Customer/calender';

$route['customer-task-mark-completed'] = 'customer/Customer/mark_completed';
$route['customer-task-admin-mark-completed'] = 'customer/Customer/mark_completed_admin';
$route['open-recording/(:any)/(:any)/(:any)'] = 'customer/Customer/open_recording/$1/$2/$3';



$route['customer-incoming-call'] = 'customer/Customer/incoming_call';


$route['customer-external-lead-setup'] = 'customer/Customer/external_lead_setup';
$route['customer-connect-facebook'] = 'customer/Customer/connect_facebook';
$route['customer-save-facebook-form'] = 'customer/Customer/save_facebook_form';
$route['customer-delete-facebook-form'] = 'customer/Customer/delete_facebook_form';

$route['customer-add-admin-task-comment'] = 'customer/Customer/add_admin_task_comment';
$route['customer-add-task-comment'] = 'customer/Customer/add_task_comment';




// AGENT
$route['agent-login'] = 'agent/Agent';
$route['agent-login-submit'] = 'agent/Agent/login_submit';
$route['agent-logout'] = 'agent/Agent/logout';
$route['agent-welcome'] = 'agent/Agent/welcome';
$route['agent-leads-view'] = 'agent/Agent/leads';

$route['agent-dashboard'] = 'agent/Agent/dashboard';

$route['agent-calender-view'] = 'agent/Agent/calender';
$route['agent-task-mark-completed'] = 'agent/Agent/mark_completed';
$route['agent-update-call-lead'] = 'agent/Agent/update_call_lead';
$route['agent-send-email-submit'] = 'agent/Agent/send_email_submit';
$route['agent-leads-track/(:num)'] = 'agent/Agent/lead_track';
$route['agent-make-call-lead'] = 'agent/Agent/make_call_lead';
$route['agent-sms-log-view/(:num)'] = 'agent/Agent/lead_sms';
$route['agent-send-sms-submit'] = 'agent/Agent/send_sms_submit';
$route['agent-get-email-template-by-id'] = 'agent/Agent/get_email_template_by_id';
$route['agent-forgot'] = 'agent/Agent/forgot_password';
$route['agent-forgot-password-submit'] = 'agent/Agent/forgot_password_submit';
$route['agent-reset-password'] = 'agent/Agent/reset_password';

$route['agent-settings'] = 'agent/Agent/agent_settings';
$route['agent-update-settings'] = 'agent/Agent/update_settings';
$route['agent-plan'] = 'agent/Agent/plan';
$route['agent-buy-premium'] = 'agent/Agent/plan'; // old link

$route['agent-add-leads-view'] = 'agent/Agent/add_leads_view';
$route['agent-add-leads-submit'] = 'agent/Agent/add_leads_submit';

$route['agent-capability-token'] = 'agent/Agent/capability_token';

$route['agent-import-leads'] = 'agent/Agent/import_leads';
$route['agent-import-leads-submit'] = 'agent/Agent/import_leads_submit';
$route['agent-edit-leads-view/(:num)'] = 'agent/Agent/edit_leads_view';
$route['agent-edit-leads-submit'] = 'agent/Agent/edit_leads_submit';

$route['agent-email-template-manage'] = 'agent/Agent/email_template_manage';
$route['agent-add-email-template-view'] = 'agent/Agent/add_email_template';
$route['agent-add-email-template-submit'] = 'agent/Agent/add_email_template_submit';
$route['agent-edit-email-template-view/(:num)'] = 'agent/Agent/edit_email_template_view';
$route['agent-edit-email-template-submit'] = 'agent/Agent/edit_email_template_submit';

$route['agent-connect-email'] = 'agent/Agent/connect_email';
$route['agent-connect-email-submit'] = 'agent/Agent/connect_email_submit';

$route['agent-add-task-view'] = 'agent/Agent/add_task_view';
$route['agent-add-task-submit'] = 'agent/Agent/add_task_submit';

$route['privacy-policy'] = 'FacebookController/privacy_policy';
$route['terms-and-conditions'] = 'FacebookController/terms_and_conditions';

$route['agent-add-task-comment'] = 'agent/Agent/add_task_comment';


// FACEBOOK
$route['facebook/webhook'] = 'FacebookController/handleWebhook';
$route['facebook/dump'] = 'FacebookController/dump_leads';
$route['facebook/auth'] = 'FacebookController/auth';