<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'image')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('image')->nullable()->after('description');
            });
        }

        $defaults = [
            'Ayam Original' => 'images/products/ayam-original.jpg',
            'Ayam Crispy' => 'images/products/ayam-crispy.jpg',
            'Ayam Dada' => 'images/products/ayam-dada.jpg',
            'Ayam Fillet' => 'images/products/ayam-fillet.jpg',
            'Kulit Crispy' => 'images/products/kulit-crispy.jpg',
            'Nasi Putih' => 'images/products/nasi-putih.jpg',
        ];

        foreach ($defaults as $name => $path) {
            DB::table('products')
                ->where('name', $name)
                ->whereNull('image')
                ->update(['image' => $path]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'image')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
