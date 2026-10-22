#!/bin/bash
# Portfolio dev server — يستخدم custom-php.ini لرفع حد الـ upload إلى 64M
# الاستخدام: bash serve.sh
cd "$(dirname "$0")"
echo "🚀 Starting Laravel dev server (upload limit: 64M)..."
php -c "custom-php.ini" artisan serve --host=127.0.0.1 --port=8000
