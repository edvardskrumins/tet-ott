# Local Development Setup

## Quick Start

The `composer.json` uses VCS repositories by default (production-ready). For local development, override with path repositories:

```bash
# Override repositories for local development (doesn't modify composer.json)
composer config repositories.helper-module path ../helper-module
composer config repositories.content-module path ../content-module
composer config repositories.analytics-module path ../analytics-module

# Install dependencies
composer install
```

## Why This Approach?

- ✅ **Single composer.json** - One file, production-ready
- ✅ **Fast local development** - Path repositories for instant feedback
- ✅ **No file switching** - Override via `composer config` (doesn't modify the file)
- ✅ **CI/CD ready** - Uses VCS repositories automatically
- ✅ **Team-friendly** - Each developer can choose their workflow

## How It Works

The `composer config` command modifies `composer.json` in memory and stores overrides in a separate config file. The committed `composer.json` remains unchanged.

## Resetting to VCS Repositories

To reset back to VCS repositories:

```bash
composer config --unset repositories.helper-module
composer config --unset repositories.content-module
composer config --unset repositories.analytics-module

composer update
```

## CI/CD

In CI/CD pipelines, the default VCS repositories are used automatically - no configuration needed!

