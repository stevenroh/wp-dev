#!/bin/bash

# Usage: ./update-wp-env-plugins.sh [path/to/.wp-env.json]
# Defaults to .wp-env.json in the current directory

WP_ENV_FILE="${1:-.wp-env.json}"

if [ ! -f "$WP_ENV_FILE" ]; then
  echo "Error: $WP_ENV_FILE not found."
  exit 1
fi

if ! command -v jq &> /dev/null; then
  echo "Error: jq is required. Install it with: brew install jq  (or apt install jq)"
  exit 1
fi

echo ""
echo "Reading plugins from: $WP_ENV_FILE"
echo ""
printf "%-45s | %-10s | %-10s | %s\n" "Plugin" "Current" "Latest" "Status"
printf "%-45s-+-%-10s-+-%-10s-+-%s\n" "---------------------------------------------" "----------" "----------" "-------"

updated=false
tmp_file=$(mktemp)
cp "$WP_ENV_FILE" "$tmp_file"

# Extract only pinned plugin URLs from wp-env.json
mapfile -t plugin_urls < <(jq -r '.plugins[]? | select(startswith("https://downloads.wordpress.org/plugin/"))' "$WP_ENV_FILE")

for url in "${plugin_urls[@]}"; do
  # Extract slug and current version from URL
  # e.g. https://downloads.wordpress.org/plugin/safe-svg.2.4.0.zip
  filename=$(basename "$url" .zip)                          # safe-svg.2.4.0
  current=$(echo "$filename" | grep -oP '(?<=\.)[0-9][0-9.]*$')  # 2.4.0
  slug="${filename%.$current}"                              # safe-svg

  # Fetch latest version from WordPress.org API
  api_response=$(curl -sf "https://api.wordpress.org/plugins/info/1.0/${slug}.json")

  if [ -z "$api_response" ] || echo "$api_response" | grep -q '"error"'; then
    printf "%-45s | %-10s | %-10s | %s\n" "$slug" "$current" "N/A" "⚠ Not found on wp.org"
    continue
  fi

  latest=$(echo "$api_response" | grep -oP '"version":"\K[^"]+' | head -1)

  if [ -z "$latest" ]; then
    printf "%-45s | %-10s | %-10s | %s\n" "$slug" "$current" "?" "✗ Could not parse version"
    continue
  fi

  if [ "$current" = "$latest" ]; then
    printf "%-45s | %-10s | %-10s | %s\n" "$slug" "$current" "$latest" "✓ Up to date"
  else
    printf "%-45s | %-10s | %-10s | %s\n" "$slug" "$current" "$latest" "↑ Updating"
    new_url="https://downloads.wordpress.org/plugin/${slug}.${latest}.zip"
    # Replace old URL with new URL in the temp file
    sed -i "s|${url}|${new_url}|g" "$tmp_file"
    updated=true
  fi
done

echo ""

if [ "$updated" = true ]; then
  mv "$tmp_file" "$WP_ENV_FILE"
  echo "✅ .wp-env.json updated."
else
  rm "$tmp_file"
  echo "✅ All plugins are up to date. No changes made."
fi

echo ""