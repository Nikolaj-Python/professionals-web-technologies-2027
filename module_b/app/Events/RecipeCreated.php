<?php

namespace App\Events;

use App\Models\Recipe;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RecipeCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Recipe $recipe)
    {
    }

    public function broadcastOn(): array
    {
        return [new Channel('recipes')];
    }

    public function broadcastAs(): string
    {
        return 'new_recipe';
    }

    public function broadcastWith(): array
    {
        return [
            'type' => 'new_recipe',
            'recipe' => [
                'id' => $this->recipe->id,
                'title' => $this->recipe->title,
                'description' => \Illuminate\Support\Str::limit($this->recipe->description, 100),
            ],
        ];
    }
}
