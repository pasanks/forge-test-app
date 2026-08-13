# Task Manager - Laravel + Forge + AWS

A simple task management web application built with **Laravel 13**, styled with **Tailwind CSS**, backed by **MySQL**, and ready to deploy on **Laravel Forge** with **AWS EC2**.

No authentication required — just a clean CRUD interface for managing tasks.

## Features

- Create, edit, and delete tasks
- Toggle task status (Pending → In Progress → Completed)
- Filter by status, priority, or search by keyword
- Task priorities: Low, Medium, High
- Due date tracking
- Dashboard with task statistics
- Pagination
- Responsive design (mobile-friendly)

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.4+)
- **Frontend:** Blade templates + Tailwind CSS (via CDN)
- **Database:** MySQL 8.0+
- **Server:** Nginx (configured by Forge)
- **Hosting:** AWS EC2 via Laravel Forge

## Local Development

### Prerequisites

- PHP 8.4+
- Composer
- MySQL 8.0+
- Node.js 18+ (optional, only if you want to customize Vite assets)

### Setup

```bash
# Clone the repository
git clone https://github.com/pasanks/forge-test-app.git
cd forge-test-app

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create the MySQL database
mysql -u root -p -e "CREATE DATABASE forge_task_manager;"

# Update .env with your local MySQL credentials
# DB_DATABASE=forge_task_manager
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# (Optional) Seed with sample data
php artisan db:seed

# Start the development server
php artisan serve
```

Visit `http://localhost:8000` to see the app.

---

## Deploying to AWS with Laravel Forge

### Step 1: Set Up Your AWS Account

