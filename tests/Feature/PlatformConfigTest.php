<?php

use Illuminate\Support\Arr;

test('a platform key written empty in .env means its default, never 0 days or an empty name', function () {
    $keys = ['WMS_TRIAL_DAYS', 'WMS_STAGNANT_DAYS', 'WMS_BACKUP_KEEP_DAYS', 'WMS_MYSQLDUMP_PATH', 'WMS_BACKUP_RESTORE_DATABASE', 'TRUSTED_PROXIES'];
    $saved = [];

    foreach ($keys as $key) {
        $saved[$key] = [$_ENV[$key] ?? null, $_SERVER[$key] ?? null, getenv($key)];
        $_ENV[$key] = $_SERVER[$key] = '';
        putenv("{$key}=");
    }

    try {
        $config = require config_path('wms.php');
    } finally {
        foreach ($saved as $key => [$env, $server, $process]) {
            $env === null ? Arr::forget($_ENV, $key) : $_ENV[$key] = $env;
            $server === null ? Arr::forget($_SERVER, $key) : $_SERVER[$key] = $server;
            putenv($process === false ? $key : "{$key}={$process}");
        }
    }

    expect($config['trial_days'])->toBe(14)
        ->and($config['stagnant_days'])->toBe(60)
        ->and($config['backup']['keep_days'])->toBe(14)
        ->and($config['backup']['mysqldump'])->toBe('mysqldump')
        ->and($config['backup']['restore_database'])->toEndWith('_restore_check')
        ->and($config['backup']['restore_database'])->not->toBe('_restore_check');
});
