<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
 * Multi-client isolation: every client account is a "project". A record belongs to a project either
 * directly (project_id) or through the client user who created it (created_by -> customers_users.project).
 */

if (!function_exists('record_in_project')) {
	function record_in_project($table, $id, $project_id)
	{
		if (!ctype_digit((string) $id) || !$project_id) {
			return false;
		}
		$db = get_instance()->db;
		if ($table === 'property_listing') {
			return $db->where(array('id' => $id, 'project_id' => $project_id))->count_all_results('property_listing') > 0;
		}
		$allowed = array('leads', 'lead_project', 'task_management', 'task_management_admins', 'email_template');
		if (!in_array($table, $allowed, true)) {
			return false;
		}
		return $db->from($table)
			->join('customers_users', "customers_users.id = {$table}.created_by")
			->where("{$table}.id", $id)
			->where('customers_users.project', $project_id)
			->count_all_results() > 0;
	}
}

if (!function_exists('require_record_in_project')) {
	/** Redirect to $fallback unless record $id of $table belongs to $project_id. */
	function require_record_in_project($table, $id, $project_id, $fallback)
	{
		if (!record_in_project($table, $id, $project_id)) {
			header('Location: ' . base_url() . $fallback);
			exit;
		}
	}
}
