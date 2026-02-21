# EfresSeedlings - Installation Guide

This guide will walk you through the process of setting up the Seed2Tree application on your local machine.

## Prerequisites

Before you begin, ensure you have the following software installed on your system:

- **XAMPP**: A web server solution that includes PHP, MariaDB (MySQL), and Apache.
- **Composer**: A dependency manager for PHP.
- **Node.js and npm**: A JavaScript runtime and package manager.

## Installation Steps

1.  **Clone the Repository**

    Open your terminal or command prompt, navigate to the `htdocs` directory inside your XAMPP installation folder, and clone the project repository:

    ```bash
    cd C:/xampp/htdocs
    git clone <your-repository-url> Seed2Tree
    cd Seed2Tree\laravel
    ```

2.  **Install PHP Dependencies**

    Install the required PHP libraries using Composer:

    ```bash
    composer install
    ```

3.  **Install JavaScript Dependencies**

    Install the necessary JavaScript packages using npm:

    ```bash
    npm install
    ```

4.  **Set Up Environment File**

    Create a copy of the `.env.example` file and name it `.env`. This file will hold your application's environment-specific settings.

    ```bash
    copy .env.example .env
    ```

    Open the `.env` file and configure your database connection details:

    ```ini
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=seed2tree
    DB_USERNAME=root
    DB_PASSWORD=
    ```

    **Note:** Create a new database named `seed2tree` in phpMyAdmin.

5.  **Import Database**

    After creating the `seed2tree` database in phpMyAdmin, import the `laravel.sql` file located in the project's root directory. This will set up the required database schema and data.

6.  **Generate Application Key**

    Generate a unique application key for your Laravel project:

    ```bash
    php artisan key:generate
    ```

7.  **Run Database Migrations**

    Create the necessary tables in your database by running the migrations:

    ```bash
    php artisan migrate
    ```

8.  **Build Frontend Assets**

    Compile and bundle your frontend assets using Vite:

    ```bash
    npm run dev
    ```

9.  **Run the Development Server**

    Keep the Vite process running and open a new terminal to start the Laravel development server:

    ```bash
    php artisan serve
    ```

    Your application should now be running at `http://127.0.0.1:8000`.

## Usage

Once the installation is complete, you can access the application by navigating to `http://127.0.0.1:8000` in your web browser.

## Running Tests

To run the application's test suite, use the following command:

```bash
php artisan test
```
