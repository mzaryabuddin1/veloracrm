<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Manual plans instead of Stripe, and no public website.
 *
 * - projects: + plan_expires_at; - Stripe ids, website slug/template
 * - packages: - Stripe ids, recurring; the old "Demo" package (id 4) is switched off: trials are no longer a package
 * - packages_sell_logs: + valid_until, note, assigned_by (offline payments recorded by an admin)
 * - property_listing: - published (it only fed the removed website)
 *
 * Every step checks first, so this is safe on the live database (whose exact columns and index names
 * may differ from a fresh install) and safe to run twice.
 */
class Migration_Manual_plans extends CI_Migration
{
	public function up()
	{
		$this->add_column('projects', 'plan_expires_at', "DATETIME NULL COMMENT 'paid plan end; NULL = no end date'");
		foreach (array('stripe_customer_id', 'stripe_subscription', 'website_template') as $c) {
			$this->drop_column('projects', $c);
		}
		$this->drop_indexes_on('projects', 'slug');
		$this->drop_column('projects', 'slug');

		foreach (array('stripe_product_id', 'stripe_price_id', 'recurring') as $c) {
			$this->drop_column('packages', $c);
		}
		// Trials are a state of the account now, not a package.
		$this->db->query("UPDATE `packages` SET `status` = 0 WHERE `id` = 4 AND LOWER(`package_name`) LIKE '%demo%'");

		$this->add_column('packages_sell_logs', 'valid_until', 'DATETIME NULL');
		$this->add_column('packages_sell_logs', 'note', "VARCHAR(255) NULL COMMENT 'offline payment reference'");
		$this->add_column('packages_sell_logs', 'assigned_by', "INT UNSIGNED NULL COMMENT 'admin_users.id'");

		$this->drop_column('property_listing', 'published');
	}

	public function down()
	{
		$this->add_column('property_listing', 'published', 'TINYINT(1) NOT NULL DEFAULT 0');
		foreach (array('assigned_by', 'note', 'valid_until') as $c) {
			$this->drop_column('packages_sell_logs', $c);
		}
		$this->add_column('packages', 'recurring', 'VARCHAR(20) NULL');
		$this->add_column('packages', 'stripe_product_id', 'VARCHAR(191) NULL');
		$this->add_column('packages', 'stripe_price_id', 'VARCHAR(191) NULL');
		$this->db->query("UPDATE `packages` SET `status` = 1 WHERE `id` = 4 AND LOWER(`package_name`) LIKE '%demo%'");

		$this->drop_column('projects', 'plan_expires_at');
		$this->add_column('projects', 'slug', 'VARCHAR(191) NULL');
		$this->add_column('projects', 'website_template', 'INT NOT NULL DEFAULT 1');
		$this->add_column('projects', 'stripe_customer_id', 'VARCHAR(191) NULL');
		$this->add_column('projects', 'stripe_subscription', 'VARCHAR(191) NULL');
	}

	// ---- guarded schema helpers ---------------------------------------------------------------

	private function has_column($table, $column)
	{
		return $this->db->table_exists($table) && $this->db->field_exists($column, $table);
	}

	private function add_column($table, $column, $definition)
	{
		if ($this->db->table_exists($table) && !$this->has_column($table, $column)) {
			$this->db->query("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
		}
	}

	private function drop_column($table, $column)
	{
		if ($this->has_column($table, $column)) {
			$this->db->query("ALTER TABLE `{$table}` DROP COLUMN `{$column}`");
		}
	}

	/** Drop every index that covers $column (MySQL refuses to drop a column a unique key still uses in some cases). */
	private function drop_indexes_on($table, $column)
	{
		if (!$this->has_column($table, $column)) {
			return;
		}
		$rows = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Column_name = " . $this->db->escape($column))->result_array();
		foreach (array_unique(array_column($rows, 'Key_name')) as $key) {
			if ($key !== 'PRIMARY') {
				$this->db->query("ALTER TABLE `{$table}` DROP INDEX `{$key}`");
			}
		}
	}
}
