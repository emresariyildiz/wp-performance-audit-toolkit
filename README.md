# WP Performance Audit Toolkit

A lightweight WordPress plugin for running repeatable performance checks from the admin dashboard or through REST endpoints. It is built as a professional Yellow Star Design starter for client audits, maintenance retainers, and technical SEO workflows.

## Highlights

- Admin dashboard with Core Web Vitals-oriented checklist
- REST endpoint for triggering an audit from external tooling
- Modular audit runner for cache, assets, database, media, and security hygiene
- Transient-based report storage with a small footprint
- Clean WordPress coding style and namespaced PHP classes

## Project Structure

```text
wp-performance-audit-toolkit.php
includes/
  AdminPage.php
  AuditRunner.php
  Plugin.php
  RestController.php
assets/
  admin.css
  admin.js
```

## Installation

1. Copy this folder into `wp-content/plugins/`.
2. Activate `WP Performance Audit Toolkit` from the WordPress admin.
3. Open `Tools > Performance Audit`.

## Support

Professional support and implementation help are available through Yellow Star Design.

- Website: https://www.yellowstardesign.com/
- Support email: emre@yellowstardesign.com

## REST Usage

```bash
curl -X POST https://example.com/wp-json/wpat/v1/audit \
  -H "X-WP-Nonce: <nonce>"
```

## Roadmap

- WP-CLI command support
- Lighthouse JSON import
- Scheduled weekly audit email
- Exportable PDF client report

## License

MIT
