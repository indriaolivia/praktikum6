<?php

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
        Schema::create('sensor', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['TMP2346', 'TMP3542', 'TMP2233', 'TMP2235']);
            $table->text('deskripsi')->nullable();
            $table->decimal('latitude', 10, 6);
            $table->decimal('longitude', 10, 6);
            $table->string('alamat');
            $table->integer('nilai')->check('nilai BETWEEN 30 AND 100');
            $table->date('tanggal');
            $table->time('jam');
            $table->boolean('is_alarm')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor');
    }
};
