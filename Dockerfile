# ==========================================
# Stage 1: Build dependencies
# ==========================================
FROM php:8.5-cli-alpine AS build

RUN apk add --no-cache \
    git \
    unzip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./
COPY src/ ./src/

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-progress


# ==========================================
# Stage 2: Runtime
# ==========================================
FROM php:8.5-cli-alpine AS runtime

# Create an unprivileged user
RUN addgroup -S -g 10001 app \
    && adduser -S -D -H -u 10001 -G app app \
    && mkdir -p /app \
    && chown app:app /app \
    && mkdir -p /app/keys \
    && chown app:app /app/keys \
    && chmod 700 /app/keys

WORKDIR /app

# Copy only production application files
COPY --from=build --chown=app:app /app/src ./src
COPY --from=build --chown=app:app /app/vendor ./vendor

# Run as unprivileged user
USER app

ENTRYPOINT ["php", "./src/Console/index.php"]
