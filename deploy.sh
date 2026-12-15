set -eu
set -o pipefail
echo "Deploy script started"
cd /usr/share/nginx/html/material_dashboard_pro_laravel/ # go to project repository on the server
git fetch --all
php8.4 artisan down
git reset --hard origin/demo
php8.4 /usr/local/bin/composer install --no-interaction #install php part
php8.4 artisan migrate:fresh --seed
php8.4 artisan optimize:clear
php8.4 artisan view:clear
php8.4 artisan route:clear
php8.4 artisan config:clear
php8.4 artisan view:cache
php8.4 artisan route:cache
chown -R www-data:www-data /usr/share/nginx/html/material_dashboard_pro_laravel/ #change here too project repository
php8.4 artisan up
source ~/.nvm/nvm.sh
npm install
npm run prod
echo "Deploy script finished execution"
