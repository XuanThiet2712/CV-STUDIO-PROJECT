<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->timestamps();
        });
        Schema::table('templates', fn (Blueprint $table) => $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete());
    }

    public function down(): void
    {
        Schema::table('templates', fn (Blueprint $table) => $table->dropConstrainedForeignId('category_id'));
        Schema::dropIfExists('categories');
    }
};
