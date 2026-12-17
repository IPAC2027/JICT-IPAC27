# Development targets. Run "make" to list them.

PHP  ?= php
HOST ?= localhost
PORT ?= 8000

.DEFAULT_GOAL := help
.PHONY: help serve secrets abstracts vote-data

help: ## List the available targets
	@awk -F ':.*## ' '/^[a-z][a-z-]*:.*## / { printf "  %-12s %s\n", $$1, $$2 }' $(MAKEFILE_LIST)

# router.php blocks data/, tmp/, logs/ and hidden files, as .htaccess does on Apache.
# With another HOST or PORT, change root_url and the OAuth redirect_uri to match.
serve: secrets ## Start the local dev server (HOST=localhost PORT=8000), Ctrl+C to stop
	$(PHP) -S $(HOST):$(PORT) router.php

# The importers read their configuration by the name of the current directory.
abstracts: secrets ## Pull the abstracts, persons and affiliations from Indico into data/
	cd indico_importer && $(PHP) -d log_errors=0 make.php -refresh

# The vote page reads the abstracts live: it only needs these two files.
vote-data: secrets ## Prepare the question and track files of the SPC vote page in data/
	cd SPC_tools && $(PHP) -d log_errors=0 make.php

secrets:
	@test -f conference-secrets.php || { echo "conference-secrets.php is missing: copy conference-secrets-template.php and fill it in"; exit 1; }
