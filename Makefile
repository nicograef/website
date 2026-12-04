# Makefile — nicograef.com (vanilla PHP, no build step)
# Run `make help` for the full list.

# ── Local Development ──

.PHONY: dev

dev:           ## Start the PHP dev server on :8080
	php -S 0.0.0.0:8080 -t public router.php

# ── Code Quality (CI runs `make check`) ──

PHPSTAN_VERSION := 2.1.17
PHPSTAN := tmp/phpstan-$(PHPSTAN_VERSION).phar
PHP_IMAGE := php:8.3-cli@sha256:a59cecda6bd7ba9b117d3f1047963fdd6e04f8a87012401831ef3caf44324f9a

# Production runs PHP 8.3; without a local php the gate runs in the official image.
PHP_IN_DOCKER ?= $(if $(shell command -v php),0,1)
ifeq ($(PHP_IN_DOCKER),1)
PHP_RUN := docker run --rm --user "$$(id -u):$$(id -g)" -v "$(CURDIR):/app" -w /app $(PHP_IMAGE)
endif

ACTIONLINT_IMAGE := rhysd/actionlint:1.7.12@sha256:b1934ee5f1c509618f2508e6eb47ee0d3520686341fec936f3b79331f9315667

.PHONY: lint stan smoke docs check check-ci

lint:          ## Syntax-lint all user PHP files (local PHP or php:8.3-cli)
	$(PHP_RUN) sh -c "find public router.php -name '*.php' -not -path 'public/vendor/*' -print0 \
		| xargs -0 -n1 -P4 php -l"

$(PHPSTAN):
	mkdir -p $(@D)
	curl -fsSL -o $@.part https://github.com/phpstan/phpstan/releases/download/$(PHPSTAN_VERSION)/phpstan.phar
	mv $@.part $@

stan: $(PHPSTAN)  ## Run PHPStan static analysis
	$(PHP_RUN) php $(PHPSTAN) analyse --no-progress --memory-limit=1G

smoke:         ## Boot the dev server and smoke-test every pretty-URL route
	$(PHP_RUN) bash tests/smoke.sh

check-ci:      ## Run actionlint over .github/workflows (needs Docker; CI's workflows job)
	docker run --rm --network none --user "$$(id -u):$$(id -g)" -v "$(CURDIR):/repo:ro" -w /repo $(ACTIONLINT_IMAGE) -color

check: lint stan smoke docs  ## Run the full quality gate (lint + PHPStan + smoke + docs)

# Site content in public/content/ is German prose, not docs, so the scan names its files.
DOCS := AGENTS.md README.md UBIQUITOUS_LANGUAGE.md $(wildcard .claude/skills/write-article/*.md)
HANDBOOK ?= $(HOME)/r/handbook

docs:          ## Check the docs' prose caps (needs a handbook clone at HANDBOOK; CI skips it)
	@if [ -x "$(HANDBOOK)/plugin/scripts/check-docs.sh" ]; then \
	  "$(HANDBOOK)/plugin/scripts/check-docs.sh" $(DOCS); \
	else echo "docs: no handbook clone at $(HANDBOOK); docs scan skipped"; fi

.PHONY: push-gate hooks

push-gate: check ## Run before every push (scripts/pre-push.sh)

# --git-path resolves core.hooksPath and a linked worktree's shared hooks dir. Run it from the
# main checkout: the link is absolute, and a removed worktree would leave it dangling.
hooks:         ## Install the pre-push hook; refuses to replace a foreign one
	@hook="$$(git rev-parse --path-format=absolute --git-path hooks)/pre-push"; \
	src="$$(git rev-parse --show-toplevel)/scripts/pre-push.sh"; \
	case "$$(readlink "$$hook")" in \
	  */scripts/pre-push.sh) echo "hooks: $$hook already links to $$(readlink "$$hook")" ;; \
	  *) if [ -e "$$hook" ] || [ -L "$$hook" ]; then \
	       echo "hooks: $$hook is not ours; move it aside first" >&2; exit 1; \
	     fi; \
	     mkdir -p "$$(dirname "$$hook")" && ln -s "$$src" "$$hook" && echo "hooks: $$hook -> $$src" ;; \
	esac

# ── Performance Audit (local-only, not CI — see AGENTS.md) ──

.PHONY: lighthouse

lighthouse:    ## Run a local Lighthouse audit (perf/a11y/SEO) against key routes — reports in tmp/lighthouse/
	mkdir -p tmp/lighthouse
	HOST=127.0.0.1; PORT="$${LIGHTHOUSE_PORT:-8098}"; \
	php -S "$$HOST:$$PORT" -t public router.php >tmp/lighthouse/server.log 2>&1 & \
	SERVER_PID=$$!; \
	trap 'kill $$SERVER_PID 2>/dev/null || true' EXIT INT TERM; \
	READY=0; \
	for i in $$(seq 1 50); do \
		if curl -s -o /dev/null "http://$$HOST:$$PORT/"; then READY=1; break; fi; \
		sleep 0.2; \
	done; \
	if [ "$$READY" -ne 1 ]; then echo "lighthouse: dev server did not start on http://$$HOST:$$PORT" >&2; exit 1; fi; \
	FAILED=0; \
	for ENTRY in "/=home" "/cv=cv" "/articles=articles" "/articles/anti-corruption-layer-erklaert=article"; do \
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
