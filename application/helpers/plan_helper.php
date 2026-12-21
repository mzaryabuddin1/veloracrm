<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
 * Account plan rules.
 *
 *   trial         public signup, free for TRIAL_DAYS days (projects.is_demo = 1, demo_end_date)
 *   trial_expired trial date has passed: the CRM is locked until an admin assigns a package
 *   paid          an admin assigned a package after an offline payment (projects.is_demo = 0)
 *   paid_expired  the package had a "valid until" date (projects.plan_expires_at) that has passed
 *
 * Twilio features (calls, SMS, phone numbers, recordings) need an active paid plan.
 */

if (!function_exists('plan_project')) {
	/** Fresh projects row for a project id (never trust a value cached in the session). */
	function plan_project($project_id)
	{
		if (!$project_id) {
			return null;
		}
		return get_instance()->db->get_where('projects', array('id' => $project_id))->row_array();
	}
}

if (!function_exists('plan_state')) {
	function plan_state($project)
	{
		if (!$project) {
			return 'trial_expired';
		}
		$now = time();
		if ((int) $project['is_demo'] === 1) {
			return (!empty($project['demo_end_date']) && strtotime($project['demo_end_date']) < $now) ? 'trial_expired' : 'trial';
		}
		if (!empty($project['plan_expires_at']) && strtotime($project['plan_expires_at']) < $now) {
			return 'paid_expired';
		}
		return 'paid';
	}
}

if (!function_exists('plan_is_active')) {
	/** Can the account use the CRM at all? */
	function plan_is_active($state)
	{
		return $state === 'trial' || $state === 'paid';
	}
}

if (!function_exists('plan_days_left')) {
	/** Whole days until the trial ends or the paid plan expires; null when there is no end date. */
	function plan_days_left($project)
	{
		if (!$project) {
			return 0;
		}
		$end = ((int) $project['is_demo'] === 1) ? $project['demo_end_date'] : $project['plan_expires_at'];
		if (empty($end)) {
			return null;
		}
		return max(0, (int) ceil((strtotime($end) - time()) / 86400));
	}
}

if (!function_exists('plan_label')) {
	function plan_label($state)
	{
		$labels = array(
			'trial' => 'Free trial',
			'trial_expired' => 'Trial ended',
			'paid' => 'Active plan',
			'paid_expired' => 'Plan expired',
		);
		return isset($labels[$state]) ? $labels[$state] : $state;
	}
}
