<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('short_description')->nullable();      // brief summary for cards
            $table->text('description')->nullable();            // full detail page content
            $table->string('icon', 50)->nullable();             // e.g., 'airport', 'hourly'
            $table->string('image')->nullable();                // path to photo
            $table->decimal('base_price', 10, 2)->nullable();   // starting price
            $table->string('price_label')->nullable();          // e.g., "from $89"
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
