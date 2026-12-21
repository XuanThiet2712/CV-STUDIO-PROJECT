<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->mediumText('avatar')->nullable());

        Schema::create('seller_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('pending');
            $table->text('pitch');
            $table->text('payout_info'); // được mã hóa bằng APP_KEY
            $table->timestamps();
        });

        Schema::create('cv_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 100);
            $table->text('description');
            $table->unsignedInteger('price');
            $table->string('style', 20)->default('classic');
            $table->string('color', 7);
            $table->string('font', 20);
            $table->string('layout', 20);
            $table->json('data');
            $table->string('status', 20)->default('pending');
            $table->string('review_note', 300)->nullable();
            $table->timestamps();
        });

        Schema::create('listing_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('listing_id')->constrained('cv_listings');
            $table->unsignedInteger('price');
            $table->unsignedInteger('seller_amount');
            $table->string('status', 20)->default('pending');
            $table->foreignId('cv_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'listing_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listing_orders');
        Schema::dropIfExists('cv_listings');
        Schema::dropIfExists('seller_profiles');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('avatar'));
    }
};
