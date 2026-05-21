FROM debian:bullseye

# Install PHP 8.0 and necessary extensions
RUN apt-get update && \
    apt-get install -y \
    gnupg2 \
    wget \
    lsb-release \
    apt-transport-https \
    ca-certificates \
    && wget -O /etc/apt/trusted.gpg.d/php.gpg https://packages.sury.org/php/apt.gpg \
    && echo "deb https://packages.sury.org/php/ $(lsb_release -sc) main" > /etc/apt/sources.list.d/php.list \
    && apt-get update && \
    apt-get install -y \
    php8.0-fpm \
    php8.0-mysql \
    php8.0-zip \
    php8.0-gd \
    php8.0-imap \
    php8.0-mbstring \
    php8.0-curl \
    nginx \
    vim \
    && apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# Copy nginx configuration file
COPY nginx.conf /etc/nginx/sites-available/default

# Copy application files
COPY . /var/www/html/
COPY app-config.php /var/www/html/perfex_crm/application/config/
USER root  

# Expose port 80
EXPOSE 80

# Start services
CMD service php8.0-fpm start && nginx -g "daemon off;"