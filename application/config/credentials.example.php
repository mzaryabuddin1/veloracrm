<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Template for credentials.php: copy it to credentials.php and fill in real values. Not for sharing: keep this file out of version control and backups you hand out.
 * Template: credentials.example.php
 */
define('API_KEY_SENDGRID', 'SG.xxxxx');
define('EMAIL_SENDGRID', 'notification@veloracrm.com');

define('TWILIO_ACCOUNT_SID', 'ACxxxxxxxx');
define('TWILIO_AUTH_TOKEN', 'your-auth-token');
define('TWILIO_APP_SID', 'APxxxxxxxx');

// Set to false on development machines to stop the app sending real email.
define('MAIL_ENABLED', true);

// Database
define('DB_HOST', 'localhost');
define('DB_USER', 'velora');
define('DB_PASS', 'change-me');
define('DB_NAME', 'veloracrm');

// Session/cookie encryption key: a long random string, different on every server, never shared.
define('ENCRYPTION_KEY', 'generate-a-long-random-string');

// Facebook lead ads (Customer > External Leads). The redirect URI must be listed in the Facebook app settings.
define('FB_APP_ID', 'your-facebook-app-id');
define('FB_APP_SECRET', 'your-facebook-app-secret');
define('FB_REDIRECT_URI', 'https://crm.360applications.com/customer-connect-facebook');

// Keep false on the live server: seed / fresh / rollback can delete data.
define('ALLOW_DESTRUCTIVE_DB_COMMANDS', false);

// OpenAI key for the AI email writer
define('OPENAI_API_KEY', 'sk-...');
