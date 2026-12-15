<?php

use App\Models\Company;
use App\Models\User;

test('the code is published under the source-available license, not an open one', function () {
    $license = file_get_contents(base_path('LICENSE'));
    $composer = json_decode(file_get_contents(base_path('composer.json')), true);

    expect($license)->toContain('Copyright (c) 2026 Abd Al-Rahman Al-Azhari')
        ->and($license)->toContain('All rights reserved')
        ->and($license)->toContain('جميع الحقوق محفوظة')
        ->and($composer['license'])->toBe('proprietary');
});

test('every kind of page names its author and carries the build reference', function () {
    $marks = fn ($response) => $response
        ->assertSee('<meta name="author" content="عبد الرحمن الأزهري">', false)
        ->assertSee('<meta name="generator" content="WMS '.config('wms.build').'">', false);

    $marks($this->get('/login')->assertOk()->assertSee('تطوير عبد الرحمن الأزهري'));
    $marks($this->get('/no-such-page')->assertNotFound());

    $owner = User::factory()->for(Company::factory())->create();
    $marks($this->actingAs($owner)->get('/dashboard')->assertOk());
});

test('the build reference sits in the PHP, CSS and JS sources as well', function () {
    $build = config('wms.build');

    expect($build)->toMatch('/^wms-[0-9a-f]{16}$/');

    foreach (['app/Support/Money.php', 'resources/css/app.css', 'resources/js/app.js'] as $file) {
        expect(file_get_contents(base_path($file)))->toContain($build);
    }
});
