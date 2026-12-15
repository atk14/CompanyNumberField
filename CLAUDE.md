# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

CompanyNumberField is a single-class PHP form field (`CompanyNumberField`) for the ATK14 framework. It validates company registration numbers ("IČ"/"IČO") across multiple countries. The entire implementation lives in one file: `src/app/fields/company_number_field.php`.

## Commands

Install dependencies (including dev dependencies needed for tests):

    composer update --dev

Run the test suite:

    cd test
    ../vendor/bin/run_unit_tests

There is only one test case file (`test/tc_company_number_field.php`), so there's no need for a "run a single test" variant — the whole suite is one short test method.

## Architecture

- **`CompanyNumberField`** extends `RegexField` (from `atk14/forms`, loaded via Composer into `vendor/`), which itself extends `CharField`. `RegexField::clean()` validates the raw input against a single compiled regex.
- The class builds that regex by combining **all** per-country patterns from the static `CompanyNumberField::$Patterns` array into one alternation with named capture groups (`(?<CZ>...)|(?<SK>...)|...`), so by default a field with no `country` option accepts a company number valid in *any* known country.
- `$Patterns` and `$OutputFilters` are static properties set once at the bottom of the file (outside the class body), keyed by ISO country code (e.g. `CZ`, `SK`, `SI`, `PL`, `LT`, `LV`, `IT`, `HU`). To add a new country: add its regex to `$Patterns` and, if the stored value needs normalizing (e.g. zero-padding), add a callable or replacement string to `$OutputFilters`.
- **`clean($value)`**: uppercases/trims/collapses whitespace in the input, delegates to the parent `RegexField::clean()` for the combined-pattern check, then — if the field was constructed with a specific `"country"` option — re-validates against that single country via `is_valid_for()`.
- **`is_valid_for($country, &$company_number, &$err_message)`**: the main re-validation entry point used by controllers after form submission (see README for the full controller pattern). It takes the company number **by reference** and normalizes it in place via `$OutputFilters` (e.g. `"123456"` → `"00123456"` for CZ, `"LV 123..."` → `"LV123..."`). It also retries the match with whitespace stripped if the first match fails, so inputs like `"LV 12345678901"` still validate. `$err_message` is also set by reference, picked from `format_hints` for that country or falling back to the generic `"invalid"` error message.
- Error messages (`error_messages.invalid`) and per-country format hints (`format_hints`) are both configurable via the constructor options array and are used together: the combined-pattern mismatch raises `error_messages.invalid`, while a single-country mismatch via `is_valid_for()` raises that country's `format_hints` entry (falling back to `error_messages.invalid` if no hint is set).

## Testing conventions

- Tests use `atk14/tester`. Test case classes are named `Tc*` and placed in `test/tc_*.php`; this project's cases extend `TcBase` (in `test/tc_base.php`), which in turn extends `TcAtk14Field` for field-specific assertions (`assertValid`, `assertInvalid`).
- `test/initialize.php` defines `TEST` and loads `vendor/autoload.php` — it's the bootstrap required by `run_unit_tests`, not something to edit when adding tests.
