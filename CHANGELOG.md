# Changelog

## v0.4.0 - 2026-12-15

- ci: use Conventional Commits for generated configuration updates (#22)
- ci: default release drafts to minor (#21)
- Update Scalar configuration options (#19)
- fix(symfony): declare the API reference page language (#20)
- chore(deps-dev): bump @playwright/test from 1.65.1 to 1.65.2 (#18)
- chore(deps): bump actions/setup-node from 7.1.0 to 7.2.0 (#17)

**Full changelog** [v0.3.1…v0.4.0](https://github.com/scalar/symfony/compare/v0.3.1...v0.4.0)

## v0.3.1 - 2026-12-07

- Update Scalar configuration options (#15)
- Draft Symfony releases after CI passes (#16)

**Full changelog** [v0.3.0…v0.3.1](https://github.com/scalar/symfony/compare/v0.3.0...v0.3.1)

## v0.3.0 - 2026-11-30

### Breaking changes

- Symfony 7 projects now require Symfony 7.4 or later. The bundle continues to support Symfony 6.4 and 8.x.

### Configuration

- Add a [copyable YAML example](https://github.com/scalar/symfony/blob/v0.3.0/docs/configuration.yaml) generated from Scalar’s configuration schema. Copy it to `config/packages/scalar_symfony.yaml`, set your OpenAPI document URL, and uncomment the options you want to use.
- A weekly GitHub Actions workflow opens an update PR when the upstream schema changes the generated example.

**Full changelog** [v0.2.0…v0.3.0](https://github.com/scalar/symfony/compare/v0.2.0...v0.3.0)

## 0.2.0 - 2026-09-18

First official release as `scalar/symfony`, building on Aleksander Frolov's community bundle.

- Add a default Symfony theme based on the official black and white identity, with light and dark modes.
- Adopt the official `scalar/symfony` Composer name and `Scalar\Symfony` PHP namespace. Preserve the existing bundle, route, and configuration names.
- Accept all serializable Scalar options under `configuration`; retain `scalar_options` as a deprecated compatibility alias.
- Add inline content, local files, and multiple documents with explicit precedence and clear missing-document errors.
- Ignore conflicting document keys in the options map.
- Use the unversioned Scalar CDN URL, matching Laravel, and build/serialize configuration once per response.
- Expand regression, browser, production-installation, and compatibility checks.
- Add migration and release guidance and remove stale validation-script instructions.

## 0.1.0

Initial community release by Aleksander Frolov, published as `alex-frolov/scalar-symfony`.
