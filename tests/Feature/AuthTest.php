<?php

use App\Models\User;

use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\post;

it('lets a new cook signup', function () {
    post(route('guest.register'), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect('/');

    assertAuthenticated();
    expect(User::where('email', 'john@example.com')->exists())->toBeTrue();
});

it('logs a cook in with the right password', function () {
    $user = User::factory()->create();

    post(route('guest.login'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect('/');

    assertAuthenticatedAs($user);
});

it('refuses the wrong password', function () {
    $user = User::factory()->create();

    post(route('guest.login'), ['email' => $user->email, 'password' => 'wrong-password'])
        ->assertSessionHasErrors('email');

    assertGuest();
});
