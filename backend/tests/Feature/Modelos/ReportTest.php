<?php

use App\Models\Report;
use App\Models\User;
use Carbon\CarbonInterface;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ReportSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

test('un reporte nuevo está pendiente y sin resolver', function () {
    $reporte = Report::factory()->create()->refresh();

    expect($reporte->status)->toBe('pendiente')
        ->and($reporte->action)->toBeNull()
        ->and($reporte->resolution_note)->toBeNull()
        ->and($reporte->resolved_at)->toBeNull()
        ->and($reporte->moderator)->toBeNull();
});

test('un reporte conoce a quien lo envía, al reportado y al moderador', function () {
    [$denunciante, $reportado, $moderador] = User::factory()->count(3)->create();

    $reporte = Report::factory()->create([
        'reporter_id' => $denunciante->id,
        'reported_user_id' => $reportado->id,
        'moderator_id' => $moderador->id,
        'resolved_at' => now(),
    ])->refresh();

    expect($reporte->reporter->is($denunciante))->toBeTrue()
        ->and($reporte->reportedUser->is($reportado))->toBeTrue()
        ->and($reporte->reported_id)->toBe($reportado->id)
        ->and($reporte->moderator->is($moderador))->toBeTrue()
        ->and($reporte->resolved_at)->toBeInstanceOf(CarbonInterface::class);
});

test('un usuario distingue los reportes que envía de los que recibe', function () {
    [$denunciante, $reportado] = User::factory()->count(2)->create();
    $reporte = Report::factory()->create(['reporter_id' => $denunciante->id, 'reported_user_id' => $reportado->id]);

    expect($denunciante->sentReports->modelKeys())->toBe([$reporte->id])
        ->and($denunciante->receivedReports)->toBeEmpty()
        ->and($reportado->receivedReports->modelKeys())->toBe([$reporte->id])
        ->and($reportado->sentReports)->toBeEmpty();
});

test('quien reporta no puede resolver su propio reporte al enviarlo', function () {
    $reporte = new Report(['reason' => 'spam', 'status' => 'resuelto', 'action' => 'suspender', 'moderator_id' => 1]);

    expect($reporte->reason)->toBe('spam')
        ->and($reporte->status)->toBe('pendiente')
        ->and($reporte->action)->toBeNull()
        ->and($reporte->moderator_id)->toBeNull();
});

test('no se puede borrar a un usuario que tiene reportes', function () {
    $reporte = Report::factory()->create();

    // En una transacción: si no, el error dejaría inservible la del propio test
    expect(fn () => DB::transaction(fn () => $reporte->reportedUser->delete()))->toThrow(QueryException::class);

    $this->assertModelExists($reporte->reportedUser);
});

test('el seeder crea los reportes sin inventar municipios', function () {
    $this->seed(DatabaseSeeder::class);
    $municipios = DB::table('municipalities')->count();

    $this->seed(ReportSeeder::class);

    $this->assertDatabaseCount('reports', 5);
    $this->assertDatabaseCount('municipalities', $municipios);
});
