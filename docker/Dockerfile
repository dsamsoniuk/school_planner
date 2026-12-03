FROM php:8.4-fpm


# USER root

# RUN groupadd -g 1000 elka_user && \
#     useradd -u 1000 -g elka_user -m -s /bin/bash elka_user
# -m - create home dir for user
WORKDIR /app

# COPY . .

RUN apt-get update && apt-get install -y libicu-dev libzip-dev \
    libpng-dev libfreetype6-dev libjpeg62-turbo-dev
RUN apt-get install -y zip
RUN apt-get install -y ffmpeg

RUN pecl install xdebug
RUN docker-php-ext-enable xdebug


RUN docker-php-ext-configure intl 
RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install pdo pdo_mysql intl zip gd

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer


# ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
# RUN chmod +x /usr/local/bin/install-php-extensions

# RUN pecl install xdebug
# RUN docker-php-ext-enable xdebug

# RUN apt-get update
# RUN apt-get -y upgrade

# RUN apt-get install -y libicu-dev
# RUN apt-get install -y ffmpeg
# RUN apt-get install -y npm

# RUN install-php-extensions @composer-2.6.6
# RUN install-php-extensions \
#     xdebug-3.2.2 \
#     zip \
#     pdo_mysql
     
# RUN docker-php-ext-configure intl \
#     && docker-php-ext-install intl
    

# RUN git config --global --add safe.directory /app

# USER elka_user