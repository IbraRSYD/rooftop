FROM php:8.2-cli

# Install ekstensi SQLite jika belum aktif
RUN apt-get update && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

WORKDIR /app
COPY . /app

# Pastikan folder storage bisa ditulis untuk database SQLite
RUN chmod -R 775 /app/storage

EXPOSE 10000

CMD ["php", "-S", "0.0.0.0:10000", "router.php"]