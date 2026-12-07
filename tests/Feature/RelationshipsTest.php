<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\QueryException;

it('lets a user follow another user', function () {
    [$a, $b] = User::factory(2)->create()->all();

    $a->following()->attach($b);

    expect($a->isFollowing($b))->toBeTrue()
        ->and($b->isFollowing($a))->toBeFalse()
        ->and($b->followers->pluck('id'))->toContain($a->id);
});

it('prevents duplicate follows at the database level', function () {
    [$a, $b] = User::factory(2)->create()->all();

    $a->following()->attach($b);
    $a->following()->attach($b);
})->throws(QueryException::class);

it('tracks likes on posts', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();

    $user->likedPosts()->attach($post);

    expect($post->likedBy()->count())->toBe(1);
});

it('shows a user profile by username', function () {
    $user = User::factory()->create(['username' => 'shail']);

    $this->get('/users/shail')
        ->assertOk()
        ->assertJsonPath('username', 'shail')
        ->assertJsonStructure(['posts_count', 'followers_count', 'following_count']);
});

it('returns 404 for an unknown username', function () {
    $this->get('/users/nobody')->assertNotFound();
});