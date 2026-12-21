<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once __DIR__.'/20261221000001_manual_plans.php';

// Older fresh installs could record the plans migration with a stale table list.
class Migration_Repair_manual_plans extends CI_Migration
{
    public function up()
    {
        unset($this->db->data_cache['table_names']);
        if (!$this->db->field_exists('plan_expires_at', 'projects')
            || !$this->db->field_exists('valid_until', 'packages_sell_logs')) {
            (new Migration_Manual_plans())->up();
        }
    }

    public function down()
    {
        // The previous version already expects the manual plans schema.
    }
}
