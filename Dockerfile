FROM php:8.3-apache AS base

RUN set -eux; \
	apt-get -o Acquire::Retries=3 update; \
	DEBIAN_FRONTEND=noninteractive apt-get -o Acquire::Retries=3 install -y --no-install-recommends \
		curl \
		libicu-dev; \
	docker-php-ext-install -j"$(nproc)" intl; \
	rm -rf /var/lib/apt/lists/*

WORKDIR /opt/checker

COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY conf/i18n.conf.dist conf/i18n.conf
COPY conf/log4php.properties conf/

RUN set -eux; \
	install -d -o www-data -g www-data -m 0750 /var/log/i18n-checker; \
	sed -i 's#^log4php.appender.A.File=.*#log4php.appender.A.File=/var/log/i18n-checker/i18n.log#' conf/log4php.properties

COPY LICENSE.html ./
COPY lib/ lib/
COPY langs/ langs/
COPY templates/ templates/
COPY src/ src/
COPY www/about.php www/check.php www/feedback.php www/glossary.php \
	www/index.php www/translations.php www/versions.php www/
COPY www/images/*.gif www/images/*.ico www/images/*.png www/images/
COPY www/scripts/*.js www/scripts/
COPY www/style/*.css www/style/

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
	CMD curl -fsS http://localhost/www/index.php > /dev/null || exit 1

FROM base AS development
COPY tests/ tests/
COPY www/test.php www/
RUN sed -i -e 's/^debug = false$/debug = true/' \
	-e 's#^test_url=.*#test_url="http://localhost/tests/generate.php"#' conf/i18n.conf

FROM base AS production
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
