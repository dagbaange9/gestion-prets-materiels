#!/bin/bash
set -e

# Générer la clé d'application si absente
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Attendre que MySQL accepte les connexions (test de connexion brute, pas migrate:status)
echo "Attente de la base de données..."
until php -r "
try {
    new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));
    exit(0);
} catch (Exception \$e) {
    exit(1);
}
"; do
    echo "MySQL n'est pas encore prêt, nouvelle tentative dans 2s..."
    sleep 2
done

echo "Base de données accessible, lancement des migrations..."

# Migrations + seed automatiques
php artisan migrate:fresh --seed --force

# Cache config/routes/views pour la prod
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Lancer PHP-FPM en arrière-plan et Nginx au premier plan
php-fpm -D
nginx -g "daemon off;"