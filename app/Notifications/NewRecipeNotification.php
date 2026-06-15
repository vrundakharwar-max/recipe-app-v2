<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewRecipeNotification extends Notification
{
    use Queueable;

    public $recipe;

    public function __construct($recipe)
    {
        $this->recipe = $recipe;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'New Recipe',
            'message' => $this->recipe->user->name .
                         ' uploaded new recipe "' .
                         $this->recipe->title . '"',
            'recipe_id' => $this->recipe->id,
        ];
    }
}