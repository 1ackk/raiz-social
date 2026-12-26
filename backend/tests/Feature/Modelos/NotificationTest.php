<?php

use App\Models\Propuesta;
use App\Models\User;
use Database\Factories\NotificationFactory;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\NotificationSeeder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\DB;

test('un usuario ve sus avisos y no los de otros', function () {
    $usuario = User::factory()->create();
    $aviso = NotificationFactory::new()->create(['notifiable_id' => $usuario->id]);
    NotificationFactory::new()->create();

    expect($usuario->notifications->modelKeys())->toBe([$aviso->id])
        ->and($aviso->notifiable->is($usuario))->toBeTrue()
        ->and($aviso->refresh()->data)->toHaveKeys(['texto', 'propuesta_id']);
});

test('al leer un aviso deja de contar como no leído', function () {
    $usuario = User::factory()->create();
    NotificationFactory::new()->leida()->create(['notifiable_id' => $usuario->id]);
    $aviso = NotificationFactory::new()->create(['notifiable_id' => $usuario->id]);

    expect($usuario->unreadNotifications()->count())->toBe(1);

    $aviso->markAsRead();

    expect($usuario->unreadNotifications()->count())->toBe(0)
        ->and($usuario->notifications()->count())->toBe(2);
});

test('el seeder avisa al dueño del listing, sin inventar municipios', function () {
    $this->seed(DatabaseSeeder::class);
    $municipios = DB::table('municipios')->count();

    $this->seed(NotificationSeeder::class);

    $propuesta = Propuesta::sole();
    $sinLeer = DatabaseNotification::query()->whereNull('read_at')->sole();

    $this->assertDatabaseCount('notifications', 2);
    $this->assertDatabaseCount('municipios', $municipios);
    expect($sinLeer->notifiable_id)->toEqual($propuesta->listing->user_id)
        ->and($sinLeer->data['propuesta_id'])->toBe($propuesta->id);
});
