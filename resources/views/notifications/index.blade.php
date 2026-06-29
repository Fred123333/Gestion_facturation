@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        @if (auth()->user()->unreadNotifications->count())
            <form method="POST" action="{{ route('notifications.read-all') }}">@csrf
                <button class="btn btn-soft btn-sm"><i class="bi bi-check2-all me-1"></i>Tout marquer comme lu</button>
            </form>
        @endif
    </div>

    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($notifications as $note)
                <div class="list-group-item d-flex justify-content-between align-items-start gap-3 @if(is_null($note->read_at)) unread-note @endif">
                    <div class="d-flex gap-3">
                        <div class="note-icon"><i class="bi bi-{{ $note->data['icon'] ?? 'bell' }}"></i></div>
                        <div>
                            <div class="fw-semibold">{{ $note->data['title'] ?? 'Notification' }}</div>
                            <div class="text-muted-2 small">{{ $note->data['message'] ?? '' }}</div>
                            <div class="text-muted-2" style="font-size:.75rem;">{{ $note->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if (! empty($note->data['url']))
                            <a href="{{ $note->data['url'] }}" class="btn btn-soft btn-sm">Voir</a>
                        @endif
                        @if (is_null($note->read_at))
                            <form method="POST" action="{{ route('notifications.read', $note->id) }}">@csrf
                                <button class="btn btn-soft btn-sm" title="Marquer comme lu"><i class="bi bi-check2"></i></button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state py-5"><i class="bi bi-bell-slash d-block mb-2"></i>Aucune notification</div>
            @endforelse
        </div>
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
@endsection
