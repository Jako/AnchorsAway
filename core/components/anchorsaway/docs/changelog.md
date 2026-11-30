# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.3] - 2026-11-30

### Fixed

- Improve the encoding of anchor URLs that use the request values and keep their query parameters
- Keep the Generate Anchor URL setting on Quick Update and form reload
- Don't replace `xlink:href`, `data-href` and bare `#` links

## [1.0.2] - 2026-09-03

### Added

- Add a resource property that disables the generation of the anchor URL with the MODX URL generation. It uses the REQUEST value referenced by `request_param_alias` then.

## [1.0.1] - 2023-02-21

### Added

- Use Anchors with request parameters too

## [1.0.0] - 2021-12-16

### Added

- First release for MODX Revolution
