# Panduan Deploy RapidTech ke VPS (Ubuntu + Nginx + MySQL)

Repo deploy (fork): `https://github.com/NaufallJPEG/RapidTechMrq-Laravel.git`
Repo asli: `https://github.com/FiiAkira/RapidTechMrq-Laravel.git`
Target: **VPS Ubuntu 22.04/24.04**, web server **Nginx**, PHP **8.3+**, database **MySQL/MariaDB**.

> File `api/index.php`, `vercel.json`, dan `.vercelignore` hanya untuk Vercel. Di VPS tidak dipakai, biarkan saja.
> Jangan pernah commit file `.env`.

---

## 0. Yang sudah disiapkan di komputer ini

| Item | Nilai |
| --- | --- |
| Lokasi repo | `C:\Users\ROG G14\Documents\Rapidtech\RapidTechMrq-Laravel` |
| URL lokal | http://127.0.0.1:8000 |
| Login admin | `admin@rapidtech.test` / `RapidTech123!` |
| Database lokal | SQLite (`database/database.sqlite`) |

Jalankan lokal kapan saja:

```powershell
php artisan serve
```

Ganti password admin sebelum online:

```powershell
php artisan admin:buat
```

---

## 1. Persiapan

- VPS minimal **1 vCPU / 1–2 GB RAM**, Ubuntu 22.04 atau 24.04.
- Domain (mis. `rapidtech.com`) dengan **A record** diarahkan ke IP VPS.
- Akses SSH: `ssh user@IP_VPS`.

Semua perintah di bawah dijalankan **di VPS**, bukan di Windows.

---

## 2. Install Nginx, PHP 8.3, MySQL, Composer

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx git unzip curl ufw

# PHP 8.3 dari PPA Ondrej (wajib, Ubuntu 22.04 defaultnya PHP 8.1)
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y \
  php8.3-fpm php8.3-cli php8.3-common php8.3-mbstring php8.3-xml \
  php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath php8.3-mysql php8.3-intl

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer -V

# MySQL
sudo apt install -y mysql-server
sudo systemctl enable --now nginx mysql php8.3-fpm
```

Cek versi:

```bash
php -v
php -m | grep -E 'gd|pdo_mysql|mbstring|zip|bcmath'
```

> `php8.3-gd` penting untuk kompresi foto bukti bayar & galeri.

---

## 3. Buat database & user MySQL

```bash
sudo mysql
```

Di dalam prompt MySQL (ganti `PASSWORD_KUAT`):

```sql
CREATE DATABASE rapidtech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'rapidtech'@'localhost' IDENTIFIED BY 'PASSWORD_KUAT';
GRANT ALL PRIVILEGES ON rapidtech.* TO 'rapidtech'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 4. Ambil kode & install dependency

```bash
sudo mkdir -p /var/www
cd /var/www
sudo git clone https://github.com/NaufallJPEG/RapidTechMrq-Laravel.git rapidtech
sudo chown -R "$USER":www-data /var/www/rapidtech
cd /var/www/rapidtech

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
cp .env.production.example .env
nano .env
```

Isi `.env` yang wajib diganti:

```dotenv
APP_URL=https://domain-anda.com
DB_DATABASE=rapidtech
DB_USERNAME=rapidtech
DB_PASSWORD=PASSWORD_KUAT
```

Lalu:

```bash
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan admin:buat       # buat akun admin, ikuti pertanyaannya
```

Atur permission:

```bash
sudo chown -R "$USER":www-data /var/www/rapidtech
sudo find /var/www/rapidtech -type d -exec chmod 755 {} \;
sudo find /var/www/rapidtech -type f -exec chmod 644 {} \;
sudo chmod -R ug+rwX /var/www/rapidtech/storage /var/www/rapidtech/bootstrap/cache
```

---

## 5. Konfigurasi Nginx

```bash
sudo cp /var/www/rapidtech/deploy/nginx-rapidtech.conf /etc/nginx/sites-available/rapidtech
sudo nano /etc/nginx/sites-available/rapidtech
```

Sesuaikan:

- `server_name domain-anda.com www.domain-anda.com;`
- `root /var/www/rapidtech/public;`
- `fastcgi_pass unix:/run/php/php8.3-fpm.sock;` (cek dengan `ls /run/php/`)

