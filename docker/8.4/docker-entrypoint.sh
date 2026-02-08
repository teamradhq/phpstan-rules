#!/bin/bash
echo "Entry point"

echo "Installing npm dependencies..."
cd /var/www/html
pnpm install --force

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
