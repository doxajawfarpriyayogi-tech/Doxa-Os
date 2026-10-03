# 🚀 DoxaOS — Production Live Deployment & External Services Setup Guide

> **DoxaOS (Enterprise Business Operating System)**-ஐ Localhost-லிருந்து Live Cloud VPS Server-க்கு (Ubuntu/Debian) மாற்றுவதற்கும், **Meta Ads Live Token**, **WhatsApp Cloud API**, **Supervisor Worker** மற்றும் **Crontab** அமைப்பதற்கும் முழுமையான வழிகாட்டி.

---

## 📑 பொருளடக்கம் (Table of Contents)

1. [🌐 பகுதி 1: Meta Ads Live Page Access Token & Webhook இணைப்பு](#1--பகுதி-1-meta-ads-live-page-access-token--webhook-இணைப்பு)
2. [💬 பகுதி 2: WhatsApp Business Cloud API Gateway அமைப்பு](#2--பகுதி-2-whatsapp-business-cloud-api-gateway-அமைப்பு)
3. [🖥️ பகுதி 3: Ubuntu Linux VPS சர்வரில் DoxaOS நிறுவுதல்](#3--பகுதி-3-ubuntu-linux-vps-சர்வரில்-doxaos-நிறுவுதல்)
4. [⚙️ பகுதி 4: Background Queue Worker (Supervisor Daemon)](#4--பகுதி-4-background-queue-worker-supervisor-daemon)
5. [⏰ பகுதி 5: Linux Crontab Scheduler அமைப்பு](#5--பகுதி-5-linux-crontab-scheduler-அமைப்பு)
6. [🔒 பகுதி 6: Nginx Virtual Host & SSL சான்றிதழ் (Certbot)](#6--பகுதி-6-nginx-virtual-host--ssl-சான்றிதழ்-certbot)
7. [📋 பகுதி 7: Production `.env` மாதிரி கோப்பு](#7--பகுதி-7-production-env-மாதிரி-கோப்பு)

---

## 1. 🌐 பகுதி 1: Meta Ads Live Page Access Token & Webhook இணைப்பு

Facebook மற்றும் Instagram விளம்பரங்களில் (Instant Lead Forms) இருந்து உண்மையான leads உடனடியாக வர பின்வரும் 4 படிகளைச் செய்யவும்:

### படி 1: Meta Developers போர்ட்டலில் App உருவாக்குதல்
1. [developers.facebook.com](https://developers.facebook.com/) சென்று Log in செய்யவும்.
2. **My Apps** > **Create App** கிளிக் செய்து **Business** use-case தேர்ந்தெடுக்கவும்.
3. App Name: `DoxaOS Lead Ingestion` என கொடுக்கவும்.

### படி 2: Webhook Subscribe செய்தல்
1. இடதுபுற மெனுவில் **Add Product** > **Webhooks** > **Set Up** கொடுக்கவும்.
2. Dropdown-ல் **Page** என்பதைத் தேர்ந்தெடுக்கவும்.
3. **Subscribe to this object** கிளிக் செய்து:
   - **Callback URL**: `https://your-domain.com/api/webhook/meta-leads`
   - **Verify Token**: `doxa_meta_verify_token_2026` (அல்லது உங்கள் `.env`-ல் உள்ள token).
4. **Verify and Save** கொடுக்கவும்.
5. கீழே உள்ள event பட்டியலில் **`leadgen`** என்ற event-ஐக் கண்டறிந்து **Subscribe** செய்யவும்.

### படி 3: நிரந்தர (Long-Lived) Page Access Token பெறுதல்
1. [Graph API Explorer](https://developers.facebook.com/tools/explorer/) செல்லவும்.
2. உங்கள் App மற்றும் உங்கள் Facebook Page-ஐத் தேர்ந்தெடுக்கவும்.
3. Permissions சேர்க்கவும்:
   - `leads_retrieval`
   - `pages_show_list`
   - `pages_read_engagement`
   - `pages_manage_ads`
4. **Generate Access Token** கொடுத்து Token-ஐப் பெறவும்.
5. இதை [Access Token Debugger](https://developers.facebook.com/tools/debug/accesstoken/) கருவி மூலம் **Extend Access Token** செய்து 60 நாட்கள் அல்லது Never-Expiring Token ஆக மாற்றவும்.

### படி 4: DoxaOS-ல் சேமித்தல்
- DoxaOS Admin Panel-ல் **Marketing & Ads** > **Meta Ads Integration** செல்லவும்.
- அல்லது உங்கள் `.env` கோப்பில் சேர்க்கவும்:
  ```dotenv
  META_WEBHOOK_VERIFY_TOKEN=doxa_meta_verify_token_2026
  META_PAGE_ACCESS_TOKEN="EAAxxxxxx...உங்கள்_நீண்ட_Page_Token..."
  META_APP_SECRET="உங்கள்_Meta_App_Secret..."
  META_GRAPH_VERSION=v19.0
  ```

---

## 2. 💬 பகுதி 2: WhatsApp Business Cloud API Gateway அமைப்பு

DoxaOS-ல் Tax Invoice, Payment Receipts மற்றும் Alerts வாடிக்கையாளரின் WhatsApp எண்ணிற்கு தானாக அனுப்ப `WhatsAppService` உருவாக்கப்பட்டுள்ளது.

### விருப்பம் A: Meta WhatsApp Business Cloud API (Official & Recommended)
1. [Meta for Developers](https://developers.facebook.com/) > உங்கள் App-ல் **WhatsApp** product-ஐச் சேர்க்கவும்.
2. **API Setup** பக்கத்திற்குச் செல்லவும்.
3. அங்குள்ள **Phone number ID** மற்றும் **Temporary/Permanent Access Token**-ஐ எடுக்கவும்.
4. `.env`-ல் கொடுக்கவும்:
   ```dotenv
   WHATSAPP_PROVIDER=meta_cloud
   WHATSAPP_META_PHONE_ID="109283746592817"
   WHATSAPP_META_ACCESS_TOKEN="EAAxxxxxx..."
   ```

### விருப்பம் B: UltraMsg Gateway (No Meta Approval Needed)
1. [UltraMsg.com](https://ultramsg.com/) சென்று QR Code scan செய்து உங்கள் எண்ணை இணைக்கவும்.
2. **Instance ID** மற்றும் **Token**-ஐ நகலெடுக்கவும்.
3. `.env`-ல் கொடுக்கவும்:
   ```dotenv
   WHATSAPP_PROVIDER=ultramsg
   WHATSAPP_INSTANCE_ID="instance12345"
   WHATSAPP_API_TOKEN="abcdef123456"
   ```

### விருப்பம் C: Localhost / Development (Simulator)
- எவ்வித API Key-யும் இல்லாமல் உள்ளூரில் சோதனை செய்ய:
  ```dotenv
  WHATSAPP_PROVIDER=log
  ```

---

## 3. 🖥️ பகுதி 3: Ubuntu Linux VPS சர்வரில் DoxaOS நிறுவுதல்

Ubuntu 22.04 அல்லது 24.04 சர்வரில் DoxaOS-ஐ நிறுவ:

```bash
# 1. System packages & PHP 8.2 installation
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server supervisor git curl unzip
sudo apt install -y php8.2-fpm php8.2-mysql php8.2-curl php8.2-mbstring \
                    php8.2-xml php8.2-bcmath php8.2-zip php8.2-intl php8.2-gd

# 2. Composer நிறுவுதல்
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# 3. Source code-ஐ /var/www/doxaos-ல் clone செய்தல்
sudo git clone https://github.com/Swetha02398/Doxa-Os-Original.git /var/www/doxaos
cd /var/www/doxaos

# 4. .env கோப்பை உருவாக்குதல்
sudo cp .env.example .env
sudo nano .env # (MySQL DB, APP_URL, Meta & WhatsApp Keys உள்ளிடவும்)
```

---

## 4. ⚙️ பகுதி 4: Background Queue Worker (Supervisor Daemon)

Meta Webhook மற்றும் WhatsApp மெசேஜ்கள் நொடிப் பொழுதில் background-ல் இயங்க Supervisor அவசியமாகும். DoxaOS-ல் ஏற்கனவே `doxaos-worker.conf` தயார் செய்யப்பட்டுள்ளது.

### Supervisor-ஐ இயக்குதல்:
```bash
# Supervisor config கோப்பை நகலெடுக்கவும்
sudo cp /var/www/doxaos/doxaos-worker.conf /etc/supervisor/conf.d/

# Supervisor-ஐப் புதுப்பித்து worker-ஐ இயக்கவும்
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start doxaos-worker:*

# நிலையைச் சரிபார்க்க
sudo supervisorctl status
```

Output:
```
doxaos-worker:doxaos-worker_00   RUNNING   pid 18294, uptime 0:02:10
doxaos-worker:doxaos-worker_01   RUNNING   pid 18295, uptime 0:02:10
```

---

## 5. ⏰ பகுதி 5: Linux Crontab Scheduler அமைப்பு

Renewal எச்சரிக்கைகள், Staff Idle-time கணக்கீடு மற்றும் Meta Campaign sync தானாக தினமும் நடக்க:

```bash
# Crontab எடிட்டரைத் திறக்கவும்
crontab -e

# கீழே உள்ள வரியை இறுதியில் ஒட்டவும்:
* * * * * cd /var/www/doxaos && php artisan schedule:run >> /dev/null 2>&1
```

*(அல்லது `sudo ./deploy.sh` ஸ்கிரிப்டை இயக்கினால் இது தானாகவே அமைக்கப்பட்டுவிடும்).*

---

## 6. 🔒 பகுதி 6: Nginx Virtual Host & SSL சான்றிதழ் (Certbot)

Meta Webhooks கட்டாயம் `https://` (SSL) கோரும் என்பதால் Let's Encrypt இலவச SSL நிறுவவும்:

### Nginx Configuration (`/etc/nginx/sites-available/doxaos`):
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/doxaos/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php index.html;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Enable Site & Install SSL:
```bash
sudo ln -s /etc/nginx/sites-available/doxaos /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx

# Let's Encrypt SSL Install:
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

---

## 7. 📋 பகுதி 7: Production `.env` மாதிரி கோப்பு

```dotenv
APP_NAME="Doxa Business OS"
APP_ENV=production
APP_KEY=base64:CxbIGSscHHEaC4DLJrNxnGXZZOY9xuEi1b4DIGJXmkg=
APP_DEBUG=false
APP_TIMEZONE=Asia/Kolkata
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=doxaos_live
DB_USERNAME=doxaos_user
DB_PASSWORD="YourStrongPasswordHere"

SESSION_DRIVER=file
QUEUE_CONNECTION=database
CACHE_STORE=file

# Outbound Mail (SMTP)
MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=465
MAIL_USERNAME=notifications@yourdomain.com
MAIL_PASSWORD="YourMailPassword"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=notifications@yourdomain.com
MAIL_FROM_NAME="Doxa OS Security"

# Meta Lead Ads (Facebook & Instagram)
META_WEBHOOK_VERIFY_TOKEN=doxa_meta_verify_token_2026
META_PAGE_ACCESS_TOKEN="EAAxxxxxx..."
META_APP_SECRET="xxxxxx..."
META_GRAPH_VERSION=v19.0
META_DEFAULT_BUSINESS_ID=1

# WhatsApp Gateway
WHATSAPP_PROVIDER=meta_cloud
WHATSAPP_META_PHONE_ID="109283746592817"
WHATSAPP_META_ACCESS_TOKEN="EAAxxxxxx..."
```

---

## 8. ⚡ 1-Click Auto Deployment (`deploy.sh`)

சர்வரில் மாற்றங்களை pull செய்தவுடன் ஒரே கமாண்டில் Deploy செய்ய:

```bash
chmod +x /var/www/doxaos/deploy.sh
sudo /var/www/doxaos/deploy.sh
```

இந்த ஸ்கிரிப்ட்:
1. `composer install --no-dev` இயக்கும்.
2. `php artisan migrate --force` இயக்கும்.
3. Cache-களை optimize செய்யும் (`config:cache`, `route:cache`, `view:cache`).
4. Supervisor worker-ஐ restart செய்யும்.
5. Crontab-ஐ verify செய்யும்.

---
*DoxaOS Engineering Team — Ready for Enterprise Cloud Deployment.*
