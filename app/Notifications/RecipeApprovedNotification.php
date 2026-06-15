<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class RecipeApprovedNotification extends Notification
{
     use Queueable;

    public $recipe;

    public function __construct($recipe)
    {
        $this->recipe = $recipe;
    }

   public function via($notifiable)
{
    return ['database', 'broadcast'];
}

    public function toArray($notifiable)
    {
        return [
            'title' => 'Recipe Approved',
            'message' => 'Your recipe "' . $this->recipe->title . '" has been approved.',
            'recipe_id' => $this->recipe->id,
        ];
    }
public function toBroadcast($notifiable)
{
    return new BroadcastMessage([
        'title' => 'Recipe Approved',
        'message' => 'Your recipe "' . $this->recipe->title . '" has been approved.',
        'recipe_id' => $this->recipe->id,
    ]);
}

  
}
