<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Avisos del centro de notificaciones (HU-10).
     *
     * Es la tabla estándar de Laravel (php artisan make:notifications-table), sin cambios:
     * la usan el modelo DatabaseNotification y el trait Notifiable de User.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            // Quien lo recibe: notifiable_type y notifiable_id, con su índice. Sin clave foránea
            $table->morphs('notifiable');
            // JSON con el texto y la propuesta relacionada
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
