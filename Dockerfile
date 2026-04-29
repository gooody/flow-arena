
FROM php:8.4-apache
ENV INSTALL_DIR /var/www/html

RUN chmod -R 777 $INSTALL_DIR


ENV APACHE_LOG_DIR /var/log/apache2
ENV COMPOSER_HOME /var/www/.composer/
ENV PROJECT_NAME www.dev.loc.flow-arena.v0

RUN apt-get -y update
RUN apt-get install -y git curl libjpeg-dev libpng++-dev libzip-dev libmcrypt-dev libmcrypt4 libcurl3-dev libfreetype6 libfreetype6-dev libicu-dev libxslt1-dev unzip openssl
RUN docker-php-ext-install bcmath ctype curl dom gd iconv intl simplexml soap sockets xsl zip pdo_mysql

# Node.js 23.x
RUN apt-get update && apt-get install -y curl ca-certificates gnupg
RUN curl -sL https://deb.nodesource.com/setup_23.x -o nodesource_setup.sh
RUN bash nodesource_setup.sh
RUN apt-get install -y nodejs npm

RUN pecl install -o -f redis \
&&  rm -rf /tmp/pear \
&&  docker-php-ext-enable redis


RUN a2enmod rewrite
COPY apache2-default.conf /etc/apache2/sites-enabled/000-default.conf


RUN apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*


#composer
RUN curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer


WORKDIR $INSTALL_DIR
// *.bash.sh
COPY bash-sh/install.bash.sh /install.bash.sh
COPY bash-sh/install-add-on.bash.sh /install-add-on.bash.sh

RUN chmod +x /install.bash.sh \
    && ln -s /install.bash.sh /usr/local/bin/install-demo \
    && chmod +x /install-add-on.bash.sh \
    && ln -s /install-add-on.bash.sh /usr/local/bin/install-add-on

VOLUME $INSTALL_DIR


















