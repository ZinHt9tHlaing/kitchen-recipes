# Kitchen Recipes

A community recipe-sharing web application built with **Laravel 13**, **Blade**, **Tailwind CSS v4**, and **Vite**. Users can browse, search, filter, publish, and favourite recipes, view cook profiles, and receive email notifications when their recipes are saved.

## Features

- **Recipe Discovery**: Home page showcasing the latest recipes, most loved recipes, and recipe categories (Breakfast, Lunch, Dinner, Dessert, Drinks, Snacks).
- **Search & Filtering**: Filter recipes by title or ingredients, category, and preparation time.
- **Recipe Management**: Authenticated users can create, edit, and delete their own recipes with photo uploads, ingredient lists, step-by-step instructions, prep time, and servings.
- **Cook Profiles**: Dedicated profile pages (`/cooks/{user}`) listing all recipes by a given cook.
- **Favourites & Notifications**: Save favourite recipes (`/favourites`) and automatically queue an email notification (`RecipeFavourited`) to the recipe's author.
- **Recipe of the Week**: Scheduled weekly email digest (`kitchen:send-recipe-of-the-week`) sent every Monday at 08:00 UTC featuring the most loved recipe of the past week.
- **Authentication**: User registration, rate-limited login, and session management.

## Tech Stack

- **Backend**: PHP 8.3+, Laravel 13
- **Frontend**: Blade, Tailwind CSS v4, Vite 8
- **Database**: SQLite (default) or MySQL
- **Testing**: Pest 5

## Prerequisites

Make sure the following tools are installed on your machine before getting started:

- [Git](https://git-scm.com/)
- [PHP](https://www.php.net/) `>= 8.3` (with standard Laravel extensions enabled)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) & npm
- SQLite or MySQL

## Getting Started

### 1. Clone the Repository

```bash
git clone https://github.com/ZinHt9tHlaing/kitchen-recipes
cd kitchen-recipes
```

### 2. Install Dependencies

Install both PHP and JavaScript dependencies:

```bash
composer install
npm install
```

### 3. Configure Environment Variables

Create your `.env` file from the example template:

**macOS / Linux:**
```bash
cp .env.example .env
```

**Windows (PowerShell / Command Prompt):**
```powershell
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Next, open `.env` and update the following settings:

- **Public File Storage (required for recipe image uploads):**
  ```env
  FILESYSTEM_DISK=public
  ```
- **Database Configuration:**
  - **SQLite (default):** Keep `DB_CONNECTION=sqlite` and make sure `database/database.sqlite` exists.
  - **MySQL:** Update the database variables to match your local MySQL server:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=kitchen-recipes
    DB_USERNAME=root
    DB_PASSWORD=your_password
    ```
- **Mail (optional):** By default, `MAIL_MAILER=log` writes outgoing emails to `storage/logs/laravel.log`. Update the `MAIL_*` variables if you want to use SMTP or a local mail catcher (e.g., Mailpit).

### 4. Link Public Storage

Create the symbolic link from `public/storage` to `storage/app/public` so uploaded recipe images are publicly accessible:

```bash
php artisan storage:link
```

### 5. Run Migrations and Seed the Database

Run the database migrations and seed sample users, categories, and recipes:

```bash
php artisan migrate --seed
```

> **Seeded Demo Accounts** (password for all accounts is `password`):
> - `test@example.com`
> - `amina@recipes.com`
> - `sofia@recipes.com`
> - `ahmed@recipes.com`
> - `nadia@recipes.com`

### 6. Build Frontend Assets

```bash
npm run build
```

> **Shortcut:** You can also run `composer setup` to install dependencies, copy `.env`, generate the key, run migrations, and build assets in one step. After running it, remember to set `FILESYSTEM_DISK=public` in `.env`, run `php artisan storage:link`, and optionally run `php artisan db:seed`.

## Running the Project

### Option A: All-in-One Development Command (Recommended)

Start the Laravel development server, Vite dev server, queue worker, and log tailing together:

```bash
composer dev
```

### Option B: Run Services Separately

In separate terminal windows, run:

```bash
php artisan serve
```

```bash
npm run dev
```

```bash
php artisan queue:work
```

Once running, open your browser and visit [http://127.0.0.1:8000](http://127.0.0.1:8000) (or [http://localhost:8000](http://localhost:8000)).

## Useful Commands

- **Run tests:**
  ```bash
  composer test
  ```
- **Format PHP code with Laravel Pint:**
  ```bash
  ./vendor/bin/pint
  ```
- **Send the Recipe of the Week email manually:**
  ```bash
  php artisan kitchen:send-recipe-of-the-week
  ```
- **Run the task scheduler locally:**
  ```bash
  php artisan schedule:work
  ```
- **Preview emails in the browser (local environment):**
  - `/mail-preview` — `RecipeFavourited` notification preview
  - `/mail-preview/recipe-of-the-week` — `RecipeOfTheWeek` email preview
