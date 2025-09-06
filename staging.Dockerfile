FROM laravelphp/vapor:php83

RUN apk update
RUN apk add --upgrade poppler-utils ghostscript 

# RUN pecl uninstall imagick || true 
# RUN pecl install imagick 
# RUN docker-php-ext-enable imagick

ARG IMAGICK_VERSION=3.7.0

RUN curl -L -o /tmp/imagick.tar.gz https://github.com/Imagick/imagick/archive/refs/tags/${IMAGICK_VERSION}.tar.gz \
    && tar --strip-components=1 -xf /tmp/imagick.tar.gz \
    && phpize \
    && ./configure \
    && make \
    && make install \
    && echo "extension=imagick.so" > /usr/local/etc/php/conf.d/ext-imagick.ini \
    && rm -rf /tmp/*

COPY . /var/task