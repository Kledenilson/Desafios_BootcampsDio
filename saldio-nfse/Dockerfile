FROM dunglas/frankenphp:1.4-php8.3-alpine

# Install PHP extensions
RUN install-php-extensions \
    pcntl \
    bcmath \
    gd \
    zip \
    intl \
    opcache

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install Node.js & NPM
RUN apk add --no-cache nodejs npm

WORKDIR /app

# Copy application files
COPY . .

# Set permissions and script executable
RUN chmod +x entrypoint.sh && \
    mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache && \
    chmod -R 777 storage bootstrap/cache

# Expose Octane port and Vite port
EXPOSE 8000
EXPOSE 5173

ENTRYPOINT ["/app/entrypoint.sh"]

# Start Octane with FrankenPHP
CMD ["php", "artisan", "octane:start", "--server=frankenphp", "--host=0.0.0.0", "--port=8000", "--watch"]
