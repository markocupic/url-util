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

namespace Markocupic\UrlUtil\Test;

use Contao\TestCase\ContaoTestCase;
use Markocupic\UrlUtil\UrlUtil;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Class UrlUtilTest
 *
 * Tests the addQueryParam method of the UrlUtil class.
 */
class UrlUtilTest extends ContaoTestCase
{
    private UrlUtil $urlUtil;

    private MockObject|RequestStack $requestStackMock;

    protected function setUp(): void
    {
        $this->requestStackMock = $this->createMock(RequestStack::class);
        $this->urlUtil = new UrlUtil($this->requestStackMock);
    }

    /**
     * Test adding a single query parameter to a URL.
     */
    public function testAddQueryParamSingleParameter(): void
    {
        $url = 'https://example.com/page';
        $result = $this->urlUtil->addQueryParam('key', 'value', $url);

        $this->assertSame('https://example.com/page?key=value', $result);
    }

    /**
     * Test adding a query parameter with multiple comma-separated values.
     */
    public function testAddQueryParamWithCommaSeparatedValues(): void
    {
        $url = 'https://example.com/page';
        $result = $this->urlUtil->addQueryParam('key', 'value1, value2', $url);

        $this->assertSame('https://example.com/page?key[]=value1&key[]=value2', $result);
    }

    /**
     * Test adding a query parameter when the URL already has parameters.
     */
    public function testAddQueryParamToUrlWithExistingParameters(): void
    {
        $url = 'https://example.com/page?existing=param';
        $result = $this->urlUtil->addQueryParam('key', 'value', $url);

        $this->assertSame('https://example.com/page?existing=param&key=value', $result);
    }

    /**
     * Test that protected parameters (e.g., "language") are not added.
     */
    public function testAddQueryParamProtectedParameter(): void
    {
        $url = 'https://example.com/page';
        $result = $this->urlUtil->addQueryParam('language', 'en', $url);

        $this->assertSame('https://example.com/page', $result);
    }

    /**
     * Test adding a query parameter when no URL is provided (uses current request URL).
     */
    public function testAddQueryParamWithNoUrl(): void
    {
        $currentUrl = 'https://example.com/page?existing=param';
        $request = new Request([], [], [], [], [], ['REQUEST_URI' => $currentUrl]);

        $this->requestStackMock
            ->expects($this->once())
            ->method('getCurrentRequest')
            ->willReturn($request);

        $result = $this->urlUtil->addQueryParam('key', 'value');

        $this->assertSame('https://example.com/page?existing=param&key=value', $result);
    }

    /**
     * Test adding a query parameter with `&` being decoded correctly in key and value.
     */
    public function testAddQueryParamWithEncodedAmpersands(): void
    {
        $url = 'https://example.com/page';
        $result = $this->urlUtil->addQueryParam('key&', 'value&', $url);

        $this->assertSame('https://example.com/page?key%26=value%26', $result);
    }
}
