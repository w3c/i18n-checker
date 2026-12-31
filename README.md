# W3C's i18n Checker

This checker performs various tests on a Web Page to determine its level of internationalisation-friendliness. It also summarises key internationalization information about a page, such as character encoding and language declarations, etc.

The [web checker](https://validator.w3.org/i18n-checker/) accepts URLs and file uploads.

The [command line](#command-line) checks local files, directories and standard input. The [GitHub Action](#github-actions) checks the HTML built by a workflow.

The [Internationalization Checker reports](https://www.w3.org/International/quicktips/doc/checker) explain each check.

This software is free/open source, licensed under the terms of the [W3C software licence](https://github.com/w3c/i18n-checker/blob/main/LICENSE.html).

There is a set of [installation notes](https://github.com/w3c/i18n-checker/wiki/Installation-notes) for those who want to work with the source code.

Proposals for changes to the checker must be submitted via pull requests, and will need to be reviewed by someone other than the proposer before merging with the main branch. The file `www/test.php` should be run before submitting a pull request, to ensure that the changes don't break existing tests.

## Command line

The CLI checks a single HTML or XHTML document by default. Use [batch mode](#check-multiple-files) to scan a site. It requires PHP 8 with the DOM, iconv, intl and mbstring extensions. Local checks run without a web server, have no HTTP response headers and never fetch URLs.

### Download the CLI

With PHP's Phar extension enabled, you can run the checker from a single file. Download `i18n-checker.phar` and its SHA-256 checksum from [the v2.2.0 release](https://github.com/w3c/i18n-checker/releases/tag/v2.2.0). The example below uses `shasum` to verify the download.

```sh
curl -fLO https://github.com/w3c/i18n-checker/releases/download/v2.2.0/i18n-checker.phar
curl -fLO https://github.com/w3c/i18n-checker/releases/download/v2.2.0/i18n-checker.phar.sha256
shasum -a 256 -c i18n-checker.phar.sha256
php i18n-checker.phar --version
php i18n-checker.phar --advice index.html
php i18n-checker.phar --json --fail-on=warning index.html
```

The `version` field in `--json` output identifies the JSON format, currently `1`.

For scripts, `--fail-on` sets the minimum severity that triggers exit code `1`. Choose `error` (the default), `warning` or `info`.

### Run from source

From the repository root, use `bin/i18n-checker` with the same options. It reads `conf/i18n.conf` if present and falls back to `conf/i18n.conf.dist`.

```sh
bin/i18n-checker --version
bin/i18n-checker --help
bin/i18n-checker --advice index.html
bin/i18n-checker --mimetype=xml - < page.xhtml
```

Use `-` for stdin and `--` before a path that starts with a dash. Pass the original bytes so the checker can inspect the byte order mark and encoding declarations.

### Check multiple files

Starting with v2.2.0, use `--batch` to check several files or scan a directory. Quote globs so the checker receives the patterns unchanged.

```sh
php i18n-checker.phar --batch index.html about.xhtml
php i18n-checker.phar --batch --advice --fail-on=warning -- dist
php i18n-checker.phar --batch --json --brief --include='**/*.html' --exclude='drafts/**' -- public
```

- Supply one or more files or directories. The checker reads explicit files regardless of extension and scans directories recursively in name order. Overlapping inputs are checked once. Use single-document mode for stdin.
- Directory scans select `.html`, `.htm` and `.xhtml` by default. They skip symbolic links, `.git` and `node_modules`. Repeat `--include` to replace the default selection and `--exclude` to skip additional files or directories.
- Patterns are case-insensitive. A name like `drafts` matches at any depth. A path like `en/*.html` is relative to each input directory. Use `/` as the separator, `?` for one character, `*` within a path segment and `**/` for zero or more directories.

The checker finishes the batch before exiting. Exit `0` means no report reached the threshold. Exit `1` means at least one did. Exit `2` takes precedence if an input failed, a directory matched no files, or the arguments were invalid.

With `--batch --json`, stdout contains one object with `version` (1), `completed`, `results` and `summary`. Each result adds `path` to the single-document JSON. The summary counts completed checks (`checked`), incomplete inputs (`failed`) and reports by severity (`errors`, `warnings`, `info`). A completed check can have errors. Inspect `messages` on incomplete results.

### Build the CLI as a PHAR

With PHP's Phar extension enabled, build and test the archive from the repository root.

```sh
php tests/cli.php
php -d phar.readonly=0 tools/build-phar.php
php tests/cli.php dist/i18n-checker.phar
```

Copy `dist/i18n-checker.phar` anywhere and run `php i18n-checker.phar --advice index.html` from its new directory. The archive uses the bundled `conf/i18n.conf.dist` and English messages. It excludes your local `conf/i18n.conf`. Only the build needs `phar.readonly=0`.

## GitHub Actions

Add the following step to the same job that checks out and builds your site, before deployment. To pin the [action](action.yml) to an exact revision, replace `v2.2.0` with the full commit SHA of the release. To test a local checkout of the checker at the workspace root, use `uses: ./` instead.

```yaml
- name: Check internationalization
  uses: w3c/i18n-checker@v2.2.0
  with:
    path: dist
    exclude: |
      drafts/**
      **/vendor/**
    fail-on: warning
```

Only `path` usually needs adjusting. For a static site, point it at the directory containing your HTML. Common output directories are `dist` for Vite, `public` for Hugo, `_site` for Jekyll and `out` for a Next.js static export. For server-rendered or client-rendered routes, save the pages as HTML first. The checker currently does not run JavaScript or inspect HTTP headers.

| Input | Default | Meaning |
| --- | --- | --- |
| `path` | `.` | One file or directory in the GitHub workspace |
| `include` | `*.html`, `*.htm`, `*.xhtml` | Directory selection patterns, one per line |
| `exclude` | Empty | Additional patterns to skip, one per line |
| `fail-on` | `error` | Minimum report severity to fail the step, either `error`, `warning` or `info` |
| `advice` | `true` | Include suggested fixes. Set to `false` for shorter reports. |

The action uses the runner's PHP 8 when it has the required extensions. Otherwise it uses [setup-php](https://github.com/shivammathur/setup-php) to prepare PHP 8.3. The checker runs locally and needs no write access to your repository.

The action runs the CLI with `--batch --format=github` and the same [filter and exit rules](#check-multiple-files). It emits file-level annotations and a job summary. Generated files may have no matching source file in a pull request. Use the summary to see their paths and rule IDs. Large summaries omit details that still appear in the step log.

## Local development

### Docker

The simplest local setup is Docker:

```sh
docker compose up --build
```

Then open `http://localhost:8000/`. See [README.Docker.md](README.Docker.md) for
port overrides and regression test details.

### PHP built-in server

1. Create a local configuration file:

   ```sh
   cp conf/i18n.conf.dist conf/i18n.conf
   ```

2. If you use PHP's built-in server, run a separate server for the generated test fixtures on another port (the default server is single-process, so serving `/www/test.php` and the fixtures from the same server can deadlock) and update `test_url` in `conf/i18n.conf` to:

   ```ini
   test_url="http://localhost:8001/tests/generate.php"
   ```

3. Start a local server for the test fixtures from the repository root:

   ```sh
   php -S localhost:8001 -t .
   ```

4. Start a local server for the checker from the repository root:

   ```sh
   php -S localhost:8000 -t .
   ```

5. Open the application at `http://localhost:8000/www/index.php` and the regression tests at `http://localhost:8000/www/test.php`.

5. To run the regression suite, start a second server from the repository root in another terminal. This lets PHP serve the fixtures while the first server runs the tests.

   ```sh
   php -S localhost:8001 -t .
   ```

   Open `http://localhost:8000/www/test.php`.

## Localization

Choose a language in the page footer or open `www/index.php?lang=zh-Hans` for Simplified Chinese. Without an explicit choice, the checker uses the browser's language preferences, then the configured default.

See [localization status and contribution instructions](LOCALIZATIONS.md) for coverage, translators, missing keys and last updates. Coordinate translation work in GitHub issues and pull requests so two people do not edit the same locale at once. Translator credits are stored in the `; Translators:` header comment of each `langs/*.properties` file. Regenerate it with `php tests/localization.php --report > LOCALIZATIONS.md`.

- Run `php tests/localization.php` after local setup.
- Run `php tests/localization.php zh-Hans` to check a single catalogue for completeness before adding it to `Language::PUBLISHED`.
- To localize the About, Glossary or Versions page or the copyright notice, add `about.php`, `glossary.php`, `versions.php` or `copyright.php` to `templates/<language>/`. Missing files fall back to English. Keep the glossary entry IDs (report messages link to them).

## Repository layout

- `src/` contains the checker logic.
- `www/` contains the web entry points and static assets.
- `templates/` contains the HTML/XML presentation templates.
- `langs/*.properties` contains UI and report strings. `langs/en.properties` is
  the canonical source for new messages.
- `tests/` contains generated test fixtures and expected regression results.
- `lib/` contains vendored third-party code.