# Makefile — nicograef.com (vanilla PHP, no build step)
# Run `make help` for the full list.

# ── Local Development ──

.PHONY: dev

dev:           ## Start the PHP dev server on :8080
	php -S 0.0.0.0:8080 -t public router.php

# ── Code Quality (CI runs `make check`) ──

PHPSTAN_VERSION := 2.1.17
PHPSTAN_SHA256 := 767edc1d6a596308c9bdd1fa7e42bf27c88ce3772b8e527cba87dc1c19bd1c3b
PHPSTAN := tmp/phpstan-$(PHPSTAN_VERSION).phar
PHP_IMAGE := php:8.3-apache@sha256:358bdcd2649e07dd0a5f77e0e2790d55665685c313c138e9d3e9cd8183e3ebdc

# Production runs PHP 8.3; without a local php the gate runs in the official image.
PHP_IN_DOCKER ?= $(if $(shell command -v php),0,1)
ifeq ($(PHP_IN_DOCKER),1)
PHP_RUN := docker run --rm --user "$$(id -u):$$(id -g)" -v "$(CURDIR):/app" -w /app $(PHP_IMAGE)
endif

ACTIONLINT_IMAGE := rhysd/actionlint:1.7.12@sha256:b1934ee5f1c509618f2508e6eb47ee0d3520686341fec936f3b79331f9315667

.PHONY: lint stan smoke apache check check-ci check-docs

lint:          ## Syntax-lint all PHP files (local PHP or Docker)
	$(PHP_RUN) sh -c "find public router.php -name '*.php' -print0 | xargs -0 -n1 -P4 php -l"

# The checksum pins the one tool this repository downloads.
$(PHPSTAN):
	mkdir -p $(@D)
	curl -fsSL -o $@.part https://github.com/phpstan/phpstan/releases/download/$(PHPSTAN_VERSION)/phpstan.phar
	echo "$(PHPSTAN_SHA256)  $@.part" | sha256sum -c -
	mv $@.part $@

stan: $(PHPSTAN)  ## Run PHPStan static analysis
	$(PHP_RUN) php $(PHPSTAN) analyse --no-progress --memory-limit=1G

smoke:         ## Boot the dev server and smoke-test the routes
	$(PHP_RUN) bash tests/smoke.sh

apache:        ## Check public/.htaccess on a real Apache (needs Docker)
	APACHE_IMAGE=$(PHP_IMAGE) bash tests/apache.sh

check-ci:      ## Run actionlint over .github/workflows (needs Docker; CI's workflows job)
	docker run --rm --network none --user "$$(id -u):$$(id -g)" -v "$(CURDIR):/repo:ro" -w /repo $(ACTIONLINT_IMAGE) -color

# A green run on a clean tree stamps the HEAD it started on; scripts/pre-push.sh then skips the gate for that commit.
CLEAN_HEAD = [ -n "$$(git status --porcelain 2>&1)" ] || git rev-parse HEAD
START_HEAD := $(shell $(CLEAN_HEAD))
check: lint stan smoke check-docs  ## Run the full quality gate (lint + PHPStan + smoke + docs)
	@[ -z "$(START_HEAD)" ] || [ "$(START_HEAD)" != "$$($(CLEAN_HEAD))" ] || echo "$(START_HEAD)" > "$$(git rev-parse --git-path check-stamp)"

DOCS := AGENTS.md README.md
HANDBOOK ?= $(HOME)/r/handbook

check-docs:    ## Check the docs' prose caps (needs a handbook clone at HANDBOOK; CI skips it)
	@if [ -x "$(HANDBOOK)/plugin/scripts/check-docs.sh" ]; then \
	  "$(HANDBOOK)/plugin/scripts/check-docs.sh" $(DOCS); \
	else echo "check-docs: no handbook clone at $(HANDBOOK); skipped"; fi

.PHONY: hooks

# --git-path resolves core.hooksPath and a linked worktree's shared hooks dir. Run it from the
# main checkout: the link is absolute, and a removed worktree would leave it dangling.
hooks:         ## Install the pre-push hook; refuses to replace a foreign one
	@hook="$$(git rev-parse --path-format=absolute --git-path hooks)/pre-push"; \
	src="$$(git rev-parse --show-toplevel)/scripts/pre-push.sh"; \
	case "$$(readlink "$$hook")" in \
	  */scripts/pre-push.sh) if [ -e "$$hook" ]; then \
	       echo "hooks: $$hook already links to $$(readlink "$$hook")"; \
	     else \
	       ln -sfn "$$src" "$$hook" && echo "hooks: $$hook dangled; now -> $$src"; \
	     fi ;; \
	  *) if [ -e "$$hook" ] || [ -L "$$hook" ]; then \
	       echo "hooks: $$hook is not ours; move it aside first" >&2; exit 1; \
	     fi; \
	     mkdir -p "$$(dirname "$$hook")" && ln -s "$$src" "$$hook" && echo "hooks: $$hook -> $$src" ;; \
	esac

# ── Performance Audit (local-only, not CI) ──

.PHONY: lighthouse

lighthouse:    ## Run a local Lighthouse audit (perf/a11y/SEO) against / and /cv — reports in tmp/lighthouse/; CHROME_PATH overrides the browser
	mkdir -p tmp/lighthouse
	HOST=127.0.0.1; PORT="$${LIGHTHOUSE_PORT:-8098}"; \
	php -S "$$HOST:$$PORT" -t public router.php >tmp/lighthouse/server.log 2>&1 & \
	SERVER_PID=$$!; \
	trap 'kill $$SERVER_PID 2>/dev/null || true' EXIT INT TERM; \
	READY=0; \
	for i in $$(seq 1 50); do \
		if grep -q " started$$" tmp/lighthouse/server.log; then READY=1; break; fi; \
		sleep 0.2; \
	done; \
	if [ "$$READY" -ne 1 ]; then echo "lighthouse: dev server did not start on http://$$HOST:$$PORT" >&2; exit 1; fi; \
	FAILED=0; \
	for ENTRY in "/=home" "/cv=cv"; do \
		ROUTE="$${ENTRY%%=*}"; NAME="$${ENTRY##*=}"; \
		echo "==> lighthouse $$ROUTE"; \
		npx --yes lighthouse "http://$$HOST:$$PORT$$ROUTE" \
			--output html --output json \
			--output-path "tmp/lighthouse/$$NAME" \
			--chrome-flags="--headless=new --no-sandbox" \
			--quiet || FAILED=1; \
	done; \
	exit $$FAILED

# ── Utilities ──

.PHONY: help

help:          ## Show this help
	@grep -hE '^[a-zA-Z_-]+:.*##' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*## "} {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}'

.DEFAULT_GOAL := help
