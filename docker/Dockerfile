FROM node:22-slim AS assets

WORKDIR /build

COPY frontend/package.json ./
COPY frontend/input.css ./
COPY frontend/src ./src

RUN npm install --no-audit --no-fund && npm run build


FROM php:8.3-cli-alpine

WORKDIR /app

RUN addgroup -S -g 10001 appuser \
    && adduser -S -D -u 10001 -G appuser -H appuser

COPY docker/php.ini /usr/local/etc/php/conf.d/99-security.ini
COPY --chown=appuser:appuser docker/router.php /app/router.php
COPY --chown=appuser:appuser frontend/src /app/src
COPY --from=assets --chown=appuser:appuser /build/src/style.css /app/src/style.css

USER appuser

EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
  CMD ["php", "-r", "exit(str_contains((string)(@get_headers('http://127.0.0.1:8080/pages/index.php')[0] ?? ''), '200') ? 0 : 1);"]

CMD ["php", "-S", "0.0.0.0:8080", "-t", "/app/src", "/app/router.php"]