Aktifkan:

```bash
sudo ln -s /etc/nginx/sites-available/rapidtech /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx
```

Buka `http://domain-anda.com` — website harus muncul. Admin di `/admin/login`.

---

## 6. HTTPS (Let's Encrypt)

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domain-anda.com -d www.domain-anda.com
```

Pilih opsi redirect HTTP → HTTPS. Perpanjangan otomatis sudah aktif (systemd timer).

---

## 7. Firewall

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
sudo ufw status
```

---

## 8. Optimasi production

```bash
cd /var/www/rapidtech
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Setelah mengubah `.env` di server, **selalu** jalankan:

```bash
php artisan optimize:clear && php artisan config:cache
```

---

## 9. Update / deploy ulang

Setiap ada perubahan di GitHub:

```bash
cd /var/www/rapidtech
bash deploy/deploy.sh
```

Script akan: maintenance mode → `git pull` → `composer install` → migrasi → cache → permission → reload PHP-FPM.

Kalau ada perubahan CSS/JS dan ingin build di server (butuh Node 22):

```bash
# install Node 22 sekali saja
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt install -y nodejs

BUILD_ASSETS=1 bash deploy/deploy.sh
```

Alternatif tanpa Node di server: jalankan `npm run build` di komputer lokal, lalu upload folder `public/build` ke server. Repo ini sudah menyertakan `public/build`, jadi build hanya perlu jika aset diubah.

---

## 10. Cron (opsional tapi disarankan)

Scheduler Laravel (kalau nanti ada task terjadwal):

```bash
sudo crontab -u www-data -e
```

```cron
* * * * * cd /var/www/rapidtech && php artisan schedule:run >> /dev/null 2>&1
```

Backup database harian jam 02:00 (ganti password):

```bash
sudo mkdir -p /var/backups/rapidtech
sudo crontab -e
```

```cron
0 2 * * * mysqldump -u rapidtech -p'PASSWORD_KUAT' rapidtech | gzip > /var/backups/rapidtech/rapidtech-$(date +\%F).sql.gz
```

---

## 11. Queue worker (opsional)

Aplikasi saat ini tidak memakai job antrian, jadi **tidak wajib**. Kalau nanti dipakai:

```bash
sudo cp /var/www/rapidtech/deploy/rapidtech-queue.service /etc/systemd/system/
sudo systemctl daemon-reload
sudo systemctl enable --now rapidtech-queue
```

---

## 12. Troubleshooting

| Gejala | Solusi |
| --- | --- |
| **500 Server Error** | `tail -n 100 storage/logs/laravel.log`; biasanya `.env`/`APP_KEY` kosong atau permission `storage`/`bootstrap/cache` salah. |
| **502 Bad Gateway** | Socket PHP beda versi. Cek `ls /run/php/` lalu samakan `fastcgi_pass` di Nginx, reload Nginx. |
| **Halaman putih / 404 semua** | `root` Nginx harus `.../public`, bukan folder project. |
| **CSS/JS 404** | Pastikan `public/build/manifest.json` ada. Kalau tidak, build ulang atau upload `public/build`. |
| **Upload foto gagal (>2 MB)** | Naikkan `client_max_body_size 12M;` di Nginx dan `upload_max_filesize`/`post_max_size` di `/etc/php/8.3/fpm/php.ini`, lalu restart PHP-FPM. |
| **Access denied MySQL** | Cek user/host `'rapidtech'@'localhost'`, password di `.env`, lalu `php artisan config:clear`. |
| **Perubahan `.env` tidak terbaca** | `php artisan optimize:clear && php artisan config:cache`. |
| **Foto bukti bayar tidak tampil** | `php artisan storage:link` lalu cek permission `storage/app`. |

Zona waktu aplikasi sudah diset `Asia/Jayapura` (WIT) di `config/app.php`.

---

## 13. Struktur file deploy

```
.env.production.example          # template .env untuk produksi
deploy/nginx-rapidtech.conf      # konfigurasi Nginx
deploy/deploy.sh                 # script update/deploy
deploy/rapidtech-queue.service   # opsional: queue worker
```

File-file ini tidak mengubah aplikasi; aman di-commit ke repo.
