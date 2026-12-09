<?php

use App\Models\User;

test('guests are redirected to the login page for all admin routes', function (string $routeName) {
    $response = $this->get(route($routeName));
    $response->assertRedirect(route('login'));
})->with([
    'admin.dashboard',
    'admin.projects',
    'admin.certificates',
    'admin.experience',
    'admin.skills',
    'admin.messages',
]);

test('authenticated users can visit all admin pages', function (string $routeName) {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route($routeName));
    $response->assertOk()
        ->assertDontSee('comic-shadow')
        ->assertDontSee('The Comic Chronicle');
})->with([
    'admin.dashboard',
    'admin.projects',
    'admin.certificates',
    'admin.experience',
    'admin.skills',
    'admin.messages',
]);

test('login page uses citrus liquid glass layout', function () {
    $response = $this->get(route('login'));
    $response->assertOk()
        ->assertSee('Nurhasan · Admin Access')
        ->assertDontSee('Chronicle Access')
        ->assertDontSee('auth-kicker');
});
