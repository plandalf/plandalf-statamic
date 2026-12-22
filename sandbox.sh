#!/bin/sh
set -eu
cd "$(dirname "$0")/.sandbox"
case "${1:-6}" in
  5) cd v5; port=${PD_PORT_5:-18765} ;;
  6) port=${PD_PORT_6:-8766} ;;
  *) echo 'Usage: ./sandbox.sh 5|6'; exit 1 ;;
esac
cd public
exec php -S "127.0.0.1:$port" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
