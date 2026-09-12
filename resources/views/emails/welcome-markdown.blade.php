<x-mail::message>
# Bonjour {{ $user->name }} 👋

Bienvenue sur notre plateforme !

Nous sommes heureux de vous compter parmi nous.

<x-mail::button :url="url('/profil')">
Accéder à mon profil
</x-mail::button>

Merci,<br>
{{ config('app.name') }}
</x-mail::message>
