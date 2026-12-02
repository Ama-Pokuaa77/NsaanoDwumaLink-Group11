<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('trade_categories', function (Blueprint $t) {
      $t->id();
      $t->string('name')->unique();
      $t->string('slug')->unique();
      $t->text('description')->nullable();
      $t->timestamps();
    });
    Schema::create('artisan_profiles', function (Blueprint $t) {
      $t->id();
      $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
      $t->foreignId('category_id')->nullable()->constrained('trade_categories')->nullOnDelete();
      $t->text('bio')->nullable();
      $t->unsignedSmallInteger('years_experience')->default(0);
      $t->string('location');
      $t->boolean('is_verified')->default(false);
      $t->string('avatar_path')->nullable();
      $t->timestamps();
      $t->index(['location', 'is_verified']);
    });
    Schema::create('services', function (Blueprint $t) {
      $t->id();
      $t->foreignId('artisan_id')->constrained('users')->cascadeOnDelete();
      $t->foreignId('category_id')->nullable()->constrained('trade_categories')->nullOnDelete();
      $t->string('title');
      $t->text('description');
      $t->decimal('price', 10, 2);
      $t->enum('price_type', ['fixed', 'hourly', 'quote'])->default('fixed');
      $t->unsignedSmallInteger('duration_minutes')->default(60);
      $t->boolean('is_active')->default(true);
      $t->timestamps();
      $t->index(['category_id', 'is_active']);
    });
    Schema::create('portfolio_items', function (Blueprint $t) {
      $t->id();
      $t->foreignId('artisan_profile_id')->constrained()->cascadeOnDelete();
      $t->string('title');
      $t->text('description')->nullable();
      $t->string('image_path')->nullable();
      $t->timestamps();
    });
    Schema::create('bookings', function (Blueprint $t) {
      $t->id();
      $t->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
      $t->foreignId('artisan_id')->constrained('users')->cascadeOnDelete();
      $t->foreignId('service_id')->constrained()->cascadeOnDelete();
      $t->dateTime('requested_start');
      $t->dateTime('requested_end');
      $t->string('address');
      $t->text('customer_note')->nullable();
      $t->enum('status', ['pending', 'accepted', 'rejected', 'cancelled', 'completed'])->default('pending');
      $t->text('artisan_response')->nullable();
      $t->timestamps();
      $t->index(['artisan_id', 'status', 'requested_start', 'requested_end']);
    });
    Schema::create('reviews', function (Blueprint $t) {
      $t->id();
      $t->foreignId('booking_id')->unique()->constrained()->cascadeOnDelete();
      $t->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
      $t->foreignId('artisan_id')->constrained('users')->cascadeOnDelete();
      $t->unsignedTinyInteger('rating');
      $t->text('comment')->nullable();
      $t->boolean('is_visible')->default(true);
      $t->timestamps();
      $t->index(['artisan_id', 'is_visible']);
    });
  }
  public function down(): void
  {
    Schema::dropIfExists('reviews');
    Schema::dropIfExists('bookings');
    Schema::dropIfExists('portfolio_items');
    Schema::dropIfExists('services');
    Schema::dropIfExists('artisan_profiles');
    Schema::dropIfExists('trade_categories');
  }
};
