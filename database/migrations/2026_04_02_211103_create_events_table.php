<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('image')->nullable();
            $table->enum('category', ['sale', 'launch', 'workshop', 'giveaway'])->default('sale');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('time')->nullable(); // e.g., "10:00 AM WAT"
            $table->string('location')->nullable(); // e.g., "Virtual" or physical address
            $table->integer('discount_percentage')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_live')->default(false);
            $table->integer('participants_count')->default(0);
            $table->decimal('prize_value', 12, 2)->nullable();
            $table->enum('status', ['upcoming', 'live', 'ended'])->default('upcoming');
            $table->string('whatsapp_message')->nullable();
            $table->string('cta_text')->default('I\'m Interested'); // Button text
            $table->string('badge_text')->nullable(); // e.g., "Up to 40% OFF"
            $table->string('badge_color')->default('gold'); // gold, red, green, blue, purple, yellow
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};