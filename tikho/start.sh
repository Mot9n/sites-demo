#!/usr/bin/env bash
# Запуск сайта локально: ./start.sh
cd "$(dirname "$0")" || exit 1

if ! command -v php >/dev/null 2>&1; then
  echo "PHP не найден. Установите PHP 8: brew install php | sudo apt install php"
  exit 1
fi

URL="http://localhost:8098/"
echo "Сайт: $URL  (Ctrl+C — остановить)"
( sleep 1; command -v open >/dev/null && open "$URL" || command -v xdg-open >/dev/null && xdg-open "$URL" ) >/dev/null 2>&1 &
php -S localhost:8098 -t .
