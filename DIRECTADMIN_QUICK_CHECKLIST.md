# 📋 DirectAdmin Deployment - Quick Checklist

## ⚡ Fast Track Deployment (30 Minutes)

### Before You Start
- [ ] DirectAdmin login credentials ready
- [ ] Domain/subdomain configured
- [ ] Database info ready
- [ ] Laravel project with receipt system integrated

---

## 🚀 Step-by-Step Deployment

### 1️⃣ Prepare Files (5 min)
```bash
# On your local machine
cd your-laravel-project

# Integrate receipt system (copy all files as per documentation)

# Create deployment zip (exclude unnecessary files)
zip -r laravel-app.zip . -x "node_modules/*" -x "vendor/*" -x ".git/*" -x "storage/logs/*"
```

### 2️⃣ Create Database (2 min)
**In DirectAdmin:**
- Go to MySQL Management
- Create Database: `yourdomain_receipts`
- Create User: `yourdomain_user`
- Assign user to database with ALL privileges
- **Save credentials!**

### 3️⃣ Upload Files (5 min)

**Method A - File Manager (Easier):**
1. DirectAdmin → File Manager
2. Navigate to `domains/yourdomain.com/`
3. Upload `laravel-app.zip`
4. Extract to folder: `laravel_app`

**Method B - SFTP (Faster):**
1. Connect via FileZilla/WinSCP
2. Upload to `domains/yourdomain.com/laravel_app/`

**Method C - SSH (Best):**
```bash
# Upload from local machine
scp laravel-app.zip username@yourdomain.com:~/domains/yourdomain.com/

# SSH into server
ssh username@yourdomain.com
cd ~/domains/yourdomain.com/
unzip laravel-app.zip -d laravel_app
cd laravel_app
```

### 4️⃣ Configure Environment (3 min)

**Via SSH:**
```bash
cd ~/domains/yourdomain.com/laravel_app

# Copy environment file
cp .env.example .env

# Edit .env
nano .env
```

**Edit these values:**
```env
APP_URL=https://yourdomain.com
APP_ENV=production
APP_DEBUG=false

DB_DATABASE=yourdomain_receipts
DB_USERNAME=yourdomain_user
DB_PASSWORD=your_db_password

MAIL_HOST=mail.yourdomain.com
MAIL_FROM_ADDRESS=noreply@yourdomain.com

RECEIPT_COMPANY_NAME="Your Company"
RECEIPT_COMPANY_EMAIL="info@yourdomain.com"
```

### 5️⃣ Install Dependencies (5 min)

**Via SSH:**
```bash
cd ~/domains/yourdomain.com/laravel_app

# Install Composer packages
composer install --optimize-autoloader --no-dev

# Install DomPDF
composer require barryvdh/laravel-dompdf

# Generate app key
php artisan key:generate
```

### 6️⃣ Set Permissions (2 min)

```bash
cd ~/domains/yourdomain.com/laravel_app

# Set storage permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Create receipt directories
mkdir -p storage/app/public/receipts/{pdf,logos,exports}
chmod -R 775 storage/app/public/receipts

# Create storage link
php artisan storage:link
```

### 7️⃣ Run Migrations (1 min)

```bash
php artisan migrate --force
```

### 8️⃣ Configure Web Server (5 min)

**In DirectAdmin:**

1. Go to **Domain Setup**
2. Select your domain
3. Change **Document Root** to:
   ```
   domains/yourdomain.com/laravel_app/public
   ```
4. Save changes

**OR via Custom HTTPD:**

DirectAdmin → Custom HTTPD Configurations → Add:
```apache
<Directory /home/username/domains/yourdomain.com/laravel_app/public>
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

### 9️⃣ Setup SSL (2 min)

**In DirectAdmin:**
1. Go to **SSL Certificates**
2. Select **Let's Encrypt**
3. Check your domain(s)
4. Click **Save**

### 🔟 Test Everything (5 min)

**Visit your website:**
- [ ] https://yourdomain.com loads
- [ ] https://yourdomain.com/login works
- [ ] https://yourdomain.com/receipts accessible (after login)

**Test via SSH:**
```bash
cd ~/domains/yourdomain.com/laravel_app

