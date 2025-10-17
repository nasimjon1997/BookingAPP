# 🎯 Booking App - Система бронирования услуг

Простое веб-приложение для бронирования услуг на Laravel + Vue.js + Inertia.js

## 🚀 Быстрый запуск

### 1. Клонирование и настройка
```bash
git clone https://github.com/nasimjon1997/BookingAPP
cd booking-app
git checkout dev
composer install
npm install
npm run build
cp .env.example .env
php artisan serve
```


### 2. Настройка базы данных
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=booking_app
DB_USERNAME=root
DB_PASSWORD=

Создайте базу данных:
mysql -u root -p -e "CREATE DATABASE booking_app;"

Запуск миграций и сидов:
php artisan migrate --seed
```

### 3. Запуск приложения
```bash
npm run build
cp .env.example .env
php artisan serve
```