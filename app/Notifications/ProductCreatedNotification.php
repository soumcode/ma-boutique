<?php

namespace App\Notifications;

use App\Models\Produit;
use App\Notifications\Channels\CustomChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductCreatedNotification extends Notification
{
    use Queueable;

    public $tries = 3;

    public $backoff = 30;

    public function __construct(public Produit $produit)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database', CustomChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouveau produit créé')
            ->greeting('Bonjour')
            ->line('Un nouveau produit a été créé.')
            ->line('Produit: '.$this->produit->nom)
            ->line('Prix: '.number_format((float) $this->produit->prix, 2, ',', ' ').' FCFA')
            ->action('Voir le produit', url('/produits/'.$this->produit->id))
            ->line('Merci d\'utiliser notre application.');
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => 'Un nouveau produit a été crée',
            'produit_id' => $this->produit->id,
            'produit' => $this->produit->nom,
            'prix' => $this->produit->prix,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
