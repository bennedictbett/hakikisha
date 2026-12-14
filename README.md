# Hakikisha

Hakikisha is a Laravel application for a multi-company lending platform. The current foundation includes authentication, organisation structure, role-based permissions, user and role management, and a dashboard. Many lending modules are still placeholders and are intended for further development.

## Run locally

Requirements: PHP 8.3+ with `pdo_mysql`, Composer, MySQL, Node.js, and npm.

1. Fork this repository on GitHub, then clone your fork:

   ```sh
   git clone https://github.com/<your-github-username>/hakikisha.git
   cd hakikisha
   ```

2. Create a local MySQL database and copy the environment template:

   ```sh
   mysql -u root -p -e "CREATE DATABASE hakikisha CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   cp .env.example .env
   ```

   Update the `DB_*` values in `.env` to match your local MySQL credentials. Keep `.env` private; never commit real credentials.

3. Install dependencies, run migrations, and build frontend assets:

   ```sh
   composer run setup
   ```

4. Seed local demo data and start the development server:

   ```sh
   php artisan db:seed
   composer run dev
   ```

   Open the local URL printed by the command. The demo accounts use the password `password`; never use them in production.

Run the test suite with:

```sh
php artisan test
```

## Developing

Most module routes currently display placeholders. To implement a module, start with its permissions and route in `config/modules.php`, then build the page and underlying application logic, and cover access and behavior with tests. Keep schema changes in migrations and never commit `.env` or real credentials.

Create a feature branch for your work and open a pull request against this repository.
