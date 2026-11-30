<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $t) {
            $t->string('prodi', 100)->nullable();
            $t->string('fakultas', 100)->nullable();
            $t->text('detail')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('contents', function (Blueprint $t) {
            $t->dropColumn(['prodi', 'fakultas', 'detail']);
        });
    }
};