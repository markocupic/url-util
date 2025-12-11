<?php

declare(strict_types=1);

/*
 * This file is part of Url Util.
 *
 * (c) Marko Cupic <m.cupic@gmx.ch>
 * @license GPL-3.0-or-later
 * For the full copyright and license information,
 * please view the LICENSE file that was distributed with this source code.
 * @link https://github.com/markocupic/url-util
 */

namespace Markocupic\UrlUtil;

use Symfony\Component\HttpFoundation\RequestStack;

class UrlUtil
{
    private RequestStack $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function addQueryParam(string $key, string $value, string|null $url = null): string
    {
        $key = trim($this->decodeAmpersands($key), '&');
        $value = trim($this->decodeAmpersands($value), '&');

        return $this->updateQuery($url, [$key => $value]);
    }

    public function removeQueryParam(array $keys, string|null $url = null): string
    {
        $preparedUrl = $this->prepareUrl($url);
        $parts = parse_url($preparedUrl);
        $query = $this->extractQueryArray($parts);

        foreach ($keys as $key) {
            unset($query[$key]);
        }

        $parts['query'] = http_build_query($query);

        return $this->buildUrl($parts);
    }

    public function getScheme(string|null $url = null): string|null
    {
        return $this->getUrlPart($url, 'scheme');
    }

    public function getHost(string|null $url = null): string|null
    {
        return $this->getUrlPart($url, 'host');
    }

    public function getPort(string|null $url = null): int|null
    {
        return $this->getUrlPart($url, 'port');
    }

    public function getQuery(string|null $url = null): string|null
    {
        return $this->getUrlPart($url, 'query');
    }

    public function getFragment(string|null $url = null): string|null
    {
        return $this->getUrlPart($url, 'fragment');
    }

    private function getCurrentUrl(): string
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request) {
            throw new \RuntimeException('No current request available.');
        }

        return $request->getUri();
    }

    private function buildUrl(array $parts): string
    {
        return (isset($parts['scheme']) ? $parts['scheme'].'://' : '')
            .($parts['host'] ?? '')
            .(isset($parts['port']) ? ':'.$parts['port'] : '')
            .($parts['path'] ?? '')
            .(!empty($parts['query']) ? '?'.$parts['query'] : '')
            .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }

    private function prepareUrl(string|null $url = null): string
    {
        $url = $url ?? $this->getCurrentUrl();

        return $this->decodeAmpersands($url);
    }

    /**
     * Extract a specific part from a URL.
     *
     * @param string|null $url  Optional URL, defaults to current request URL
     * @param string      $part The URL part to extract (scheme, host, port, query, fragment, etc.)
     */
    private function getUrlPart(string|null $url, string $part): int|string|null
    {
        $preparedUrl = $this->prepareUrl($url);
        $parts = parse_url($preparedUrl);

        return $parts[$part] ?? null;
    }

    /**
     * Update query parameters in a URL.
     *
     * @param string|null $url    Optional URL, defaults to current request URL
     * @param array       $params Key-value pairs to add or update
     */
    private function updateQuery(string|null $url, array $params): string
    {
        $preparedUrl = $this->prepareUrl($url);

        $parts = parse_url($preparedUrl);
        $query = $this->extractQueryArray($parts);
        $query = array_merge($query, $params);

        // Do not allow changing the language by url manipulation
        unset($query['language']);

        $parts['query'] = http_build_query($query);

        return $this->buildUrl($parts);
    }

    /**
     * Extract a query string as an associative array.
     *
     * @param array $parts Parsed URL parts from parse_url()
     */
    private function extractQueryArray(array $parts): array
    {
        $query = [];

        if (isset($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        return $query;
    }

    private function decodeAmpersands(string $string): string
    {
        return preg_replace('/&(amp;)?/i', '&', $string);
    }
}
