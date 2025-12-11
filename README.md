![Alt text](docs/logo.png?raw=true "logo")

# Url Util

A lightweight Symfony bundle that provides utility methods for working with URLs.
It allows you to **add, remove, and inspect query parameters** as well as extract specific parts of a URL.
If no URL is provided, the current request URL is used automatically.

---

## ✨ Features

- Add query parameters to a URL
- Remove one or more query parameters
- Extract URL parts:
    - Scheme (`https`, `http`)
    - Host (`example.com`)
    - Port (`8080`)
    - Query string (`foo=bar&baz=qux`)
    - Fragment (`section`)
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

        // Add a query parameter
        $newUrl = $urlUtil->addQueryParam('baz', 'qux');
        // Result: https://example.com/page?foo=bar&baz=qux

        // Remove one or more query parameters
        $newUrl = $urlUtil->removeQueryParam(['foo']);
        // Result: https://example.com/page?baz=qux

        // Extract parts
        $scheme   = $urlUtil->getScheme();   // "https"
        $host     = $urlUtil->getHost();     // "example.com"
        $port     = $urlUtil->getPort();     // null (if no port)
        $query    = $urlUtil->getQuery();    // "foo=bar&baz=qux"
        $fragment = $urlUtil->getFragment(); // null (if no fragment)
    }
}

```
