# applikasi Point Of Sale laravel 12 & filamen

## installasi & setup

stacknya menggunakan laradock

### laradock

```bash
# install laradock
cd ~/workspace/ && git clone https://github.com/laradock/laradock

# jalankan laradock
cd ~/workspace/laradock/
docker compose up workspace nginx postgresql -d

# masuk workspace
docker compose exec workspace bash

# install laravel
cd /var/www/
compose create-project laravel/laravel POS-APP --prefer-dist
```

### laravel config after installed

laravel sudah terinstall dengan database default menggunakan sqlite,
tapi belum bisa kita ubah dengan code editor karena masalah permission,
dan belum bisa diakses menggunakan custom domain

```bash
# change permission, agar kita bisa menggunakan editor
cd ~/workspace/
sudo chown -R $(id -u):$(id -g) POS-APP

# test
touch ~/workspace/POS-APP/readme.md
```

sekarang kita buat config agar menggunakan custom domain

```bash
# ubah bagian /etc/hosts
sudo nano /etc/hosts

# tambahkan dan simpan
127.0.0.1   pos-app.gw

# tambahkan config nginx
cd ~/workspace/laradock/nginx/sites
cp default.conf pos-app.gw.conf
```

cari value

```conf
listen 80 default_server;
# menjadi
listen 80;

server_name localhost;
root /var/www/public;
# menjadi
server_name pos-app.gw;
root /var/www/POS_APP/public;
```

lalu restart service nginx

```bash
cd ~/workspace/laradock
docker compose down nginx
docker compose up -d nginx
```

lalu check browser menggunakan url http://pos-app.gw

ubah database ke postgresql

```bash
cd ~/workspace/POS-APP/
code .env
```

ubah key menjadi

```conf
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=pos_db
DB_USERNAME=default
DB_PASSWORD=secret
```

buat database baru, bisa dengan menggunakan adminer

```bash
# up adminer
cd ~/workspace/laradock
docker compose up -d adminer
```

lalu buka url `http://localhost:8081`, buat sebuah database baru bernama `pos_db`

```bash
# lakukan migrasi ke database baru
cd ~/workspace/laradock
docker compose exec workspace bash
cd /var/www/POS-APP
php artisan migrate:fresh
```

lalu buka lagi url `http://localhost:8081`, lihat table yang terbentuk pada database `pos_db`

## install filamen

laravel dan database sudah siap, sekarang install filamen

```bash
composer require filament/filament:"^3.3" -W

# panel dashboard
php artisan filament:install --panels

# buat user login
php artisan make:filament-user

```

login ke http://pos-app.gw/admin/login masukan user yg kita register barusan

## buat module pelanggan

```bash
# buat model Pelanggan dan miggration
php artisan make:model Pelanggan -m
```

##

...
...

## filament-resource

```bash
php artisan make:filament-resource Pelanggan

```

## pengaturan bahasa

ubah pada file .env

```env
APP_LOCAL=id
APP_FALLBACK_LOCALE=id
APP_FALLBACK_LOCALE=id_ID
```

berikan command

```bash
php artisan vendor:publish --tag=filament-panels-translations
```

## ubah label

app/Filament/Resources/PelangganResource.php

```php
public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')->required()->minLength(3),
                Forms\Components\TextInput::make('no_hp')->label('Nomor Handphone')->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('alamat'),
            ]);
    }

```

## searchable table

```php
 public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')->searchable(),
                Tables\Columns\TextColumn::make('no_hp')->label('Nomor Handpone')->searchable(),
                Tables\Columns\TextColumn::make('alamat'),
            ])

```

## ubah pack language laravel

```bash
composer require --dev laravel-lang/common
php artisan lang:update
```

## mempercepat filament

```php
# enable extension opcache
```

## plugin edit profile filament

https://filamentphp.com/plugins?search=edit+prof

```bash
composer require joaopaulolndev/filament-edit-profile
```

## add role

```bash
php artisan make:migration add_role_to_users --table=users

# buka file add_role_to_users

php artisan migrate

php artisan make:filament-resource User

# buka file UserResource


```

## policy

```bash
php artisan make:policy UserPolicy --model=User
```

## suppliers

```bash
php artisan make:model Supplier -m
```

create filement resource

```bash
php artisan make:filament-resource Supplier
```

## pembelian

```bash
php artisan make:model Pembelian -m
php artisan make:modal PembelianItem -m
```

## migration

```bash
php artisan db:table
php artisan db:table Pembelian
php artisan migrate status
php artisan migrate:rollback --step=2
```

## table widgets

```bash
php artisan make:filament-widget PembelianItemWidget --table
...
> PembelianItemResource
```
