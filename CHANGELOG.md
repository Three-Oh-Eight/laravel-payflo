# Changelog

All notable changes to this project are documented here. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and this project adheres
to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 0.1.0 — 2026-05-15

### Added
- Initial public release.
- `Payflo` facade and `PayfloManager` over Laravel's HTTP client (15s timeout, 2× retry @ 500ms).
- Resources: `customers`, `invoices` (fluent API + bulk import), `creditNotes`, `tax`, `vat`.
- VAT validation results cached for 24 hours.
- Pest smoke test suite using `Http::fake`.
- GitHub Actions workflows for tests (PHP 8.4/8.5 × Laravel 12/13) and lint.
