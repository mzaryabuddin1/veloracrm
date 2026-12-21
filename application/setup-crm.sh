#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
export CI_ENV=production
php -r '
if (PHP_VERSION_ID < 80100) { fwrite(STDERR, "Use PHP 8.1 or later.\n"); exit(1); }
foreach (["mysqli","openssl","mbstring","curl"] as $ext) {
    if (!extension_loaded($ext)) { fwrite(STDERR, "Missing PHP extension: $ext\n"); exit(1); }
}'
for dir in application/cache application/logs uploads uploads/{profile_picture,project,property}; do
    [[ -w "$dir" ]] || { echo "Check write permissions on $dir" >&2; exit 1; }
done

if [[ ! -e application/config/credentials.php ]]; then
    IFS= read -rs -p 'MySQL password for vvehirec_veloracrm: ' password
    echo
    printf '%s' "$password" | php -r '
    $password = stream_get_contents(STDIN);
    if ($password === "") exit(1);
    $values = [
        "DB_HOST" => "65.21.214.225",
        "DB_USER" => "vvehirec_veloracrm",
        "DB_NAME" => "vvehirec_veloracrm",
        "DB_PASS" => $password,
        "ENCRYPTION_KEY" => bin2hex(random_bytes(32)),
        "ALLOW_DESTRUCTIVE_DB_COMMANDS" => false,
        "MAIL_ENABLED" => false,
        "FB_REDIRECT_URI" => "https://crm.360applications.com/customer-connect-facebook",
    ];
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $db = new mysqli($values["DB_HOST"], $values["DB_USER"], $password, $values["DB_NAME"]);
        $db->query("SELECT 1");
    } catch (mysqli_sql_exception $e) {
        fwrite(STDERR, "Database connection failed (".$e->getCode()."). Check the password and host access.\n");
        exit(1);
    }
    $config = "<?php\ndefined(\"BASEPATH\") OR exit;\n";
    foreach ($values as $key => $value) {
        $config .= "define(\"$key\", ".var_export($value, true).");\n";
    }
    umask(0077);
    $file = fopen("application/config/credentials.php", "x");
    if (!$file || fwrite($file, $config) !== strlen($config)) exit(1);
    fclose($file);'
    unset password
else
    echo "Keeping existing application/config/credentials.php"
fi
php -l application/config/credentials.php
php -r '
define("BASEPATH", getcwd()."/system/");
require "application/config/credentials.php";
if (DB_NAME !== "vvehirec_veloracrm" || empty(ENCRYPTION_KEY) || (defined("ALLOW_DESTRUCTIVE_DB_COMMANDS") && ALLOW_DESTRUCTIVE_DB_COMMANDS)) {
    fwrite(STDERR, "Check DB_NAME, ENCRYPTION_KEY and ALLOW_DESTRUCTIVE_DB_COMMANDS in credentials.php.\n");
    exit(1);
}'
php index.php migrate status
php index.php landing | grep -F '<title>'
