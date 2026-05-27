<?php
namespace App\Actions;

use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class CreateIdea {

    public function __construct(#[CurrentUser()] protected User $user)
    {
        $this->user = $user;
    }

    public function handle(array $attributes) 
    {
        $data = collect($attributes)->only([
            'title', 'description', 'status', 'links',
        ])->toArray();

        if ($attributes['image'] ?? false) {
            $data['image_path'] = $attributes['image']->store('ideas', 'public');
        }
    
        $steps = collect($attributes['steps'] ?? [])->map(fn($step) => ['description' => $step]);
    
        DB::transaction(function () use ($data, $steps) {
            $idea = $this->user->ideas()->create($data);
            $idea->steps()->createMany($steps);
        });
    }
}