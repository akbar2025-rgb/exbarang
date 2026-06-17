@extends('layouts.app')
@section('title', 'Chat — exbarang.id')
@section('content')
<div class="chat-page"><div class="container">
    <div class="chat-container">
        <div class="chat-sidebar">
            <div class="chat-sidebar-header"><i class="fas fa-comment-dots"></i> Chat</div>
            @forelse($conversations as $partnerId => $lastMsg)
            @php $partner = $lastMsg->sender_id === auth()->id() ? $lastMsg->receiver : $lastMsg->sender; @endphp
            <a href="{{ route('chat.index', ['user' => $partner->id]) }}" class="chat-contact {{ $selectedUser && $selectedUser->id === $partner->id ? 'active' : '' }}">
                <div class="user-avatar-sm">{{ strtoupper(substr($partner->name, 0, 1)) }}</div>
                <div style="flex:1;min-width:0;"><div style="font-weight:600;font-size:0.9rem;">{{ $partner->name }}</div><div style="font-size:0.75rem;color:var(--text-muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ Str::limit($lastMsg->message, 30) }}</div></div>
            </a>
            @empty
            <div style="padding:2rem;text-align:center;color:var(--text-muted);font-size:0.85rem;">Belum ada percakapan</div>
            @endforelse
        </div>
        <div class="chat-main">
            @if($selectedUser)
            <div style="padding:1rem 1.5rem;border-bottom:1px solid var(--border-color);display:flex;align-items:center;gap:0.75rem;">
                <div class="user-avatar-sm">{{ strtoupper(substr($selectedUser->name, 0, 1)) }}</div>
                <div><div style="font-weight:600;">{{ $selectedUser->name }}</div><div style="font-size:0.75rem;color:var(--text-muted);">{{ $selectedUser->city }}</div></div>
            </div>
            <div class="chat-messages">
                @foreach($messages as $msg)
                <div class="chat-message {{ $msg->sender_id === auth()->id() ? 'sent' : 'received' }}">
                    {{ $msg->message }}
                    <div class="chat-message-time">{{ $msg->created_at->format('H:i') }}</div>
                </div>
                @endforeach
            </div>
            <form action="{{ route('chat.store') }}" method="POST" class="chat-input-area">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $selectedUser->id }}">
                <input type="text" name="message" class="form-input" placeholder="Ketik pesan..." required autofocus>
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
            </form>
            @else
            <div class="empty-state" style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;"><i class="fas fa-comment-dots"></i><h3>Pilih percakapan</h3><p>Pilih kontak di sidebar untuk memulai chat.</p></div>
            @endif
        </div>
    </div>
</div></div>
@endsection
