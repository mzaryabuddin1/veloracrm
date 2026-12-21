<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Agents' own email templates: Agent::add_email_template_submit() stores the author in agent_id.
 * The live database may already have this column, so it is only added when missing.
 */
class Migration_Email_template_agent extends CI_Migration
{
	public function up()
	{
		if (!$this->db->field_exists('agent_id', 'email_template')) {
			$this->db->query("ALTER TABLE `email_template` ADD COLUMN `agent_id` INT UNSIGNED NULL COMMENT 'agents_users.id when an agent wrote it' AFTER `created_by`");
		}
	}

	public function down()
	{
		if ($this->db->field_exists('agent_id', 'email_template')) {
			$this->db->query("ALTER TABLE `email_template` DROP COLUMN `agent_id`");
		}
	}
}
