# Componenta HTTP PSR Guzzle

Интеграция Guzzle PSR-7 и PSR-17 для Componenta HTTP. Пакет регистрирует `GuzzleHttp\Psr7\HttpFactory` и назначает на него стандартные интерфейсы PSR-17.

## Установка

```bash
composer require componenta/http-psr componenta/http-psr-guzzle
```

## Что регистрирует пакет

`Componenta\Http\Psr7\Guzzle\ConfigProvider` регистрирует `HttpFactory` и псевдонимы:

- `RequestFactoryInterface`
- `ResponseFactoryInterface`
- `ServerRequestFactoryInterface`
- `StreamFactoryInterface`
- `UploadedFileFactoryInterface`
- `UriFactoryInterface`

## Граница пакета

Все шесть псевдонимов разрешаются в одну фабрику Guzzle. Сообщения и потоки сохраняют поведение Guzzle. Поток, созданный из обычного ресурса, разделяет с ним положение курсора и может вернуть открытый ресурс через `detach()`.

Создателя серверного запроса подключает `componenta/http-psr`.
