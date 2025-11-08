# Backend API Setup

This backend API is built with **Laravel Passport**. Follow the instructions below to set up and run the application.

## Installation

1. **Install dependencies**

```bash
first run
composer install
php artisan install:api --passport
php artisan passport:keys

or run to Create a new personal access client

php artisan passport:client --personal

to migrate the database  run
php artisan migarte

run test create task api
php artisan test --filter=TaskTest


the postman collection is the root  of  the document
Afrifounder.postman_collection.json

```
