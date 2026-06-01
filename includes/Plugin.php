<?php

namespace Emre\WPAudit;

final class Plugin
{
    private string $pluginFile;

    public function __construct(string $pluginFile)
    {
        $this->pluginFile = $pluginFile;
    }

    public function boot(): void
    {
        add_action('admin_menu', [$this, 'registerAdminPage']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        add_action('rest_api_init', [$this, 'registerRestRoutes']);
    }

    public function registerAdminPage(): void
    {
        (new AdminPage(new AuditRunner()))->register();
    }

    public function enqueueAssets(string $hook): void
    {
        if ($hook !== 'tools_page_wp-performance-audit-toolkit') {
            return;
        }

        $baseUrl = plugin_dir_url($this->pluginFile);
        wp_enqueue_style('wpat-admin', $baseUrl . 'assets/admin.css', [], '1.0.0');
        wp_enqueue_script('wpat-admin', $baseUrl . 'assets/admin.js', ['wp-api-fetch'], '1.0.0', true);
    }

    public function registerRestRoutes(): void
    {
        (new RestController(new AuditRunner()))->register();
    }
}
