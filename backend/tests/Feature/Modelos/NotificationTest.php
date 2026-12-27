<?php

use App\Models\Proposal;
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
        ->and($aviso->refresh()->data)->toHaveKeys(['text', 'proposal_id']);
});

test('al leer un aviso deja de contar como no leído', function () {
    $usuario = User::factory()->create();
    NotificationFactory::new()->read()->create(['notifiable_id' => $usuario->id]);
    $aviso = NotificationFactory::new()->create(['notifiable_id' => $usuario->id]);

    expect($usuario->unreadNotifications()->count())->toBe(1);

    $aviso->markAsRead();

    expect($usuario->unreadNotifications()->count())->toBe(0)
        ->and($usuario->notifications()->count())->toBe(2);
});

test('el seeder avisa al dueño del listing, sin inventar municipios', function () {
    $this->seed(DatabaseSeeder::class);
    $municipios = DB::table('municipalities')->count();

    $this->seed(NotificationSeeder::class);

    $propuesta = Proposal::sole();
    $sinLeer = DatabaseNotification::query()->whereNull('read_at')->sole();

    $this->assertDatabaseCount('notifications', 2);
    $this->assertDatabaseCount('municipalities', $municipios);
    expect($sinLeer->notifiable_id)->toEqual($propuesta->listing->user_id)
        ->and($sinLeer->data['proposal_id'])->toBe($propuesta->id);
});
