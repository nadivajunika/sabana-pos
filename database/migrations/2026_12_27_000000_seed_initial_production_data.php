<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // Railway menjalankan migrasi saat deploy, jadi akun dan menu awal ikut dibuat sekali.
    public function up(): void
    {
        if (app()->isProduction()) {
            (new DatabaseSeeder)->run();
        }
    }

    public function down(): void
    {
    }
};
