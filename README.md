# uts_laravel_sagita (Skeleton)

This ZIP contains a **skeleton** Laravel project structure tailored for the UTS assignment:
- Models: Book, Category, Publisher
- Controllers: Resource controllers for CRUD
- Migrations: example migration files
- Seeders & Factories: example seeder/factory code (not executed)
- Views: Blade templates using Bootstrap 5
- SQL dump: `database/uts_pengweb.sql` with CREATE TABLE + sample INSERTs (you can import into phpMyAdmin)

**Important**: This is *not* a full Laravel installation. To run the application locally:

1. Install PHP 8.1, Composer, XAMPP (MySQL + Apache).
2. Create a new Laravel 10 project (if you want a full app):
   ```bash
   composer create-project laravel/laravel uts_laravel_sagita "10.*"
   cd uts_laravel_sagita
   ```
   Or if you already have a Laravel project, copy the files from this ZIP into the project (merge accordingly).

3. Copy `.env.example` -> `.env` and update DB credentials.
4. Run migrations and seeders (if you put files into a real Laravel app):
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   Alternatively, import `database/uts_pengweb.sql` into phpMyAdmin to directly create tables and seed data.
5. Serve app:
   ```bash
   php artisan serve
   ```

If you want, I can also provide a step-by-step "copy-into-existing-Laravel" checklist. Good luck!

