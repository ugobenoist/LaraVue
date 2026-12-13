<?php

use App\Models\ApiKey;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Str;

test('returns 401 when no api key is provided', function () {
    $this->getJson('/api/tracks')->assertUnauthorized();
});

test('returns visible tracks when the api key is valid', function () {
    $user = User::factory()->create();
    $apiKey = ApiKey::create([
        'uuid' => 'key-'.Str::uuid(),
        'user_id' => $user->id,
        'name' => 'Postman',
        'key' => Str::random(40),
    ]);

    $visible = Track::factory()->create(['display' => true]);
    Track::factory()->create(['display' => false]);

    $this->getJson('/api/tracks', ['X-API-KEY' => $apiKey->key])
        ->assertOk()
        ->assertJsonFragment(['uuid' => $visible->uuid])
        ->assertJsonMissing(['uuid' => Track::where('display', false)->first()->uuid]);
});

test('returns only the owner playlists', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $apiKey = ApiKey::create([
        'uuid' => 'key-'.Str::uuid(),
        'user_id' => $user->id,
        'name' => 'Postman',
        'key' => Str::random(40),
    ]);

    $playlist = Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $user->id,
        'title' => 'Mine',
    ]);

    Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $other->id,
        'title' => 'Other',
    ]);

    $this->getJson('/api/playlists', ['X-API-KEY' => $apiKey->key])
        ->assertOk()
        ->assertJsonFragment(['title' => 'Mine'])
        ->assertJsonMissing(['title' => 'Other']);

    $this->getJson('/api/playlists/'.$playlist->uuid, ['X-API-KEY' => $apiKey->key])
        ->assertOk()
        ->assertJsonFragment(['title' => 'Mine']);
});
