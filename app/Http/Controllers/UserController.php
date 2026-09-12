<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class UserController extends Controller
{
    public function welcome(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            Mail::to($user)
                ->queue((new WelcomeMail($user))->afterCommit()->onQueue('emails'));
        } catch (Throwable $exception) {
            Log::error('Welcome email could not be queued.', [
                'user_id' => $user->getKey(),
                'email' => $user->email,
                'exception' => $exception,
            ]);

            return redirect()->route('produits.index')
                ->with('error', 'Le message de bienvenue n’a pas pu être mis en file d’attente.');
        }

        return redirect()->route('produits.index')
            ->with('success', 'E-mail de bienvenue ajouté à la file d’attente.');
    }
}
