<?php

use App\Models\Proposal;
use App\Models\User;
use Database\Factories\NotificationFactory;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\NotificationSeeder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\DB;

test('un usuario ve sus avisos y no los de otros', function () {
    $user = User::factory()->create();
    $notification = NotificationFactory::new()->create(['notifiable_id' => $user->id]);
    NotificationFactory::new()->create();

    expect($user->notifications->modelKeys())->toBe([$notification->id])
        ->and($notification->notifiable->is($user))->toBeTrue()
        ->and($notification->refresh()->data)->toHaveKeys(['text', 'proposal_id']);
});

test('al leer un aviso deja de contar como no leído', function () {
    $user = User::factory()->create();
    NotificationFactory::new()->read()->create(['notifiable_id' => $user->id]);
    $notification = NotificationFactory::new()->create(['notifiable_id' => $user->id]);

    expect($user->unreadNotifications()->count())->toBe(1);

    $notification->markAsRead();

    expect($user->unreadNotifications()->count())->toBe(0)
        ->and($user->notifications()->count())->toBe(2);
});

test('el seeder avisa al dueño del listing, sin inventar municipios', function () {
    $this->seed(DatabaseSeeder::class);
    $municipalities = DB::table('municipalities')->count();

    $this->seed(NotificationSeeder::class);

    $proposal = Proposal::sole();
    $unread = DatabaseNotification::query()->whereNull('read_at')->sole();

    $this->assertDatabaseCount('notifications', 2);
    $this->assertDatabaseCount('municipalities', $municipalities);
    expect($unread->notifiable_id)->toEqual($proposal->listing->user_id)
        ->and($unread->data['proposal_id'])->toBe($proposal->id);
});
