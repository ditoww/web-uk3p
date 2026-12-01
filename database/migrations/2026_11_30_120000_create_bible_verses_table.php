<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bible_verses', function (Blueprint $t) {
            $t->id();
            $t->string('version', 12);
            $t->string('book', 3);
            $t->unsignedSmallInteger('chapter');
            $t->unsignedSmallInteger('verse');
            $t->text('text');
            $t->unique(['version', 'book', 'chapter', 'verse']);
            $t->index(['version', 'book', 'chapter']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bible_verses');
    }
};