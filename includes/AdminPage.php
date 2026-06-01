<?php

namespace Emre\WPAudit;

final class AdminPage
{
    private AuditRunner $runner;

    public function __construct(AuditRunner $runner)
    {
        $this->runner = $runner;
    }

    public function register(): void
    {
        add_management_page(
            __('Performance Audit', 'wp-performance-audit-toolkit'),
            __('Performance Audit', 'wp-performance-audit-toolkit'),
            'manage_options',
            'wp-performance-audit-toolkit',
            [$this, 'render']
        );
    }

    public function render(): void
    {
        if (isset($_POST['wpat_run_audit']) && check_admin_referer('wpat_run_audit')) {
            $this->runner->run();
        }

        $report = $this->runner->latest();
        ?>
        <div class="wrap wpat">
            <h1><?php esc_html_e('Performance Audit', 'wp-performance-audit-toolkit'); ?></h1>
            <form method="post">
                <?php wp_nonce_field('wpat_run_audit'); ?>
                <?php submit_button(__('Run audit', 'wp-performance-audit-toolkit'), 'primary', 'wpat_run_audit'); ?>
            </form>

            <?php if ($report) : ?>
                <section class="wpat-summary">
                    <strong><?php echo esc_html($report['score']); ?>%</strong>
                    <span><?php echo esc_html($report['generated_at']); ?></span>
                </section>
                <table class="widefat striped">
                    <thead>
                    <tr>
                        <th><?php esc_html_e('Check', 'wp-performance-audit-toolkit'); ?></th>
                        <th><?php esc_html_e('Status', 'wp-performance-audit-toolkit'); ?></th>
                        <th><?php esc_html_e('Detail', 'wp-performance-audit-toolkit'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($report['checks'] as $check) : ?>
                        <tr>
                            <td><?php echo esc_html($check['label']); ?></td>
                            <td><span class="wpat-badge"><?php echo esc_html($check['status']); ?></span></td>
                            <td><?php echo esc_html($check['detail']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php
    }
}
