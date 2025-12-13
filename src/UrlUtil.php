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
    private const PROTECTED_PARAMS = ['language'];

    private const QUERY_BUILD_FLAGS = PHP_QUERY_RFC3986;

    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    public function addQueryParam(string $key, string $value, string|null $url = null): string
    {
        $key = trim($this->decodeAmpersands($key), '&');
        $value = trim($this->decodeAmpersands($value), '&');

        if (str_contains($value, ',')) {
            $values = array_map('trim', explode(',', $value));

            return $this->updateQuery($url, [$key => $values]);
        }

        return $this->updateQuery($url, [$key => $value]);
    }

    public function removeQueryParam(array $keys, string|null $url = null): string
    {
        $parts = $this->parseUrl($url);
        $query = $this->extractQueryArray($parts);

        foreach ($keys as $key) {
            unset($query[$key]);
        }

        $parts['query'] = $this->buildQueryString($query);

        return $this->buildUrl($parts);
    }

    private function getCurrentUrl(): string
    {
        return $this->requestStack->getCurrentRequest()->getUri();
    }

    private function buildUrl(array $parts): string
    {
        if (empty($parts['host']) && !isset($parts['scheme'])) {
            throw new \InvalidArgumentException('URL must contain at least a host or valid scheme.');
        }

        return (isset($parts['scheme']) ? $parts['scheme'].'://' : '')
            .($parts['host'] ?? '')
            .(isset($parts['port']) ? ':'.$parts['port'] : '')
            .($parts['path'] ?? '')
            .(!empty($parts['query']) ? '?'.$parts['query'] : '')
            .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }

    private function parseUrl(string|null $url = null): array
    {
        $preparedUrl = $this->prepareUrl($url);
        $parts = parse_url($preparedUrl);

        if (false === $parts) {
            throw new \InvalidArgumentException('Invalid URL provided.');
        }

        return $parts;
    }

    private function prepareUrl(string|null $url = null): string
    {
        $url = $url ?? $this->getCurrentUrl();

        return $this->decodeAmpersands($url);
    }

    private function updateQuery(string|null $url, array $paramsNew): string
    {
        $parts = $this->parseUrl($url);
        $paramsPresent = $this->extractQueryArray($parts);
        $params = array_merge($paramsPresent, $paramsNew);

        foreach (self::PROTECTED_PARAMS as $param) {
            unset($params[$param]);
        }

        $parts['query'] = $this->buildQueryString($params);

        return $this->buildUrl($parts);
    }

    private function buildQueryString(array $params): string
    {
        if (empty($params)) {
            return '';
        }

        $queryString = http_build_query($params, '', '&', self::QUERY_BUILD_FLAGS);

        // Remove indexes foo[0]=bar&foo[1]=baz -> foo[]=bar&foo[]=baz
        $result = preg_replace('/%5B[0-9]+%5D=/simU', '%5B%5D=', $queryString);

        if (null === $result) {
            throw new \RuntimeException('Regex error in buildQueryString');
        }

        return $result;
    }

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
        $result = preg_replace('/&(amp;)?/i', '&', $string);

        if (null === $result) {
            throw new \RuntimeException('Regex error in decodeAmpersands');
        }

        return $result;
    }
}
