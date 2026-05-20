# Sistema de Tickets UTIC

Guía para clonar, instalar y ejecutar el sistema en una computadora local.

---

## Requisitos

Antes de ejecutar el proyecto, instalar:

- Git
- PHP
- Composer
- Node.js y npm
- XAMPP
- Docker Desktop

También se debe iniciar:

- Apache desde XAMPP
- MySQL desde XAMPP
- Docker para Centrifugo

---

# Instalación dependencias de laravel
composer install

# Instalación dependencias de Node 
npm install
npm run build
# crear archivo .env
copy .env.copy .env  o  cp .env.copy .env

ejecutamos clave
php artisan key:generate

# Ejecutar el programa 
Para levantar correctamente el sistema se deben iniciar XAMPP, Docker, Laravel y Vite.

---

# base de datos
esta en database/backups 
de ahi lo importas en tu phpmyadmin 

# 1. Iniciar XAMPP

Abrir XAMPP y activar:

```text
Apache
MySQL

http://127.0.0.1/phpmyadmin 
con base de datos llamado utic_tickets

# inciar docker
docker start centrifugo-utic

verificamos que docker este en funcionando 
http://127.0.0.1:8001

## levantamos vite en la terminal 
npm run dev

levantamos laravel en una segunda terminal
php artisan serve

disponible en el puerto 
http://127.0.0.1:8000

