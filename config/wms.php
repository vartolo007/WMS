<?php

return [

    /*
    | Build reference of this code base, printed in every page's <meta name="generator">.
    */
    'build' => 'wms-1800869ffc519b52',

    /*
    | Trial period length in days for newly registered companies (SRS FR-01, Q4).
    */
    'trial_days' => (int) (env('WMS_TRIAL_DAYS') ?: 14),

    /*
    | A product with stock and no sale for this many days counts as stagnant on the dashboards (SRS 3.7).
    | The stagnant report takes its own period from its filter.
    */
    'stagnant_days' => (int) (env('WMS_STAGNANT_DAYS') ?: 60),

    /*
    | Daily database backup (SRS 4.8) — see BackupService and the README.
    | path: where the .sql.gz archives go (default storage/app/backups; keep it outside `public`); keep_days: archives older than this are
    | deleted (the newest always stays); mysqldump / mysql: the client binaries (on XAMPP for Windows:
    | C:\xampp\mysql\bin\mysqldump.exe); restore_database: the scratch database of the weekly restore check.
    | Throughout this file a key written in .env with an empty value (KEY=) means "use the default", not 0 or "".
    */
    'backup' => [
        'path' => env('WMS_BACKUP_PATH'), // default: storage/app/backups
        'keep_days' => (int) (env('WMS_BACKUP_KEEP_DAYS') ?: 14),
        'mysqldump' => env('WMS_MYSQLDUMP_PATH') ?: 'mysqldump',
        'mysql' => env('WMS_MYSQL_PATH'),
        'restore_database' => env('WMS_BACKUP_RESTORE_DATABASE') ?: (env('DB_DATABASE') ?: 'wms').'_restore_check',
    ],

    /*
    | Approved primary colours (SRS FR-25, T15). All are readable with white text.
    | A company's primary_color must be one of these values.
    */
    'palette' => [
        '#1F4E79',
        '#2E75B6',
        '#0F766E',
        '#15803D',
        '#B45309',
        '#B91C1C',
        '#7E22CE',
        '#374151',
    ],

    'default_color' => '#1F4E79',

    /*
    | Approved product units (SRS FR-07, 13.2.14). The key is what products.unit stores;
    | allows_fraction decides whether quantities may have decimals (up to 3).
    */
    'units' => [
        'liter' => ['label' => 'لتر', 'allows_fraction' => true],
        'kilo' => ['label' => 'كيلو', 'allows_fraction' => true],
        'box' => ['label' => 'علبة', 'allows_fraction' => false],
        'piece' => ['label' => 'قطعة', 'allows_fraction' => false],
    ],

    /*
    | How company owners reach the platform owner: the trial card on the dashboard and the suspended page
    | (SRS FR-03). Set in .env, never here: the repository is public, and a value left empty is not shown.
    */
    'support' => [
        'phone' => env('WMS_SUPPORT_PHONE'),
        'email' => env('WMS_SUPPORT_EMAIL'),
        'hours' => env('WMS_SUPPORT_HOURS'),
    ],

    /*
    | Proxies whose X-Forwarded-* headers are trusted, for HTTPS behind a load balancer or Cloudflare:
    | "*" for any proxy, or a comma-separated list of their IPs. Empty (default) trusts none.
    */
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    /*
    | Platform owner (super admin) created by SuperAdminSeeder.
    */
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
