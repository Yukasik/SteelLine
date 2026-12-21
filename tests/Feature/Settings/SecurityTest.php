<?php

use App\Models\User;
use Laravel\Fortify\Features;

test('security settings page can be rendered', function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->get(route('security.edit'));

    $response->assertOk();

    $response->assertSee('Ключи доступа (Passkeys)');
    $response->assertSee('Ключей доступа пока нет');
    $response->assertSee('Двухфакторная аутентификация');
    $response->assertSee('Включить 2FA');
});

test('security settings page renders without two factor when feature is disabled', function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    config(['fortify.features' => []]);

    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->get(route('security.edit'));

    $response
        ->assertOk()
        ->assertDontSee('Включить 2FA');
});
