# Release checklist

## Publish a Symfony release

The **Draft release** workflow refreshes the next [GitHub release draft](https://github.com/scalar/symfony/releases) after CI passes on `main`. The draft targets the tested commit and lists the PRs merged since the last release. It proposes a patch version by default, including for generated configuration updates. A `minor` or `major` label on a merged PR requests that version bump.

1. Open the draft when you're ready to release. Check its target, version, and release notes. Edit the draft if needed.
2. Click **Publish release**. GitHub creates the tag at the draft's target commit. The changelog workflow copies the release notes to `CHANGELOG.md` on `main`.
3. Check that the tag appears on [Packagist](https://packagist.org/packages/scalar/symfony) and verify that Composer installs the published version.

The Composer archive includes the generated `docs/configuration.yaml`, bundle source and configuration, templates, changelog, and license. Make any manual edits to the draft when you're ready to publish because each refresh regenerates its version and notes.

## Client updates

Both PHP integrations use the unversioned `https://cdn.jsdelivr.net/npm/@scalar/api-reference` URL. Client updates do not require Composer releases.

Run browser checks against the default URL before releasing, including document switching and Test Request. Keep application-provided CDN overrides working. Users can choose a versioned asset or self-host the client when they need a fixed version, including for SRI.

Dependabot maintains Composer, npm test dependencies, and GitHub Actions.

## Deferred features

A Flex recipe can automate configuration and route imports; it is not needed just to register the bundle. A fluent document registrar, automatic CSP/SRI support, and a shared PHP core can be considered independently. They are not required for the current configuration-based integration.
