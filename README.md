# Componenta HTTP PSR Guzzle

Guzzle PSR-7 and PSR-17 integration for Componenta HTTP. The package registers `GuzzleHttp\Psr7\HttpFactory` and aliases the standard PSR-17 interfaces to it.

## Installation

```bash
composer require componenta/http-psr componenta/http-psr-guzzle
```

## Registered Services

`Componenta\Http\Psr7\Guzzle\ConfigProvider` registers `HttpFactory` and aliases:

- `RequestFactoryInterface`
- `ResponseFactoryInterface`
- `ServerRequestFactoryInterface`
- `StreamFactoryInterface`
- `UploadedFileFactoryInterface`
- `UriFactoryInterface`

## Boundary

All six aliases resolve to the same Guzzle factory. The returned messages and streams follow Guzzle's native behavior. A stream created from a regular resource shares its cursor and can return the still-open resource via `detach()`.

Use `componenta/http-psr` for server request creator wiring.
