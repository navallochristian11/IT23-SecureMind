# SecureMind production image for Render (Docker Web Service).
# Stage 1 builds the CSS/JS with Vite; stage 2 is PHP 8.4 + Apache serving Laravel.

# ---------- 1. Front-end assets ----------
FROM node:22-alpine AS assets
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY vite.config.js ./
COPY resources ./resources
RUN npm run build


# ---------- 2. PHP + Apache ----------
FROM php:8.4-apache

# PHP extensions the app needs:
#   pdo_mysql = MySQL, gd = image re-encoding / QR codes / PDF images, intl, zip, opcache (speed)
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql gd intl zip opcache @composer

# Production php.ini plus our overrides.
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-securemind.ini"

# Apache: serve /public on Render's $PORT, enable .htaccess rewrites, hide version banners.
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite headers \
    && : > /etc/apache2/ports.conf \
    && sed -i 's/^ServerTokens .*/ServerTokens Prod/; s/^ServerSignature .*/ServerSignature Off/' /etc/apache2/conf-available/security.conf

WORKDIR /var/www/html

# Composer dependencies first (cached between builds when composer.lock is unchanged).
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

# Application code + the compiled Vite assets from stage 1.
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --no-dev --optimize --no-interaction \
    && mkdir -p storage/app/private storage/app/public storage/framework/cache/data \
       storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/start.sh /usr/local/bin/start.sh
RUN sed -i 's/\r$//' /usr/local/bin/start.sh && chmod +x /usr/local/bin/start.sh

# Render sets PORT (10000 by default). TRUSTED_PROXIES lets Laravel trust Render's HTTPS proxy.
ENV PORT=10000 \
    TRUSTED_PROXIES=*
EXPOSE 10000

CMD ["/usr/local/bin/start.sh"]
