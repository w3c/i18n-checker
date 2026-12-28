#!/bin/sh
# Exercise both Docker targets on temporary loopback ports.
set -eu
cd "$(dirname "$0")/.."

expect_status() {
	route=$1
	shift
	code=$(curl -sS --max-time 10 -o /dev/null -w '%{http_code}' "$base$route")
	for expected do
		if [ "$code" = "$expected" ]; then return; fi
	done
	echo "$profile $route returned $code, expected $*" >&2
	exit 1
}

check_image() (
	profile=$1
	shift
	image=$(docker build --quiet "$@" .)
	container=$(docker run --rm --detach --publish 127.0.0.1::80 "$image")
	trap 'docker stop "$container" >/dev/null' EXIT
	base="http://$(docker port "$container" 80/tcp)"
	curl -fsS --retry 5 --retry-connrefused --retry-delay 1 --max-time 5 \
		-o /dev/null "$base/www/index.php"

	expect_status / 302
	for route in /www/ /www/style/base_ucn.css /www/scripts/mootools-1.6.0.js /www/images/favicon.ico; do
		expect_status "$route" 200
	done
	for route in /conf/i18n.conf /logs/i18n.log /src/class.Conf.php /lib/log4php/Logger.php \
		/langs/en.properties /templates/index.html.php /tests/data.php /tests/generate.php; do
		expect_status "$route" 403 404
	done
	docker exec --user www-data "$container" test ! -w /opt/checker/www
	docker exec --user www-data "$container" test ! -w /opt/checker/conf/i18n.conf
	docker exec --user www-data "$container" test -w /var/log/i18n-checker

	# An upload has no HTTP metadata. Diagnostics must not break the XML response.
	report=$(curl -fsS --max-time 10 -F 'file=@-;filename=test.html;type=text/html' \
		"$base/www/check.php?format=xml" <<'HTML'
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Test</title></head><body>Test</body></html>
HTML
	)
	case "$report" in
		'<?xml'*'<status value="passed" />'*'</observationresponse>'*) ;;
		*) echo "$profile returned an invalid XML upload report" >&2; exit 1 ;;
	esac

	page=$(curl -fsS --max-time 10 "$base/www/index.php?lang=en&debug_lang=true")
	if [ "$profile" = production ]; then
		expect_status /www/test.php 403 404
		echo "$page" | grep -Fq '<title>W3C Internationalization Checker</title>'
		docker exec "$container" test ! -e /opt/checker/tests
	else
		expect_status '/www/test.php?test_cat=markup' 200
		echo "$page" | grep -Fq '<title>[title]</title>'
		docker exec "$container" curl -fsS --max-time 10 -o /dev/null http://localhost/tests/generate.php
	fi
	echo "$profile isolation checks passed"
)

config=$(docker compose config)
echo "$config" | grep -Fq 'host_ip: 127.0.0.1'
echo "$config" | grep -Fq 'target: development'
check_image production
check_image development --target development
