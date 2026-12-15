<?php

declare(strict_types=1);

namespace Scalar\Symfony\Controller;

use Scalar\Symfony\Document;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Twig\Environment;

final class ScalarController
{
    private const TEMPLATE = '@ScalarSymfony/reference.html.twig';

    /**
     * @param array{
     *     url: string|null,
     *     content: string|null,
     *     file: string|null,
     *     sources: list<array{url?: string|null, content?: string|null, file?: string|null, title?: string|null, slug?: string|null, default?: bool}>,
     *     cdn: string,
     *     path: string,
     *     configuration: array<string, mixed>,
     *     scalar_options: array<string, mixed>,
     *     access_control: array{mode: 'public'|'attribute', attribute: string|null}
     * } $config
     */
    public function __construct(
        private readonly array $config,
        private readonly Environment $twig,
        private readonly ?AuthorizationCheckerInterface $authorizationChecker = null,
    ) {
    }

    public function __invoke(): Response
    {
        $this->authorize();
        $configuration = $this->buildConfiguration();
        $symfonyTheme = 'symfony' === ($configuration['theme'] ?? null);
        if ($symfonyTheme) {
            $configuration['theme'] = 'none';
        }

        $localization = $configuration['localization'] ?? null;
        $locale = is_array($localization) ? ($localization['locale'] ?? null) : null;

        return new Response($this->twig->render(self::TEMPLATE, [
            'cdn' => $this->config['cdn'],
            'symfonyTheme' => $symfonyTheme,
            'configuration' => $configuration,
            'documentLanguage' => $this->documentLanguage($locale),
            'configurationJson' => json_encode($configuration, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR),
        ]));
    }

    private function documentLanguage(mixed $locale): string
    {
        if (!is_string($locale)) {
            return 'en';
        }

        $tag = str_replace('_', '-', trim($locale));
        $pattern = '/\A(?:[a-z]{2,3}(?:-[a-z]{3}){0,3}|[a-z]{4,8})(?:-[a-z]{4})?(?:-(?:[a-z]{2}|[0-9]{3}))?((?:-(?:[a-z0-9]{5,8}|[0-9][a-z0-9]{3}))*)((?:-[0-9a-wy-z](?:-[a-z0-9]{2,8})+)*)(?:-x(?:-[a-z0-9]{1,8})+)?\z/i';

        if (1 === preg_match($pattern, strtolower($tag), $parts)) {
            $variants = explode('-', $parts[1]);
            preg_match_all('/-[0-9a-wy-z]-/', $parts[2], $extensions);
            if ($variants === array_unique($variants) && $extensions[0] === array_unique($extensions[0])) {
                return $tag;
            }
        }

        // A malformed tag or a POSIX locale can still identify its base language.
        $baseLanguage = substr($tag, 0, strcspn($tag, '-.@'));

        return 1 === preg_match($pattern, $baseLanguage) ? $baseLanguage : 'en';
    }

    private function authorize(): void
    {
        $accessControl = $this->config['access_control'];

        if ('public' === $accessControl['mode']) {
            return;
        }

        if (null === $this->authorizationChecker) {
            throw new \LogicException('The "attribute" access control mode requires symfony/security-core and a configured security.authorization_checker service (enable Symfony Security).');
        }

        if (false === $this->authorizationChecker->isGranted($accessControl['attribute'])) {
            throw new AccessDeniedHttpException('Access to the API reference is denied.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function buildConfiguration(): array
    {
        /** @var array<string, mixed> $configuration */
        $configuration = array_replace_recursive(
            ['theme' => 'symfony', '_integration' => 'symfony', 'metaData' => ['title' => 'API Reference']],
            $this->config['configuration'],
            $this->config['scalar_options'],
        );
        unset($configuration['url'], $configuration['content'], $configuration['file'], $configuration['sources']);

        if ([] !== $this->config['sources']) {
            $configuration['sources'] = array_map(Document::resolve(...), $this->config['sources']);
        } else {
            $configuration = array_replace($configuration, Document::resolve([
                'url' => $this->config['url'],
                'content' => $this->config['content'],
                'file' => $this->config['file'],
            ]));
        }

        return $configuration;
    }
}
