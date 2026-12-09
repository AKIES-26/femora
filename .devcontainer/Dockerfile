# Base image with PHP 8.2 pre-installed for GitHub Codespaces
FROM mcr.microsoft.com/devcontainers/php:1-8.2-bookworm

# Install MariaDB (compatible open-source MySQL) and enable PHP's MySQL extensions
RUN rm -f /etc/apt/sources.list.d/yarn.list && apt-get update && export DEBIAN_FRONTEND=noninteractive \
    && apt-get install -y --no-install-recommends mariadb-server mariadb-client \
    && docker-php-ext-install pdo pdo_mysql mysqli \
    && apt-get clean && rm -rf /var/lib/apt/lists/*
