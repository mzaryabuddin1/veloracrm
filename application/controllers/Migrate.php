<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Command-line database tasks (refuses to run over HTTP).
 *
 *   php index.php migrate            run all pending migrations
 *   php index.php migrate seed       insert demo/seed data
 *   php index.php migrate fresh      drop everything, migrate, seed
 *   php index.php migrate rollback   roll back to version 0 (drops all tables)
 *   php index.php migrate to 20261209000001   move to a specific version (up or down)
 *   php index.php migrate status     show the current and latest versions
 */
class Migrate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!is_cli()) {
            show_404();
        }
        $this->load->library('migration');
    }

    public function index()
    {
        if ($this->migration->latest() === false) {
            $this->fail($this->migration->error_string());
        }
        echo "Migrated to latest version.\n";
    }

    public function seed()
    {
        $this->require_destructive_allowed('seed');
        require_once APPPATH . 'database/seeds/DatabaseSeeder.php';
        $seeder = new DatabaseSeeder($this->db);
        $seeder->run();
        echo "Seeding complete.\n";
    }

    public function to($version = null)
    {
        if (!ctype_digit((string) $version)) {
            $this->fail('give a version number, e.g. php index.php migrate to 20261221000001');
        }
        $current = $this->db->table_exists('migrations') ? (string) $this->db->get('migrations')->row('version') : '0';
        if ((float) $version < (float) $current) {
            $this->require_destructive_allowed('migrate to an older version');
        }
        if ($this->migration->version($version) === false) {
            $this->fail($this->migration->error_string());
        }
        echo "Now at version {$version}.\n";
    }

    public function status()
    {
        $current = $this->db->table_exists('migrations') ? $this->db->get('migrations')->row('version') : 'none';
        $files = array_keys($this->migration->find_migrations());
        echo "Database: " . $this->db->database . "\nCurrent version: {$current}\nLatest available: " . end($files) . "\n";
    }

    public function rollback()
    {
        $this->require_destructive_allowed('rollback');
        if ($this->migration->version(0) === false) {
            $this->fail($this->migration->error_string());
        }
        echo "Rolled back all migrations.\n";
    }

    public function fresh()
    {
        $this->require_destructive_allowed('fresh');
        $this->rollback();
        $this->index();
        $this->seed();
    }

    /** seed / fresh / rollback / migrating down can destroy data: only where credentials.php allows it. */
    private function require_destructive_allowed($what)
    {
        if (!defined('ALLOW_DESTRUCTIVE_DB_COMMANDS') || ALLOW_DESTRUCTIVE_DB_COMMANDS !== true) {
            $this->fail("'{$what}' can delete data, so it is disabled here. To allow it (local machines only), add "
                . "define('ALLOW_DESTRUCTIVE_DB_COMMANDS', true); to application/config/credentials.php.");
        }
    }

    private function fail($message)
    {
        fwrite(STDERR, "Migration failed: {$message}\n");
        exit(1);
    }
}
