# Running the checker in Docker

Both images run Apache and PHP and create `conf/i18n.conf` from the distributed
configuration during the build. They ignore your local `conf/i18n.conf`.

## Local development

```sh
docker compose up --build
```

Compose builds the `development` target with debugging and the regression suite
enabled. It binds to `127.0.0.1` only. Open [the checker](http://127.0.0.1:8000/)
to follow the redirect from `/` to `/www/index.php`.

To use another host port:

```sh
I18N_CHECKER_PORT=8080 docker compose up --build
```

Open [the regression suite](http://127.0.0.1:8000/www/test.php) to run the
checker tests. Apache allows only requests from inside the container to
fetch `http://localhost/tests/generate.php` for the generated fixtures.

## Production image

The default Docker build uses the `production` target. It omits the test runner
and fixtures, uses PHP's production configuration, and disables request debugging.
To check the image locally on a separate port, run

```sh
docker build -t i18n-checker .
docker run --rm -p 127.0.0.1:8080:80 i18n-checker
```

Apache serves the selected PHP entry points and static assets under `/www/`.
The application configuration, libraries and templates stay outside the web
root. The application writes its logs to `/var/log/i18n-checker/`.

## Deployment tests

Run `sh tests/docker.sh` from the repository root with Docker Compose and curl
installed. It builds both targets, checks their HTTP access rules on temporary
loopback ports and stops the test containers.

## Notes

The image enables the PHP `intl` extension used by language display; the base PHP image provides the `curl` and `mbstring` extensions used by the checker.
