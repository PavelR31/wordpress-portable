#!/usr/bin/env bash
set -euo pipefail

DOCROOT="/var/www/html"
: "${WP_VERSION:=6.8.2}"

# Wait for DB
php -r '
$host = getenv("WORDPRESS_DB_HOST") ?: "db:3306";
list($h,$p) = array_pad(explode(":", $host, 2), 2, 3306);
$start = time();
do {
  $c = @fsockopen($h, (int)$p, $e, $s, 2.0);
  if ($c) { fclose($c); exit(0); }
  usleep(200000);
} while (time() - $start < 60);
fwrite(STDERR, "Database not reachable\n");
exit(1);
'

# Download WordPress if not present
if [ ! -f "${DOCROOT}/wp-includes/version.php" ]; then
  echo "Downloading WordPress ${WP_VERSION}..."
  wp core download --version="${WP_VERSION}" --path="${DOCROOT}" --allow-root
fi

# Create wp-config.php if not present
if [ ! -f "${DOCROOT}/wp-config.php" ]; then
  echo "Generating wp-config.php..."
  wp config create \
    --path="${DOCROOT}" \
    --dbname="${WORDPRESS_DB_NAME}" \
    --dbuser="${WORDPRESS_DB_USER}" \
    --dbpass="${WORDPRESS_DB_PASSWORD}" \
    --dbhost="${WORDPRESS_DB_HOST}" \
    --skip-check \
    --allow-root

  if [ -n "${WORDPRESS_CONFIG_EXTRA:-}" ]; then
    printf "\n/* Extra config */\n%s\n" "${WORDPRESS_CONFIG_EXTRA}" >> "${DOCROOT}/wp-config.php"
  fi
fi

exec "$@"
