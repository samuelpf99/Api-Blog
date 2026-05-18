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
        Schema::create('medias', function (Blueprint $table) {
            $table->id();
            $table->string('filename')->unique();
            $table->string('filename_stored');
            $table->string('url');
            $table->string('mimetype');
            $table->string('extension');
            $table->string('size');
            $table->string('dimension');
            $table->foreignId('owner_id')->constrained('users', 'id');
            // $table->enum('state', MediaState::arrayNames());
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};
