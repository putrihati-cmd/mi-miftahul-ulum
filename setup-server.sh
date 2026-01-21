#!/bin/bash
# MI Miftahul Ulum - Server Setup Script
# Jalankan script ini di server: bash /var/www/mi-miftahul-ulum/setup-server.sh

echo "=========================================="
echo "   MI Miftahul Ulum - Server Setup"
echo "=========================================="

cd /var/www/mi-miftahul-ulum

# 1. Set permissions
echo "[1/6] Setting permissions..."
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# 2. Create admin user
echo "[2/6] Creating admin user..."
php artisan tinker --execute="
if(!App\Models\User::where('email','admin@mimiftahululum.sch.id')->exists()){
    App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@mimiftahululum.sch.id',
        'password' => bcrypt('Admin123')
    ]);
    echo 'Admin user created';
} else {
    echo 'Admin user exists';
}
"

# 3. Optimize Laravel
echo "[3/6] Optimizing Laravel..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# 4. Create Nginx config
echo "[4/6] Creating Nginx config..."
sudo tee /etc/nginx/sites-available/mi-miftahul-ulum > /dev/null << 'NGINX'
server {
    listen 80;
    listen [::]:80;
    server_name mi.infiatin.cloud;
    root /var/www/mi-miftahul-ulum/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.5-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
NGINX

# 5. Enable site
echo "[5/6] Enabling site..."
sudo ln -sf /etc/nginx/sites-available/mi-miftahul-ulum /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx

# 6. Done
echo "[6/6] Setup complete!"
echo ""
echo "=========================================="
echo "   DEPLOYMENT SUCCESSFUL!"
echo "=========================================="
echo ""
echo "Website URL: https://mi.infiatin.cloud"
echo "Admin URL:   https://mi.infiatin.cloud/admin"
echo "Admin Email: admin@mimiftahululum.sch.id"
echo "Admin Pass:  Admin123"
echo ""
echo "Next: Configure Cloudflare DNS"
echo "Add A record: mi -> YOUR_SERVER_PUBLIC_IP"
echo "=========================================="
