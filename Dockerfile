# Usando PHP com Apache (ajuste versão conforme necessário)
FROM php:8.2-apache

# Instalar dependências do sistema e extensões necessárias
RUN apt-get update && apt-get install -y \
    libpq-dev git unzip curl zip \
    && docker-php-ext-install pdo pdo_pgsql \
    && a2enmod rewrite

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Definir diretório de trabalho
WORKDIR /var/www/html

# Copiar arquivos do projeto
COPY . .

# Instalar dependências do Laravel
RUN composer install --no-dev --optimize-autoloader

# Definir permissões (storage e bootstrap/cache precisam ser graváveis)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Expor porta do Apache
EXPOSE 80

# Iniciar Apache
CMD ["apache2-foreground"]
