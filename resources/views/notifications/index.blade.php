@extends('layouts.app')
@section('title', 'Notifikasi')
@section('content')
<div class="bd-section-title">
    <span class="bd-emoji">🔔</span>
    <h3 class="mb-0">Notifikasi</h3>
</div>

<div class="list-group">
    @forelse($notifications as $notif)
        <div class="list-group-item mb-2 rounded" style="border-radius:14px;">
            <div class="d-flex justify-content-between">
                <strong>{{ $notif->title }}</strong>
                <span class="badge bg-{{ $notif->channel_used === 'whatsapp' ? 'success' : 'secondary' }}">
                    {{ $notif->channel_used === 'whatsapp' ? '📱 WhatsApp' : '🔔 Internal' }}
                </span>
            </div>
            <p class="mb-1">{{ $notif->body }}</p>
            <small class="bd-muted">{{ $notif->created_at->format('d-m-Y H:i') }}</small>
        </div>
    @empty
        <p class="text-muted">Belum ada notifikasi.</p>
    @endforelse
</div>

<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
