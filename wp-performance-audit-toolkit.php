<?php
/**
 * Plugin Name: WP Performance Audit Toolkit
 * Description: Runs repeatable WordPress performance and maintenance checks from the admin or REST API.
 * Plugin URI: https://www.yellowstardesign.com/
 * Version: 1.0.0
 * Author: Emre Sariyildiz
 * Author URI: https://www.yellowstardesign.com/
 * License: MIT
 * Text Domain: wp-performance-audit-toolkit
 */

if (! defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/includes/Plugin.php';
require_once __DIR__ . '/includes/AuditRunner.php';
require_once __DIR__ . '/includes/AdminPage.php';
require_once __DIR__ . '/includes/RestController.php';

add_action('plugins_loaded', static function (): void {
    $plugin = new Emre\WPAudit\Plugin(__FILE__);
    $plugin->boot();
});
