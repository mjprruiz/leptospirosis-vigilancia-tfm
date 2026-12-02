FROM php:8.2-apache


ENV DEBIAN_FRONTEND=noninteractive

EXPOSE 80

# Install required packages
RUN apt-get update && apt-get install -y \
        build-essential \
        pkg-config \
        libxml2-dev \
        libssl-dev \
        libcurl4-openssl-dev \
        libjpeg-dev \
        libpng-dev \
        libonig-dev \
        libicu-dev \
        libzip-dev \
        libfreetype6-dev \
        locales \
        && apt-get clean \
        && rm -rf /var/lib/apt/lists/*



# locales
RUN printf 'es_ES.UTF-8 UTF-8\n' >> /etc/locale.gen \
    && printf 'en_US.UTF-8 UTF-8\n' >> /etc/locale.gen \
    && locale-gen

ENV LANGUAGE=es_ES.UTF-8
ENV LC_ALL=es_ES.UTF-8
ENV LC_CTYPE=UTF-8
ENV LANG=es_ES.UTF-8

# localtime
ENV TZ='America/Lima'
RUN echo $TZ > /etc/timezone \
    && rm /etc/localtime \
    && ln -snf /usr/share/zoneinfo/$TZ /etc/localtime \
    && dpkg-reconfigure -f noninteractive tzdata
    
# Install required PHP extensions
RUN docker-php-ext-install -j$(nproc) mysqli opcache pdo pdo_mysql intl mbstring curl
#RUN docker-php-ext-configure gd --with-freetype --with-jpeg
#RUN docker-php-ext-install -j$(nproc) gd intl soap exif iconv mbstring curl openssl tokenizer ctype zip zlib simplexml spl pcre dom xml xmlreader json hash fileinfo sodium
RUN pecl install apcu
RUN docker-php-ext-enable apcu

# RabbitMQ (AMQP) + Redis extensions
RUN apt-get update && apt-get install -y librabbitmq-dev \
    && rm -rf /var/lib/apt/lists/*
RUN pecl install amqp redis \
    && docker-php-ext-enable amqp redis

# apache modules
RUN a2enmod rewrite

# Set recommended PHP settings
RUN echo "memory_limit=512M" > /usr/local/etc/php/conf.d/memory-limit.ini \
    && echo "file_uploads=On" > /usr/local/etc/php/conf.d/file-uploads.ini \
    && echo "max_input_vars=5000" > /usr/local/etc/php/conf.d/max_input_vars.ini \
    && echo "opcache.enable=1" > /usr/local/etc/php/conf.d/opcache.ini \
    && echo "upload_max_filesize=100M" > /usr/local/etc/php/conf.d/upload_max_filesize.ini \
    && echo "post_max_size=100M" > /usr/local/etc/php/conf.d/post_max_size.ini \
    && echo "max_execution_time=900" > /usr/local/etc/php/conf.d/max_execution_time.ini

COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

CMD ["/usr/local/bin/entrypoint.sh"]


