<?php

use App\Models\Report;
use App\Models\User;
use Carbon\CarbonInterface;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ReportSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

test('un reporte nuevo está pendiente y sin resolver', function () {
    $report = Report::factory()->create()->refresh();

    expect($report->status)->toBe('pending')
        ->and($report->action)->toBeNull()
        ->and($report->resolution_note)->toBeNull()
        ->and($report->resolved_at)->toBeNull()
        ->and($report->moderator)->toBeNull();
});

test('un reporte conoce a quien lo envía, al reportado y al moderador', function () {
    [$reporter, $reported, $moderator] = User::factory()->count(3)->create();

    $report = Report::factory()->create([
        'reporter_id' => $reporter->id,
        'reported_user_id' => $reported->id,
        'moderator_id' => $moderator->id,
        'resolved_at' => now(),
    ])->refresh();

    expect($report->reporter->is($reporter))->toBeTrue()
        ->and($report->reportedUser->is($reported))->toBeTrue()
        ->and($report->reported_id)->toBe($reported->id)
        ->and($report->moderator->is($moderator))->toBeTrue()
        ->and($report->resolved_at)->toBeInstanceOf(CarbonInterface::class);
});

test('un usuario distingue los reportes que envía de los que recibe', function () {
    [$reporter, $reported] = User::factory()->count(2)->create();
    $report = Report::factory()->create(['reporter_id' => $reporter->id, 'reported_user_id' => $reported->id]);

    expect($reporter->sentReports->modelKeys())->toBe([$report->id])
        ->and($reporter->receivedReports)->toBeEmpty()
        ->and($reported->receivedReports->modelKeys())->toBe([$report->id])
        ->and($reported->sentReports)->toBeEmpty();
});

test('quien reporta no puede resolver su propio reporte al enviarlo', function () {
    $report = new Report(['reason' => 'spam', 'status' => 'resolved', 'action' => 'suspend', 'moderator_id' => 1]);

    expect($report->reason)->toBe('spam')
        ->and($report->status)->toBe('pending')
        ->and($report->action)->toBeNull()
        ->and($report->moderator_id)->toBeNull();
});

test('no se puede borrar a un usuario que tiene reportes', function () {
    $report = Report::factory()->create();

    // En una transacción: si no, el error dejaría inservible la del propio test
    expect(fn () => DB::transaction(fn () => $report->reportedUser->delete()))->toThrow(QueryException::class);

    $this->assertModelExists($report->reportedUser);
});

test('el seeder crea los reportes sin inventar municipios', function () {
    $this->seed(DatabaseSeeder::class);
    $municipalities = DB::table('municipalities')->count();

    $this->seed(ReportSeeder::class);

    $this->assertDatabaseCount('reports', 5);
    $this->assertDatabaseCount('municipalities', $municipalities);
});
