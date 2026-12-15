# Development targets. Run "make" to list them.

PHP  ?= php
HOST ?= localhost
PORT ?= 8000

.DEFAULT_GOAL := help
.PHONY: help serve

help: ## List the available targets
	@awk -F ':.*## ' '/^[a-z][a-z-]*:.*## / { printf "  %-10s %s\n", $$1, $$2 }' $(MAKEFILE_LIST)

# router.php blocks data/, tmp/, logs/ and hidden files, as .htaccess does on Apache.
# With another HOST or PORT, change root_url and the OAuth redirect_uri to match.
serve: ## Start the local dev server (HOST=localhost PORT=8000), Ctrl+C to stop
	@test -f conference-secrets.php || { echo "conference-secrets.php is missing: copy conference-secrets-template.php and fill it in"; exit 1; }
	$(PHP) -S $(HOST):$(PORT) router.php
