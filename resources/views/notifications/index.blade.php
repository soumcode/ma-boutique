@extends('layouts.app')

@section('content')

    <h1>Notifications {{ $unreadCount }}</h1>

@foreach ($notifications as $notification)

    <div>

        <p>
            {{ $notification->data['message'] }}
        </p>

        @if ($notification->read_at === null)

            <a href="{{ route('notifications.read', $notification->id) }}">
                Marquer comme lu
            </a>

        @else

            <span>Lu ✓</span>

        @endif

        <form method="POST" action="{{ route('notifications.readAll') }}">
    @csrf

    <button type="submit">
        Tout marquer comme lu
    </button>
</form>

    </div>

@endforeach
@endsection
