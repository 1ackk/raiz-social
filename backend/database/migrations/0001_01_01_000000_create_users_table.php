<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Usuarios (HU-01, HU-02 y HU-11), con las tablas de Laravel para recuperar
     * la contraseña y guardar las sesiones.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60);
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->date('fecha_nacimiento');
            $table->foreignId('municipio_id')->constrained('municipios')->restrictOnDelete();
            $table->string('rol', 20)->default('usuario');
            $table->timestamp('privacidad_aceptada_at');
            // Con fecha, la cuenta está suspendida por un moderador (HU-13)
            $table->timestamp('suspendido_at')->nullable();
            // Perfil (HU-11). La foto, dentro del disco «public»: usuarios/xxxx.webp
            $table->string('photo')->nullable();
            $table->string('bio', 500)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
