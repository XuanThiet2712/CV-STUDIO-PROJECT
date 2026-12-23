<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Thiết kế có sẵn từ trước được coi là "preset" (không bán được) cho đến khi người dùng tự tạo mới từ trang trắng
        Schema::table('designs', fn (Blueprint $table) => $table->string('origin', 12)->default('preset'));

        Schema::table('cv_listings', function (Blueprint $table) {
            $table->string('kind', 10)->default('cv');
            $table->json('design_doc')->nullable();
            $table->mediumText('thumb')->nullable();
        });

        Schema::table('listing_orders', fn (Blueprint $table) => $table->foreignId('design_id')->nullable()->constrained()->nullOnDelete());
    }

    public function down(): void
    {
        Schema::table('listing_orders', fn (Blueprint $table) => $table->dropConstrainedForeignId('design_id'));
        Schema::table('cv_listings', fn (Blueprint $table) => $table->dropColumn(['kind', 'design_doc', 'thumb']));
        Schema::table('designs', fn (Blueprint $table) => $table->dropColumn('origin'));
    }
};
