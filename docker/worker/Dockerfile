FROM php:8.2-cli

ENV DEBIAN_FRONTEND=noninteractive

# System dependencies
RUN apt-get update && apt-get install -y \
    librabbitmq-dev \
    libssl-dev \
    libonig-dev \
    libzip-dev \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions: amqp, redis, pdo_mysql, zip
RUN pecl install amqp redis \
    && docker-php-ext-enable amqp redis \
    && docker-php-ext-install pdo pdo_mysql mbstring zip

# Timezone
ENV TZ='America/Lima'
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

WORKDIR /worker

# El directorio /worker se monta como volumen desde ./worker/
# El script se ejecuta directamente desde el volumen montado
CMD ["php", "/worker/export_worker.php"]
