#!/usr/bin/env bash
# Runs after `wp-env start` (host-side; invoked via .wp-env.json lifecycleScripts.afterStart).
# Switches the site locale to French.

set -e

echo "[after-start] Installing French language pack…"
wp-env run cli wp language core install fr_FR

echo "[after-start] Switching site language to fr_FR…"
wp-env run cli wp site switch-language fr_FR

echo "[after-start] Done: site locale is now fr_FR."