# Check database
php artisan migrate:status

# Test email (optional)
php artisan tinker
>>> Mail::raw('Test', fn($m) => $m->to('your@email.com'));

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## ✅ Post-Deployment Checklist

### Must Do:
- [ ] Database connected successfully
- [ ] Can login to application
- [ ] Receipt creation works
- [ ] PDF generation works
- [ ] Email sending works
- [ ] Logo upload works
- [ ] SSL certificate active
- [ ] Caches cleared

### Should Do:
- [ ] Test all receipt features
- [ ] Customize company branding
- [ ] Configure email properly
- [ ] Set up backups
- [ ] Monitor error logs

### Good to Do:
- [ ] Enable OPcache
- [ ] Set up cron jobs (if needed)
- [ ] Configure firewall rules
- [ ] Add monitoring
- [ ] Document deployment

---

## 🆘 Quick Troubleshooting

### 500 Error
```bash
# Check logs
tail -50 ~/domains/yourdomain.com/laravel_app/storage/logs/laravel.log

# Fix permissions
chmod -R 775 storage bootstrap/cache

# Clear caches
php artisan config:clear
```

### Storage Link Broken
```bash
rm public/storage
php artisan storage:link
```

### Can't Write to Storage
```bash
chmod -R 775 storage
chown -R username:username storage
```

### Database Connection Failed
- Check .env database credentials
- Verify database exists in DirectAdmin
- Test connection: `php artisan tinker` then `DB::connection()->getPdo();`

### Email Not Sending
- Verify email account exists in DirectAdmin
- Check .env mail settings
- Test: `php artisan tinker` then send test email

### PDF Not Generating
```bash
# Ensure DomPDF installed
composer require barryvdh/laravel-dompdf

# Clear config
php artisan config:clear

# Check storage/app/public/receipts/pdf/ permissions
chmod -R 775 storage/app/public/receipts
```

---

## 📞 Important Paths

```bash
# Application root
~/domains/yourdomain.com/laravel_app/

# Public directory (web root)
~/domains/yourdomain.com/laravel_app/public/

# Storage
~/domains/yourdomain.com/laravel_app/storage/

# Logs
~/domains/yourdomain.com/laravel_app/storage/logs/laravel.log
~/domains/yourdomain.com/logs/error.log

# Environment file
~/domains/yourdomain.com/laravel_app/.env

# Receipt storage
~/domains/yourdomain.com/laravel_app/storage/app/public/receipts/
```

---

## 🔄 Future Updates

```bash
# SSH into server
ssh username@yourdomain.com
cd ~/domains/yourdomain.com/laravel_app

# Backup first!
cp .env .env.backup
zip -r backup-$(date +%Y%m%d).zip .

# Update
git pull  # if using git
composer install --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 💡 Pro Tips

1. **Always backup before changes**
   ```bash
   cd ~/domains/yourdomain.com
   zip -r laravel_backup_$(date +%Y%m%d).zip laravel_app
   ```

2. **Monitor logs regularly**
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Keep Laravel updated**
   ```bash
   composer update
   ```

4. **Use environment-specific settings**
   - Local: APP_DEBUG=true
   - Production: APP_DEBUG=false

5. **Test in staging first** if possible

---

## 📱 Quick Commands Reference

```bash
# Navigate to app
cd ~/domains/yourdomain.com/laravel_app

# Clear everything
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Check status
php artisan migrate:status
php artisan route:list

# View recent logs
tail -50 storage/logs/laravel.log

# Fix permissions
chmod -R 775 storage bootstrap/cache
```

---

## 🎯 Time Estimate

- **Minimum Setup**: 15-20 minutes
- **Complete Setup**: 30-45 minutes
- **With Testing**: 60 minutes

---

## ✨ Success!

Once deployed:
1. Visit: https://yourdomain.com/receipts
2. Create your first receipt
3. Test PDF generation
4. Send test email

**Your receipt system is now live! 🎉**

---

**Need detailed instructions?** See: DIRECTADMIN_DEPLOYMENT_GUIDE.md

**Need help?** Check Laravel logs and DirectAdmin error logs!