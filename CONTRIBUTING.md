# Contributing

Contributions are welcome. Please keep them focused and well-tested.

## Workflow

1. Fork the repo and create a feature branch from `main`.
2. Install dependencies:
   ```bash
   composer install
   ```
3. Make your change. Add or update Pest tests.
4. Run the suite locally:
   ```bash
   composer test
   composer test:types
   composer lint:test
   ```
5. Open a pull request with:
   - A one-line summary in the title.
   - A `## Summary` section: 1–3 bullets describing the change and the motivation.
   - A `## Test plan` section: the commands you ran and what they verified.

## Style

- PHP 8.4+ syntax, `declare(strict_types=1)`, typed signatures.
- Run `composer lint` (Pint) before pushing.
- Tests use `Http::fake()` — do not call live Payflo endpoints from the suite.

## Reporting issues

For functional bugs, open a GitHub issue with a reproduction. For security
issues, see [SECURITY.md](SECURITY.md) — do not file public issues.
