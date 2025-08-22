# Default Dockerfile
#
# @link     https://www.hyperf.io
# @document https://hyperf.wiki
# @contact  group@hyperf.io
# @license  https://github.com/hyperf/hyperf/blob/master/LICENSE

FROM hyperf/hyperf:8.3-alpine-v3.19-swoole
LABEL maintainer="Hyperf Developers <group@hyperf.io>" version="1.0" license="MIT" app.name="Hyperf"

##
# ---------- env settings ----------
##
# --build-arg timezone=Asia/Shanghai
ARG timezone

ENV TIMEZONE=${timezone:-"Europe/Moscow"} \
    APP_ENV=prod \
    SCAN_CACHEABLE=(false)

# update and install dependencies
RUN set -ex \
    && apk update \
    && apk add --no-cache --virtual .build-deps \
        autoconf \
        dpkg-dev dpkg \
        file \
        g++ \
        gcc \
        libc-dev \
        make \
        re2c \
        linux-headers \
    && apk add --no-cache \
        curl \
        wget \
        git \
        libtool \
        automake \
        musl-dev \
        openssl-dev \
        yaml-dev \
        postgresql-dev \
        php83-dev \
        php83-pear \
        php83-pgsql \
        php83-pecl-mongodb \
        php-gd \
    && echo "Packages installed successfully"

# Настройка PHP
RUN cd /etc/php* \ 
    && { \
    echo "upload_max_filesize=128M"; \
    echo "post_max_size=128M"; \
    echo "memory_limit=1G"; \
    echo "date.timezone=${TIMEZONE}"; \
    } | tee /etc/php83/conf.d/99_overrides.ini \
    && echo "PHP configuration applied successfully" \
    # Настройка временной зоны
    && ln -sf /usr/share/zoneinfo/${TIMEZONE} /etc/localtime \
    && echo "${TIMEZONE}" > /etc/timezone \
    && echo "Timezone configured successfully" \
    # - install composer
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && composer --version \
    && echo "Composer installed successfully" \
    # Очистка ненужных файлов
    && rm -rf /var/cache/apk/* /tmp/* /usr/share/man \
    && php -m \
    && php --ri swoole \
    && echo -e "\033[42;37m Build Completed! :)\033[0m\n"

WORKDIR /data/project

COPY ./app /data/project

COPY ./deploy/.env.example /data/project/.env

RUN composer install --no-dev -o

EXPOSE 9501 9502

CMD ["sh", "-c", "php bin/hyperf.php list && php bin/hyperf.php start"]