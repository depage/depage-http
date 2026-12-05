# depage-http

**An easy wrapper around curl.**

depage-http turns an outgoing request into a `Request` you configure by
chaining, and an incoming response into a `Response` with the body, the headers
and the curl info. It also splits a url into its parts and can forward a request
to another host.

## Features

- **Fluent request.** `setUrl()`, `setHeaders()`, `setPostData()`,
  `setCookie()` and `setPassword()` all return the request, so a call is one
  expression.
- **Post data as an array or as a string.** An array is encoded for you, a
  string is sent as it is — which is what a json body needs.
- **The response is parsed.** `Response` splits the header from the body, so
  you never cut a string yourself.
- **Json and xml.** `getJson()` decodes the body and `getXml()` parses it into a
  `DOMDocument`.
- **Redirects are not followed.** `CURLOPT_FOLLOWLOCATION` stays off, so a
  login form that redirects does not silently swallow the response. Turn it on
  per request when you need it.
- **Url parts.** `Url` resolves a path against the path of the current page.
  against it.
- **Proxy.** `AjaxProxy` forwards the headers of a request to another host.

## Requirements

- **PHP >= 5.3** with the `curl` extension

## Installation

```sh
composer require depage/http
```

## Usage

A GET request:

```php
use Depage\Http\Request;

$response = (new Request('https://example.com/api'))
    ->setHeaders(['Accept: application/json'])
    ->execute();

echo $response->body;
print_r($response->getJson());
```

A POST request, with the body as an array:

```php
$response = (new Request('https://example.com/api'))
    ->setPostData(['name' => 'depage', 'lang' => 'php'])
    ->execute();
```

With the body as a string, which is what json needs:

```php
$response = (new Request('https://example.com/api'))
    ->setJson(['name' => 'depage'])
    ->execute();
```

The response keeps the headers and the curl info:

```php
echo $response->info['http_code'];       // 200
echo $response->info['total_time'];

foreach ($response->headers as $header) {
    echo $header;
}

echo $response->getHeader('Content-Type');
$status = $response->getStatus();        // ["code" => "200", "message" => " OK"]
```

Reading the body:

```php
$data = $response->getJson();            // array, throws when it is not json
$doc  = $response->getXml();             // DOMDocument
$text = (string) $response;              // the body
$text = $response->body;                 // the same
```

Sending a cookie and a basic auth credential:

```php
$response = (new Request('https://example.com/api'))
    ->setCookie('session=abc123')
    ->setPassword('user:secret')
    ->execute();
```

### Paths

`Url` resolves a path against the path of the current page. Both are plain
paths, without a scheme or a host:

```php
use Depage\Http\Url;

$url = new Url('dir/a/page.html');

// a path relative to the current page
echo $url->getRelativePathTo('dir/b/other.html');    // "../b/other.html"
echo $url->getRelativePathTo('dir/a/other.html');    // "other.html"

// a path absolute to the current page
echo $url->getAbsolutePathTo('/other.html');         // "/other.html"
echo $url->getAbsolutePathTo('sub/other.html');      // "dir/a/sub/other.html"
```

## Development

```sh
make test       # run the PHPUnit test suite
make cs         # check the code style
make compat     # check the PHP version compatibility
make doc        # generate the API documentation
```

## License (dual)

- GPL-2.0: <https://www.gnu.org/licenses/gpl-2.0.html>
- MIT: <https://opensource.org/licenses/MIT>