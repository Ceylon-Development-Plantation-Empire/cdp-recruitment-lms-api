<?php

use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

function authenticateWithTableExportPermission(bool $grantPermission = true): string
{
    $user = User::factory()->create([
        'username' => 'export_tester_' . uniqid(),
        'is_active' => true,
    ]);

    if ($grantPermission) {
        $permission = Permission::firstOrCreate([
            'name' => 'Table Export',
            'group_name' => 'Table Export Management Permissions',
            'guard_name' => 'api',
        ]);
        $user->givePermissionTo($permission);
    }

    return auth('api')->login($user);
}

it('denies table export routes to unauthenticated requests', function () {
    $this->getJson('/api/v1/export/tables')->assertStatus(401);
    $this->getJson('/api/v1/export/tables/countries/columns')->assertStatus(401);
    $this->getJson('/api/v1/export/countries')->assertStatus(401);
});

it('denies table export routes when user lacks Table Export permission', function () {
    $token = authenticateWithTableExportPermission(false);

    $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/export/tables')
        ->assertStatus(403);
});

it('lists exportable tables', function () {
    $token = authenticateWithTableExportPermission();

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/export/tables');

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonFragment(['id' => 'countries', 'name' => 'Countries'])
        ->assertJsonFragment(['id' => 'leads', 'name' => 'Leads']);
});

it('returns columns and row count for an exportable table', function () {
    Country::create([
        'name' => 'Sri Lanka',
        'code' => 'LK',
        'is_active' => true,
    ]);

    $token = authenticateWithTableExportPermission();

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/export/tables/countries/columns');

    $response->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('data.table', 'countries')
        ->assertJsonPath('data.name', 'Countries')
        ->assertJsonPath('data.rows_count', 1);

    expect($response->json('data.columns'))->toContain('name', 'code', 'is_active');
});

it('returns 404 for non-exportable tables on columns and export', function () {
    $token = authenticateWithTableExportPermission();

    $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/export/tables/migrations/columns')
        ->assertStatus(404);

    $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/export/migrations')
        ->assertStatus(404);
});

it('streams a UTF-8 BOM CSV export for an exportable table', function () {
    Country::create([
        'name' => 'Sri Lanka',
        'code' => 'LK',
        'is_active' => true,
    ]);

    $token = authenticateWithTableExportPermission();

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->get('/api/v1/export/countries');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    $content = $response->streamedContent();
    expect($content)->toStartWith("\xEF\xBB\xBF")
        ->toContain('Sri Lanka')
        ->toContain('LK');
});
