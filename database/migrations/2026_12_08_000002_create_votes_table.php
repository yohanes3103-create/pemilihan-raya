<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // paslon_id NULL = surat suara tidak sah
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paslon_id')->nullable()->constrained('paslons')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
