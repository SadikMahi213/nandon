# Nandon ERP Deployment Guide

## VPS Deployment (Ubuntu 22.04+)

### 1. Initial Server Setup
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y nginx mysql-server redis-server \
    php8.4-fpm php8.4-cli php8.4-mysql php8.4-bcmath \
    php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip \
    php8.4-intl php8.4-redis composer git unzip

# Security: Configure firewall
sudo ufw allow 22
sudo ufw allow 80
sudo ufw allow 443
sudo ufw enable
```

### 2. Application Setup
```bash
# Clone repository
cd /var/www
sudo git clone https://github.com/yourcompany/nandon-erp.git
cd nandon-erp

# Install dependencies
composer install --no-dev --optimize-autoloader

# Environment setup
cp .env.example .env
php artisan key:generate

# Edit .env with production values
nano .env
```

### 3. Database Setup
```bash
sudo mysql -u root -p
CREATE DATABASE nandon_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'nandon'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON nandon_erp.* TO 'nandon'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Configure MySQL for performance
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
# Add: innodb_buffer_pool_size = 1G
# Add: innodb_log_file_size = 256M

php artisan migrate --seed
```

### 4. Queue & Scheduler
```bash
# Set up supervisor for queue worker
sudo nano /etc/supervisor/conf.d/nandon-queue.conf

# Add:
[program:nandon-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/nandon-erp/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/nandon-erp/storage/logs/queue.log

sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start all

# Add cron for scheduler
crontab -e
# Add: * * * * * cd /var/www/nandon-erp && php artisan schedule:run >> /dev/null 2>&1
```

### 5. Nginx Configuration
```bash
sudo nano /etc/nginx/sites-available/nandon-erp

server {
    listen 80;
    server_name your-domain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name your-domain.com;
    root /var/www/nandon-erp/public;

    ssl_certificate /etc/ssl/certs/your-cert.pem;
    ssl_certificate_key /etc/ssl/private/your-key.pem;

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    client_max_body_size 100M;
}

sudo ln -s /etc/nginx/sites-available/nandon-erp /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 6. Docker Deployment (Alternative)
```bash
# Install Docker and Docker Compose
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh
sudo apt install -y docker-compose-plugin

# Start application
cp .env.example .env
# Edit .env as needed
docker compose up -d

# First time setup
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

### 7. Backup Strategy
```bash
# Create backup script
sudo nano /usr/local/bin/backup-nandon.sh

#!/bin/bash
BACKUP_DIR="/backups/nandon"
DATE=$(date +%Y%m%d_%H%M%S)
mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u nandon -p'password' nandon_erp | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Storage backup
tar -czf $BACKUP_DIR/storage_$DATE.tar.gz /var/www/nandon-erp/storage

# Remove backups older than 30 days
find $BACKUP_DIR -type f -mtime +30 -delete

# Add to crontab: 0 2 * * * /usr/local/bin/backup-nandon.sh
```

### 8. Monitoring
```bash
# Check application health
curl https://your-domain.com/up

# Monitor queue
php artisan queue:monitor redis

# Check logs
tail -f /var/www/nandon-erp/storage/logs/laravel.log
tail -f /var/log/nginx/error.log
```

### 9. Security Checklist
- [ ] SSL certificate installed (Let's Encrypt)
- [ ] .env file permissions: 600
- [ ] App debug: false
- [ ] MySQL root password changed
- [ ] Firewall configured
- [ ] Fail2ban installed
- [ ] Regular security updates
- [ ] Database backups configured
- [ ] Monitoring setup
