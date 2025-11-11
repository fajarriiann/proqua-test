# 🎓 Student Biodata CRUD (CodeIgniter 4)

A simple CRUD (Create, Read, Update, Delete) application for managing student biodata, built with CodeIgniter 4. Features simple authentication and dynamic, dependent address dropdowns (Province, Regency, District) powered by AJAX.

## ✨ Features

  * **Authentication:** Simple Login & Logout.
  * **CRUD:** Manage student data (NIS, Name, Date of Birth, Address).
  * **Dynamic Dropdowns:** AJAX-driven location selectors.
  * **Database:** Setup via Migrations and Seeders.
  * **Styling:** Clean UI with Bootstrap 5.

## 🚀 Installation Guide

### 1\. Prerequisites

  * PHP 8.1+
  * Composer
  * MySQL (or MariaDB)

### 2\. Setup Steps

1.  **Clone the Repository**

    ```bash
    git clone https://github.com/fajarriiann/proqua-test ci4-biodata
    cd ci4-biodata
    ```

2.  **Install Dependencies**

    ```bash
    composer install
    ```

3.  **Configure Environment**
    Copy `env` to `.env` and configure your database settings.

    ```bash
    cp env .env
    ```

    Now, edit the `.env` file. Uncomment the `database.default.*` lines and add your credentials:

    ```ini
    database.default.hostname = localhost
    database.default.database = ci4_crud_biodata
    database.default.username = root
    database.default.password = 
    database.default.DBDriver = MySQLi
    ```

4.  **Database Setup**
    Create the database (e.g., `ci4_crud_biodata`) in your MySQL client.

    **a. Run Migrations**
    This will create all the necessary tables.

    ```bash
    php spark migrate
    ```

    **b. Run Seeders**
    This will load the admin user and sample location data.

    ```bash
    php spark db:seed UserSeeder
    php spark db:seed LocationSeeder
    ```

    > **Note:** The `LocationSeeder` only contains *sample* data. For complete Indonesian location data, you must import it separately.

5.  **Run the Application**

    ```bash
    php spark serve
    ```

    The application will be available at `http://localhost:8080`.

## 🔑 Login Access

You will be redirected to the login page. Use the credentials created by the `UserSeeder`:

  * **Username:** `admin`
  * **Password:** `admin123`
