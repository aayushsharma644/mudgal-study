# START: Dockerfile - Single free Render container running Laravel 13 + Vite Frontend + Python FastAPI Gemini SDK

# Stage 1: Build Vite / Tailwind v4 frontend assets
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY resources ./resources
COPY public ./public
COPY vite.config.js postcss.config.js tailwind.config.js* ./
RUN npm run build && rm -f public/hot

# Stage 2: Runtime (PHP 8.4 + Composer + Python 3 Gemini SDK)
FROM php:8.4-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        git \
        unzip \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libonig-dev \
        libxml2-dev \
        libicu-dev \
        python3 \
        python3-venv \
        python3-pip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
    && rm -rf /var/lib/apt/lists/*

# Composer binary
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Isolated Python virtualenv for python-ai (FastAPI + google-genai SDK)
RUN python3 -m venv /opt/venv
ENV PATH="/opt/venv/bin:$PATH"

WORKDIR /var/www/html

COPY python-ai/requirements.txt ./python-ai/requirements.txt
RUN pip install --no-cache-dir --upgrade pip \
    && pip install --no-cache-dir -r ./python-ai/requirements.txt

# Install PHP dependencies
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Copy application source + compiled Vite build
COPY . .
COPY --from=frontend /app/public/build ./public/build

# Ensure clean runtime state & executable start script
RUN rm -f public/hot \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && chmod +x start.sh \
    && composer dump-autoload --optimize --no-dev --no-interaction \
    && php artisan package:discover --ansi || true

ENV PORT=10000
ENV PHP_CLI_SERVER_WORKERS=2
EXPOSE 10000

CMD ["./start.sh"]
# END: Dockerfile
