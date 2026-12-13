<?php

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Support\Str;

test('guests cannot view api keys', function () {
    $this->get(route('api-keys.index'))->assertRedirect(route('login'));
});

test('users can view their api keys', function () {
    $user = User::factory()->create();

    $this->withoutVite()
        ->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('ApiKeys/Index'));
});

test('users can create an api key', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('api-keys.store'), ['name' => 'Postman'])
        ->assertRedirect(route('api-keys.index'));

    $this->assertDatabaseHas('table_api_keys', [
        'user_id' => $user->id,
        'name' => 'Postman',
    ]);
});

test('users can delete their api key', function () {
    $user = User::factory()->create();
    $apiKey = ApiKey::create([
        'uuid' => 'key-'.Str::uuid(),
        'user_id' => $user->id,
        'name' => 'Postman',
        'key' => Str::random(40),
    ]);

    $this->actingAs($user)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertRedirect();

    $this->assertDatabaseMissing('table_api_keys', ['id' => $apiKey->id]);
});
