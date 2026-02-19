---
description: How to run the MFS2 project locally
---

This workflow guides you through the steps to set up and run the MFS2 project on your local machine.

1. Create the environment file:
```powershell
copy .env.example .env
```

2. Create the SQLite database file:
```powershell
New-Item -Path database/database.sqlite -ItemType File -Force
```

3. Install PHP dependencies (if `vendor` folder is missing):
```powershell
composer install
```

4. Generate the application key:
// turbo
```powershell
php artisan key:generate
```

5. Run database migrations:
// turbo
```powershell
php artisan migrate --force
```

6. Start the development server:
```powershell
php artisan serve --port=8005
```
