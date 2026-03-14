#!/bin/bash

# Actualiza repositorios
sudo apt update

# Instala software-properties-common (para gestionar repositorios)
sudo apt install -y software-properties-common

# Añade el PPA de Ondřej Surý para versiones actualizadas de PHP
sudo add-apt-repository -y ppa:ondrej/php
sudo apt update

# Instala PHP 8.2 CLI, Apache y la extensión GD para PHP 8.2
sudo apt install -y php8.2 php8.2-cli php8.2-gd libapache2-mod-php8.2 apache2

# Habilita el módulo PHP 8.2 en Apache (por si no está habilitado)
sudo a2dismod php*   # deshabilita otras versiones para evitar conflictos
sudo a2enmod php8.2

# Reinicia Apache para aplicar cambios
sudo systemctl restart apache2

# Verifica que PHP está funcionando
php -v

# Muestra la versión y si la extensión GD está activa
php -r "echo extension_loaded('gd') ? 'GD está activo' : 'GD NO está activo'; echo PHP_EOL;"
