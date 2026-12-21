<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Bump when the icon changes: browsers cache favicons hard and only refetch for a new URL.
defined('FAVICON_VERSION') or define('FAVICON_VERSION', '3');
defined('MAKER_NAME') or define('MAKER_NAME', '360 applications');
defined('MAKER_URL') or define('MAKER_URL', 'https://360applications.com/');

if (!function_exists('favicon_tags')) {
	/** The one set of favicon tags every page uses. */
	function favicon_tags()
	{
		$v = '?v=' . FAVICON_VERSION;
		$b = base_url();
		return '<link rel="icon" href="' . $b . 'favicon.ico' . $v . '" sizes="any">' . "\n"
			. "\t" . '<link rel="icon" type="image/png" sizes="192x192" href="' . $b . 'assets/img/brand/mark-192.png' . $v . '">' . "\n"
			. "\t" . '<link rel="apple-touch-icon" href="' . $b . 'assets/img/brand/mark-192.png' . $v . '">' . "\n";
	}
}

if (!function_exists('maker_credit')) {
	/** "A product of 360 applications" with a link to the maker. */
	function maker_credit($class = '')
	{
		return '<span class="maker-credit ' . $class . '">A product of <a href="' . MAKER_URL . '" target="_blank" rel="noopener">'
			. MAKER_NAME . '</a></span>';
	}
}
