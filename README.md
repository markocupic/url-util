![Alt text](docs/logo.png?raw=true "logo")

# Url Util

A lightweight Symfony bundle that provides utility methods for working with URLs.
It allows you to **add, remove, and inspect query parameters** as well as extract specific parts of a URL.
If no URL is provided, the current request URL is used automatically.

---

## ✨ Features

- Add query parameters to a URL
- Remove one or more query parameters
- **Automatically falls back to the current request URL when no URL is passed**
- Cleans up encoded ampersands (`&amp;` → `&`)

---

## 📦 Installation

Install via Composer:

```bash
composer require markocupic/url-util
```

Register the bundle in your Symfony application (if not using Flex):

```php
// config/bundles.php
return [
    Markocupic\UrlUtil\UrlUtil::class => ['all' => true],
];
```

## 🚀 Usage
Inject the UrlUtil service into your controller or service:

```php
class DemoController
{
    public function index(UrlUtil $urlUtil)
    {
        // Current request URL: https://example.com/page?foo=bar

        // Add a single query parameter
        $newUrl = $urlUtil->addQueryParam('foo_one', 'bar');
        // Result: https://example.com/page?foo_one=bar

        // Add an array parameter
        $newUrl = $urlUtil->addQueryParams('foo_two', 'biz,buz'], $newUrl);
        // Result: https://example.com/page?foo_one=bar&foo_two[]=biz&foo_two[]=buz

        // Remove one or more query parameters
        $url = 'https://example.com/page?foo=bar&baz=qux';
        $newUrl = $urlUtil->removeQueryParam(['foo'], $url);
        // Result: https://example.com/page?baz=qux
    }
}

```
