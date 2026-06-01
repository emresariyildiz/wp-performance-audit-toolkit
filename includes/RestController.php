<?php

namespace Emre\WPAudit;

use WP_REST_Request;
use WP_REST_Response;

final class RestController
{
    private AuditRunner $runner;

    public function __construct(AuditRunner $runner)
    {
        $this->runner = $runner;
    }

    public function register(): void
    {
        register_rest_route('wpat/v1', '/audit', [
            'methods' => 'POST',
            'callback' => [$this, 'runAudit'],
            'permission_callback' => static fn () => current_user_can('manage_options'),
        ]);
    }

    public function runAudit(WP_REST_Request $request): WP_REST_Response
    {
        return new WP_REST_Response($this->runner->run(), 200);
    }
}
