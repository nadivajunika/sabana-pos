<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('sale_items',function(Blueprint $t){$t->id();$t->foreignId('sale_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();$t->string('product_name');$t->decimal('price',12,2);$t->unsignedInteger('quantity');$t->decimal('subtotal',12,2);$t->timestamps();});}public function down():void{Schema::dropIfExists('sale_items');}};
