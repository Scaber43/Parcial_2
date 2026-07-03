#!/bin/bash
echo "Generando secretos seguros..."
mkdir -p docker/secrets

# APP_KEY
php artisan key:generate --show > docker/secrets/app_key.txt
echo "APP_KEY generada"

# DB_PASSWORD aleatoria
openssl rand -base64 32 > docker/secrets/db_password.txt
echo "DB_PASSWORD generada"

# MAIL_PASSWORD aleatoria
openssl rand -base64 24 > docker/secrets/mail_password.txt
echo "MAIL_PASSWORD generada"

# API_KEY aleatoria
openssl rand -hex 32 > docker/secrets/api_key.txt
echo "API_KEY generada"

echo "Secretos generados en docker/secrets/"
cat docker/secrets/db_password.txt
