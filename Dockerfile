# Lộc Việt ERP: PHP 8.2 + Apache. Dựng ảnh:  docker build -t loc-viet-erp .
FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev libpng-dev libjpeg-dev libfreetype6-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql zip gd \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Chỉ thư mục public/ được phục vụ ra web (mã nguồn, nhật ký, sao lưu nằm ngoài)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf '<Directory ${APACHE_DOCUMENT_ROOT}>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/erp.conf \
    && a2enconf erp

WORKDIR /var/www/html
COPY . /var/www/html
RUN chmod +x docker/khoi_dong.sh \
    && chown -R www-data:www-data luu_tru ung_dung/cau_hinh

ENTRYPOINT ["docker/khoi_dong.sh"]
CMD ["apache2-foreground"]
