<?php

use App\Modules\Media\Enums\MediaState;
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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('filename')->unique();
            $table->string('path')->unique();
            $table->string('mimetype');
            $table->string('size');
            $table->foreignId('owner_id')->constrained('users', 'id');
            $table->enum('state', MediaState::arrayNames());
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
