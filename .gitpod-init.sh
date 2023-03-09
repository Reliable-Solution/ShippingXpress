mysql -u root -e "create database globalship"
cp .env.example .env
sed -i "s|APP_URL=http://localhost|APP_URL=|g" .env
sed -i "s|APP_URL=|APP_URL=${GITPOD_WORKSPACE_URL}|g" .env
sed -i "s|APP_URL=https://|APP_URL=https://8000-|g" .env
sed -i "s|DB_DATABASE=laravel|DB_DATABASE=globalship|g" .env
composer install
npm i
npm install -g vite
vite build
php artisan key:generate
