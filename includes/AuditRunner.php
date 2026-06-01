<?php

namespace Emre\WPAudit;

final class AuditRunner
{
    public const TRANSIENT_KEY = 'wpat_latest_report';

    public function run(): array
    {
        $report = [
            'generated_at' => current_time('mysql'),
            'score' => 0,
            'checks' => [
                $this->checkObjectCache(),
                $this->checkDebugMode(),
                $this->checkImageSizes(),
                $this->checkAutoloadOptions(),
                $this->checkActivePlugins(),
            ],
        ];

        $passed = count(array_filter($report['checks'], static fn ($check) => $check['status'] === 'pass'));
        $report['score'] = (int) round(($passed / count($report['checks'])) * 100);

        set_transient(self::TRANSIENT_KEY, $report, HOUR_IN_SECONDS);

        return $report;
    }

    public function latest(): ?array
    {
        $report = get_transient(self::TRANSIENT_KEY);

        return is_array($report) ? $report : null;
    }

    private function checkObjectCache(): array
    {
        return [
            'label' => 'Persistent object cache',
            'status' => wp_using_ext_object_cache() ? 'pass' : 'warning',
            'detail' => wp_using_ext_object_cache()
                ? 'A persistent object cache is active.'
                : 'Consider Redis or Memcached for high-traffic sites.',
        ];
    }

    private function checkDebugMode(): array
    {
        return [
            'label' => 'Production debug settings',
            'status' => defined('WP_DEBUG') && WP_DEBUG ? 'warning' : 'pass',
            'detail' => defined('WP_DEBUG') && WP_DEBUG
                ? 'WP_DEBUG is enabled. Disable it on production.'
                : 'Debug mode is not exposed on production.',
        ];
    }

    private function checkImageSizes(): array
    {
        $uploads = wp_get_upload_dir();
        $hasUploads = ! empty($uploads['basedir']) && is_dir($uploads['basedir']);

        return [
            'label' => 'Media library availability',
            'status' => $hasUploads ? 'pass' : 'warning',
            'detail' => $hasUploads
                ? 'Upload directory is available for optimization checks.'
                : 'Upload directory could not be inspected.',
        ];
    }

    private function checkAutoloadOptions(): array
    {
        global $wpdb;

        $autoloaded = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->options} WHERE autoload = 'yes'");

        return [
            'label' => 'Autoloaded options',
            'status' => $autoloaded < 900 ? 'pass' : 'warning',
            'detail' => sprintf('%d autoloaded options detected.', $autoloaded),
        ];
    }

    private function checkActivePlugins(): array
    {
        $activePlugins = (array) get_option('active_plugins', []);

        return [
            'label' => 'Plugin load surface',
            'status' => count($activePlugins) <= 25 ? 'pass' : 'warning',
            'detail' => sprintf('%d active plugins detected.', count($activePlugins)),
        ];
    }
}
