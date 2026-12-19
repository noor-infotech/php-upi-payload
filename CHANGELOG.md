# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- `UpiPayload::make()` fluent builder for validated `upi://pay` payloads:
  payee VPA (`pa`), payee name (`pn`), amount (`am`, integer paise or exact
  decimal string), currency fixed to INR (`cu`), note (`tn`), reference
  (`tr`), merchant code (`mc`), mode and purpose.
- `Vpa` format validation with handle normalisation; `Amount` value object
  storing integer paise (no float money, no silent rounding).
- `UpiPayload::parse()` strict round-trip parser: unknown or duplicate
  parameters are rejected rather than dropped.
- Typed exceptions: `InvalidVpa`, `InvalidAmount`, `InvalidPayload`.
- Zero runtime dependencies; QR rendering via suggested libraries only.
