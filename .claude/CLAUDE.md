# StuRents API PHP SDK

Composer package `sturents/api` (namespace `SturentsLib\Api`, PSR-4 from `src/`): a PHP client and OpenAPI (Swagger 2.0) spec for the StuRents/Concurrent v3 API.

Public API documentation: https://api-spec.sturents.com (`display.html`, `channel.html`, `upload.html`, or `index.html` for the combined spec). Treat these docs and the specs in `swagger/` as the source of truth for API behaviour. The API server is not part of this repository.

Usage for package consumers is documented in `README.md` and `examples/`; don't duplicate it here.

## Repository layout

- `swagger/api.yml` - combined spec; the only input to SDK generation
- `swagger/api-display.yml`, `api-channel.yml`, `api-upload.yml` - per-audience specs used for the published docs
- `src/Models/`, `src/Requests/` - generated from `swagger/api.yml`; do not hand-edit, regenerate instead
- `src/*Client.php` - hand-written HTTP clients that add HMAC auth query params. Signing differs per client: `DisplayClient` signs the timestamp only, while `UploadClient` and `ChannelClient` sign body + timestamp. Keep this in line with the Auth descriptions in the matching spec
- `src/Requests/SwaggerRequest.php`, `SwaggerClient.php` - base classes the generated requests extend

## Composer

Run Composer through the local phar: `php composer.phar <command>`, not a global `composer`.

## Changing the spec

Make every endpoint/model change in `swagger/api.yml` and the relevant per-audience spec(s), keeping them in sync. Then regenerate:

    php generate.php

This runs `composer update` (via `composer.phar` if present), wipes `src/Models` and `src/Requests`, and rebuilds them via `sturents/swagger-php-model-generator`. Review the diff: unrelated churn usually means the generator version changed.

Webhooks are documented under a top-level `x-webhooks` key (a Redoc extension; Swagger 2.0 has no native webhooks). Redoc doesn't convert `x-webhooks` from 2.0 to 3.0, so payloads there must use OpenAPI 3 `requestBody.content` form, not a 2.0 `in: body` parameter, or Redoc won't show them. The generator ignores `x-webhooks`.

Static analysis: `vendor/bin/psalm` (config in `psalm.xml`).

Spec changes must reflect what the live API actually does. External contributors should base them on the published docs or on observed API responses. StuRents maintainers with access to the API server code can record its local path in a gitignored `CLAUDE.local.md`. If that file exists, check changes against it.

## Publishing (StuRents maintainers only)

`redoc/deploy.sh` and `swagger-json` publish the docs to api-spec.sturents.com and need StuRents AWS credentials. Never run them unless explicitly asked.