1. Log in to [AWS Console](https://aws.amazon.com/console/)
2. Go to **IAM** → **Users** → **Create user**
3. Create a programmatic user named `forge` with the following policies:
   - `AmazonEC2FullAccess`
   - `AmazonVPCFullAccess`
4. Save the **Access Key ID** and **Secret Access Key** — you'll need these for Forge

### Step 2: Connect AWS to Laravel Forge

1. Log in to [Laravel Forge](https://forge.laravel.com)
2. Go to **Server Providers** (in your account settings)
3. Click **Add Provider** → Select **Amazon Web Services**
4. Enter your AWS **Access Key ID** and **Secret Access Key**
5. Click **Save**

### Step 3: Create a Server on Forge

1. In Forge, click **Create Server**
2. Choose **Amazon Web Services** as the provider
3. Configure the server:
   - **Name:** `task-manager-production` (or your preference)
   - **Region:** Choose the AWS region closest to your users (e.g., `us-east-1`)
   - **Server Size:** `t3.small` is a good starting point (2 vCPU, 2 GB RAM)
   - **PHP Version:** 8.4
   - **Database:** MySQL 8.0
   - **Database Name:** `forge_task_manager`
4. Click **Create Server**
5. Wait for provisioning to complete (takes ~10 minutes)
6. **Save the sudo password** Forge shows you — you'll need it for SSH access

### Step 4: Connect Your GitHub Repository

1. In Forge, go to your server → **Sites**
2. If a default site exists, you can use it. Otherwise, click **New Site**
3. Enter your domain name (or use the server's IP address)
4. Set **Web Directory** to `/public`
5. Under **Repository**, connect your GitHub account and select `pasanks/forge-test-app`
6. Set the branch to `main`
7. Click **Install Repository**

### Step 5: Configure Environment Variables

1. Go to your site in Forge → **Environment**
2. Update the `.env` file with production values (see `.env.production.example` for reference):

```env
APP_NAME="Task Manager"
APP_ENV=production
APP_KEY=  # Will be generated in the next step
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=forge_task_manager
DB_USERNAME=forge
DB_PASSWORD=your_forge_db_password
```

3. Click **Save**

### Step 6: Set Up the Deploy Script

1. Go to your site → **Deployments**
2. Replace the deploy script with the contents of `forge-deploy.sh` (included in this repo):

```bash
cd /home/forge/your-domain.com

git pull origin main

composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

php artisan migrate --force

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan queue:restart

echo "Deployment complete."
```

3. Update `/home/forge/your-domain.com` to match your actual site path
4. Click **Save**

### Step 7: Deploy

1. Click **Deploy Now** on the Deployments page
2. Watch the deployment log for any errors
3. Once complete, visit your domain or server IP to see the app

### Step 8: Set Up SSL (HTTPS)

1. Go to your site → **SSL**
2. Choose **Let's Encrypt**
3. Enter your domain name
4. Click **Obtain Certificate**
5. Forge will automatically configure Nginx for HTTPS

### Step 9: Set Up a Domain (Optional)

If you have a custom domain:

1. Go to your DNS provider
2. Add an **A record** pointing to your Forge server's IP address:
   - **Host:** `@` (or `your-domain.com`)
   - **Value:** Your server's IP address
   - **TTL:** 300
3. For `www` subdomain, add a **CNAME record**:
   - **Host:** `www`
   - **Value:** `your-domain.com`
4. Wait for DNS propagation (up to 48 hours, usually minutes)
5. Update the `APP_URL` in your Forge environment to match

### Step 10: Enable Auto-Deploy (Optional)

1. Go to your site → **Deployments**
2. Toggle **Enable Quick Deploy**
3. Now every push to the `main` branch will trigger an automatic deployment

---

## Ongoing Maintenance

### Database Backups

1. In Forge, go to your server → **Backups**
2. Click **Add Backup Configuration**
3. Select your database (`forge_task_manager`)
4. Choose a schedule (daily recommended)
5. Optionally configure S3 storage for off-server backups

### Monitoring

- Forge provides basic server monitoring under **Server → Monitoring**
- Consider enabling **Forge Heartbeats** for scheduled task monitoring

### SSH Access

```bash
ssh forge@your-server-ip
```

### Running Artisan Commands

```bash
ssh forge@your-server-ip
cd /home/forge/your-domain.com
php artisan migrate:status
php artisan tinker
```

---

## AWS Cost Estimate

| Resource | Type | Monthly Cost (approx.) |
|----------|------|----------------------|
| EC2 Instance | t3.small | ~$15/month |
| EBS Storage | 20 GB gp3 | ~$2/month |
| Data Transfer | Up to 1 GB/month | Free tier |
| **Total** | | **~$17/month** |

> Laravel Forge costs $12/month (Hobby plan) or $19/month (Growth plan) on top of AWS costs.

---

## Reproducing: Security Rule 404 on Octane sites

This app includes [Laravel Telescope](https://laravel.com/docs/telescope) (mounted at `/telescope`) and [Laravel Octane](https://laravel.com/docs/octane) (configured for Swoole) specifically to reproduce a reported Forge bug:

> After converting a site from PHP-FPM to Octane/Swoole, adding a Forge **Security Rule** (Basic Auth) on a path like `/telescope` prompts for credentials, but submitting valid credentials returns a **404** instead of the page. Removing the Security Rule makes the route work again.

The suspected cause is that Forge's generated `protected_site-{ruleId}.conf` for the path still falls back to the PHP-FPM `try_files $uri $uri/ /index.php?$query_string;` pattern instead of proxying to `@octane`, so requests to the protected path never reach the Octane server.

### Steps to reproduce on a real Forge server

1. Create/point a Forge site at this repository (branch `main`) with **Application Type** set to **Octane** and **Application Server** set to **Swoole**.
2. Deploy the site using `forge-deploy.sh`, then confirm `/telescope` loads normally (no Security Rule yet).
3. In Forge, go to the site's **Security Rules** tab and add a rule protecting the path `/telescope` with Basic Auth (a username/password).
4. Visit `/telescope` again. You should get the Basic Auth prompt; enter the credentials you just set.
5. Expected: the Telescope dashboard loads. Actual (the bug): a **404** is returned.
6. To confirm the root cause on the server, inspect the generated config:

   ```bash
   cat /etc/nginx/forge-conf/your-domain.com/server/protected_site-*.conf
   ```

   Look for a `try_files $uri $uri/ /index.php?$query_string;` line — on an Octane site this location should instead route unmatched requests to `@octane`, matching the rest of the site's Nginx config.
7. Removing the Security Rule (or manually editing the generated `.conf` to proxy to `@octane` instead of `try_files ... /index.php`) restores normal access, confirming the fallback is the cause.

Because this app has no user authentication, Telescope's `viewTelescope` gate is left open (`app/Providers/TelescopeServiceProvider.php`) so the only thing standing between a request and the dashboard is Forge's Nginx/Security Rule configuration — keeping the repro isolated to the routing issue.

## Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   └── TaskController.php    # CRUD + toggle status
│   ├── Models/
│   │   └── Task.php              # Task model
│   └── Providers/
│       └── TelescopeServiceProvider.php  # Telescope config (gate left open, no app auth)
├── config/
│   ├── octane.php                # Octane/Swoole config
│   └── telescope.php             # Telescope config (mounted at /telescope)
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/
│       └── DatabaseSeeder.php    # Sample task data
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php         # Base layout with nav
│   └── tasks/
│       ├── index.blade.php       # Task list + filters + stats
│       ├── create.blade.php      # New task form
│       ├── edit.blade.php        # Edit task form
│       └── _form.blade.php       # Shared form partial
├── routes/
│   └── web.php                   # Route definitions
├── forge-deploy.sh               # Forge deployment script
├── .env.example                  # Local env template
└── .env.production.example       # Production env template
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
