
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
        Schema::table('guru', function (Blueprint $table) {
            $table->string('nip', 30)->nullable()->unique()->after('nama_guru');
            $table->string('email', 100)->nullable()->unique()->after('nip');
            $table->boolean('status_aktif')->default(true)->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropUnique(['nip']);
            $table->dropUnique(['email']);
            $table->dropColumn(['nip', 'email', 'status_aktif']);
        });
    }
};
