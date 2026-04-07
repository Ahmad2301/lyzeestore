#!/usr/bin/env bash
set -euo pipefail
echo "=== START: AdminLTE + Admin model setup ==="

composer require jeroennoten/laravel-adminlte laravel/ui

php artisan adminlte:install
php artisan ui bootstrap --auth || true

if command -v npm >/dev/null 2>&1; then
  echo "npm found — running npm install && npm run dev (may take a while)..."
  npm install --no-audit --no-fund || true
  npm run dev || true
else
  echo "npm not found — skipping frontend build (okay for headless servers)"
fi

echo "Creating Admin model and migration..."
php artisan make:model Admin -m

# Ensure migration exists (create if missing), then overwrite with our schema
MIGRATION_FILE=$(ls -1t database/migrations/*create_admins_table*.php 2>/dev/null | head -n1 || true)
if [ -z "$MIGRATION_FILE" ]; then
  php artisan make:migration create_admins_table --create=admins
  MIGRATION_FILE=$(ls -1t database/migrations/*create_admins_table*.php | head -n1)
fi

cat > "$MIGRATION_FILE" <<'PHP_MIG'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('admins', function (Blueprint $table){
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(){
        Schema::dropIfExists('admins');
    }
};
PHP_MIG

echo "Creating AdminSeeder..."
SEEDER_DIR="database/seeders"
mkdir -p "$SEEDER_DIR"
cat > "$SEEDER_DIR/AdminSeeder.php" <<'PHP_SEED'
<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder {
    public function run(){
        if (!Admin::where('email', 'admin@lyzeestore.online')->exists()) {
            Admin::create([
                'name' => 'Super Admin',
                'email' => 'admin@lyzeestore.online',
                'password' => Hash::make('Admin@12345')
            ]);
        }
    }
}
PHP_SEED

composer dump-autoload

echo "Running migrations and seeders (this will run all migrations)..."
php artisan migrate --force --seed

echo "Publishing AdminLTE assets and config..."
php artisan vendor:publish --provider="JeroenNoten\LaravelAdminLte\AdminLteServiceProvider" --tag=config --force || true
php artisan vendor:publish --provider="JeroenNoten\LaravelAdminLte\AdminLteServiceProvider" --tag=public --force || true

php artisan config:cache || true
php artisan route:cache || true

echo "=== DONE: AdminLTE installed + Admin model/migration/seeder created, migrated & seeded ==="
echo "Login: admin@lyzeestore.online  Password: Admin@12345  (ganti segera)"
