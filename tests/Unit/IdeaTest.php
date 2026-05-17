<?php

use App\Models\Idea;
use App\Models\User;
use App\Models\Step;
use Illuminate\Database\Eloquent\Collection;

test('it belongs to a user', function () {
    $idea = Idea::factory()->create();

    expect($idea->user)->toBeInstanceOf(User::class);
});

test('it can have steps', function () {
    $idea = Idea::factory()->create();
    expect($idea->steps)->toBeEmpty();

    $idea->steps()->create([
        'description' => 'Do that thing',
        'completed' => false,
    ]);

    expect($idea->fresh()->steps)->toHaveCount(1);
});