<?php

namespace Tests\Feature;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UserEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_email_is_queued_for_authenticated_users(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/test-email');

        $response
            ->assertRedirect(route('produits.index', absolute: false))
            ->assertSessionHas('success', 'E-mail de bienvenue ajouté à la file d’attente.');

        Mail::assertQueued(WelcomeMail::class, function (WelcomeMail $mail) use ($user): bool {
            return $mail->user->is($user) && $mail->hasTo($user->email);
        });
    }
}
