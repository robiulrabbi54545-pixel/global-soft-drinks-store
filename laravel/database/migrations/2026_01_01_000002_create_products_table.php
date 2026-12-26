<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('slug', 160)->unique();
            $table->string('origin_country', 100)->index();
            $table->string('origin_code', 4);
            $table->string('region', 80)->index();
            $table->unsignedSmallInteger('volume_ml');
            $table->enum('container_type', ['can', 'glass_bottle', 'bottle'])->default('can');
            $table->string('flavor_subtitle', 160);
            $table->string('short_tagline', 200);
            $table->text('description');
            $table->text('ingredients');
            $table->string('flavor_notes', 255);
            $table->string('accent_hex', 7)->default('#FF3B00');
            $table->string('accent_secondary_hex', 7)->default('#FBE3D6');
            $table->string('label_accent_hex', 7)->default('#1B3BF5');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->string('image_path')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
