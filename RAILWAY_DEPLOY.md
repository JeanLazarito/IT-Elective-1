# Deploying SIMS on Railway

SIMS is a Laravel 13 app. Railway builds it automatically (Railpack): it reads PHP 8.4 and the
`pdo_mysql` extension from `composer.json`, runs `composer install`, `npm run build`, and
`php artisan migrate --force` when the container starts. `index.php` stays in `public/`,
which is where Laravel and Railway expect it.

## 1. Push the code to GitHub
`.env`, `/vendor` and `/node_modules` are already in `.gitignore`. Never commit `.env`.

## 2. Create the Railway project
1. railway.com > New Project > Deploy from GitHub repo > pick the SIMS repo.
2. In the same project: Create > Database > MySQL. Railway names the service `MySQL`.

## 3. App service > Variables
| Variable | Value |
|---|---|
| `APP_NAME` | `SIMS` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | output of `php artisan key:generate --show` on your PC |
| `APP_URL` | your Railway URL, e.g. `https://sims-production.up.railway.app` |
| `DB_CONNECTION` | `mysql` |
| `DB_URL` | `${{MySQL.MYSQL_URL}}` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `LOG_CHANNEL` | `stderr` |

`DB_URL` points Laravel at the Railway MySQL service. Instead of `DB_URL` you can set
`DB_HOST=${{MySQL.MYSQLHOST}}`, `DB_PORT=${{MySQL.MYSQLPORT}}`, `DB_DATABASE=${{MySQL.MYSQLDATABASE}}`,
`DB_USERNAME=${{MySQL.MYSQLUSER}}`, `DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}`.
`config/database.php` also falls back to Railway's own `MYSQL*` names when `DB_*` are not set,
and to the local XAMPP values (`127.0.0.1`, `sims`, `root`) when neither is set.

## 4. Public URL
App service > Settings > Networking > Generate Domain. Put that URL in `APP_URL` and redeploy.

## 5. Demo data
The tables are created by the automatic migration. For the demo accounts, either
- run `php artisan db:seed --force` once from the service's shell (`railway ssh` or the Railway CLI), or
- import `database_backup.sql` with a MySQL client (HeidiSQL, Workbench) using the MySQL service's
  public connection details (MySQL service > Connect > Public network).
Do only one of these, not both. Change the demo passwords afterwards.
