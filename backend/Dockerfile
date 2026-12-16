# Backend Laravel dijalankan dengan FrankenPHP (app server berbasis Caddy),
# menggantikan "php artisan serve".
# Versi image dikunci sampai tingkat patch dan memakai varian alpine yang kecil.
FROM dunglas/frankenphp:1.14.1-php8.3-alpine

# Paket sistem yang sudah memiliki perbaikan di repositori Alpine namun
# belum ikut terbangun ke dalam image dasar dinaikkan di sini. Langkah ini
# berjalan sebagai root saat membangun, sedangkan container yang berjalan
# tetap memakai pengguna biasa sesuai baris USER di bagian akhir.
RUN apk --no-cache upgrade

# Ekstensi PHP yang dibutuhkan Laravel & MySQL
RUN install-php-extensions pdo_mysql mbstring zip bcmath

# Composer diambil dari image resmi, versinya juga dikunci sampai patch
COPY --from=composer:2.11.4 /usr/bin/composer /usr/bin/composer

# Pengguna biasa yang nantinya menjalankan aplikasi.
# Dibuat lebih dulu agar berkas bisa langsung disalin atas namanya.
RUN addgroup -g 10001 -S spira \
 && adduser -u 10001 -S spira -G spira

WORKDIR /app

# --- Lapisan cache dependensi ---
# composer.json & composer.lock disalin dan dipasang SEBELUM kode aplikasi
COPY --chown=spira:spira composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# --- Lapisan kode aplikasi ---
COPY --chown=spira:spira . .
RUN composer dump-autoload --optimize

# Konfigurasi server dan skrip entrypoint
COPY docker/Caddyfile /etc/frankenphp/Caddyfile
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Caddy menyimpan data dan konfigurasinya pada dua folder ini.
# Keduanya ditetapkan secara eksplisit agar kepemilikannya bisa diatur.
ENV XDG_DATA_HOME=/data \
    XDG_CONFIG_HOME=/config

# Folder yang harus dapat ditulis saat aplikasi berjalan.
# Kepemilikannya diserahkan ke pengguna biasa, BUKAN dengan menghapus USER.
RUN mkdir -p /app/storage/framework/cache \
             /app/storage/framework/sessions \
             /app/storage/framework/views \
             /app/storage/logs \
             /app/bootstrap/cache \
             /data /config \
 && chown -R spira:spira /app/storage /app/bootstrap/cache /data /config

# FrankenPHP (Caddy) mendengarkan pada port 8000.
# Port di atas 1024 sehingga tidak memerlukan hak root.
ENV SERVER_NAME=:8000
EXPOSE 8000

# Mulai titik ini container berjalan sebagai pengguna biasa.
USER spira

ENTRYPOINT ["entrypoint.sh"]
