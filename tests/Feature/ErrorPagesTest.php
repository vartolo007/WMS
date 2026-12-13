<?php

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Route;

test('every error page is Arabic, right to left, and renders without a signed-in user', function (int $code, string $title) {
    $html = view("errors.{$code}")->render();

    expect($html)->toContain('lang="ar" dir="rtl"')
        ->and($html)->toContain((string) $code)
        ->and($html)->toContain($title)
        ->and($html)->not->toContain('Not Found')
        ->and($html)->not->toContain('Server Error');
})->with([
    [403, 'ما عندك صلاحية لهالصفحة'],
    [404, 'الصفحة مش موجودة'],
    [419, 'انتهت صلاحية الصفحة'],
    [429, 'محاولات كتير ورا بعض'],
    [500, 'صار خطأ بالنظام'],
    [503, 'المنصة تحت الصيانة'],
]);

test('a missing page and a forbidden page answer in Arabic', function () {
    $this->get('/no-such-page')->assertNotFound()->assertSee('الصفحة مش موجودة');

    $company = Company::factory()->create(['primary_color' => '#0F766E']);
    $warehouse = User::factory()->warehouse()->for($company)->create();

    // a warehouse user may not open the company settings; the page wears the company colour
    $this->actingAs($warehouse)->get('/settings')
        ->assertForbidden()
        ->assertSee('ما عندك صلاحية لهالصفحة')
        ->assertSee('--color-primary: #0F766E', false);
});

test('links stay http unless the proxy is trusted, then follow the forwarded https scheme and host', function () {
    // What the app believes about the request: secure or not, and the root of the links it builds.
    Route::get('/_proxy-probe', fn () => (request()->isSecure() ? 'secure ' : 'plain ').url('/movements'));
    $forwarded = ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'wms.example.com', 'X-Forwarded-Port' => '443'];
    $probe = fn (string $ip) => $this->withServerVariables(['REMOTE_ADDR' => $ip])->withHeaders($forwarded)->get('http://localhost/_proxy-probe')->getContent();

    config(['wms.trusted_proxies' => null]);
    expect($probe('10.0.0.6'))->toBe('plain http://localhost/movements');

    config(['wms.trusted_proxies' => '*']);
    expect($probe('10.0.0.6'))->toBe('secure https://wms.example.com/movements');

    // a list of proxies trusts only those addresses
    config(['wms.trusted_proxies' => '10.0.0.5, 10.0.0.6']);
    expect($probe('10.0.0.9'))->toBe('plain http://localhost/movements')
        ->and($probe('10.0.0.6'))->toBe('secure https://wms.example.com/movements');
});
