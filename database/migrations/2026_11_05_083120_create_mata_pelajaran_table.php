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
        Schema::create('mata_pelajaran', function (Blueprint $table) {
            $table->increments('id_mapel');
            $table->string('nama_mapel', 50);
            $table->decimal('kkm', 5, 2)->default(75.00);
            $table->unsignedTinyInteger('jam_pelajaran')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->string('kurikulum', 50)->nullable();

            $table->unsignedBigInteger('id_guru');

            // Index untuk pencarian dan filter guru/status
            $table->index('nama_mapel');
            $table->index(['id_guru', 'status_aktif']);

            // Foreign Key
            $table->foreign('id_guru')
                  ->references('id_guru')
                  ->on('guru')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mata_pelajaran');
    }
};
