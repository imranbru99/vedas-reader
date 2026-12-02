<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('veda_pages', function (Blueprint $table) {
            $table->id();
            $table->string('hymn_ref');
            $table->string('veda_name');
            $table->date('read_on')->nullable();
            $table->string('translation');
            $table->string('marked_line');
            $table->boolean('study')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('veda_pages');
    }
};
