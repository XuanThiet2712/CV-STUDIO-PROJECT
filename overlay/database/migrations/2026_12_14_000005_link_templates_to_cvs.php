<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('templates', fn (Blueprint $table) => $table->string('style', 20)->default('classic'));
        Schema::table('cvs', fn (Blueprint $table) => $table->foreignId('template_id')->nullable()->constrained()->nullOnDelete());

        DB::table('templates')->where('name', 'Hiện đại')->update(['style' => 'modern']);
        DB::table('templates')->where('name', 'Chuyên gia')->update(['style' => 'expert']);
    }

    public function down(): void
    {
        Schema::table('cvs', fn (Blueprint $table) => $table->dropConstrainedForeignId('template_id'));
        Schema::table('templates', fn (Blueprint $table) => $table->dropColumn('style'));
    }
};
