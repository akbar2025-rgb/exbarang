@extends('layouts.app')
@section('title', 'Chat Bot — exbarang.id')
@section('content')
<div class="chatbot-page">
    <div class="container" style="max-width:800px;">
        <div class="chatbot-header">
            <div class="chatbot-avatar"><i class="fas fa-robot"></i></div>
            <div>
                <h1>exbarang Bot</h1>
                <p>Asisten virtual AI — siap membantu 24/7</p>
            </div>
            <span class="chatbot-status"><span class="status-dot"></span> Online</span>
        </div>

        <div class="chatbot-container">
            <div class="chatbot-messages" id="botMessages">
                <div class="chatbot-msg bot">
                    <div class="chatbot-msg-avatar"><i class="fas fa-robot"></i></div>
                    <div class="chatbot-msg-content">
                        Halo! 👋 Saya exbarang Bot — asisten AI yang dinamis & interaktif!
                        <ul style="margin-top:0.5rem;padding-left:1.2rem;">
                            <li>🎯 Rekomendasi produk pilihan</li>
                            <li>🎲 Surprise product acak</li>
                            <li>💰 Cek produk termurah</li>
                            <li>💡 Tips belanja & jualan</li>
                            <li>🧠 Quiz & trivia seru</li>
                            <li>🎰 Game lucky spin</li>
                            <li>🔮 Ramalan zodiak belanja</li>
                            <li>📖 Cerita & motivasi</li>
                            <li>😄 Joke random</li>
                            <li>📦 Status & tracking pesanan</li>
                        </ul>
                        Ketik <strong>"menu"</strong> untuk semua fitur atau langsung <strong>ngobrol bebas</strong> — saya bisa bahas apa saja! 😊
                    </div>
                </div>
                @foreach($messages as $msg)
                <div class="chatbot-msg {{ $loop->iteration % 2 === 0 ? 'bot' : 'user' }}">
                    @if($loop->iteration % 2 === 0)
                    <div class="chatbot-msg-avatar"><i class="fas fa-robot"></i></div>
                    @endif
                    <div class="chatbot-msg-content">{!! nl2br(e($msg->message)) !!}</div>
                </div>
                @endforeach
            </div>

            <div class="chatbot-suggestions">
                <button class="suggestion-chip" onclick="sendSuggestion('rekomendasi')"><i class="fas fa-magic"></i> Rekomendasi</button>
                <button class="suggestion-chip" onclick="sendSuggestion('acak')"><i class="fas fa-dice"></i> Surprise!</button>
                <button class="suggestion-chip" onclick="sendSuggestion('deal')"><i class="fas fa-tags"></i> Termurah</button>
                <button class="suggestion-chip" onclick="sendSuggestion('quiz')"><i class="fas fa-brain"></i> Quiz</button>
                <button class="suggestion-chip" onclick="sendSuggestion('motivasi')"><i class="fas fa-fire"></i> Motivasi</button>
                <button class="suggestion-chip" onclick="sendSuggestion('zodiak')"><i class="fas fa-star"></i> Zodiak</button>
                <button class="suggestion-chip" onclick="sendSuggestion('cerita')"><i class="fas fa-book"></i> Cerita</button>
                <button class="suggestion-chip" onclick="sendSuggestion('game')"><i class="fas fa-gamepad"></i> Game</button>
                <button class="suggestion-chip" onclick="sendSuggestion('tips')"><i class="fas fa-lightbulb"></i> Tips</button>
                <button class="suggestion-chip" onclick="sendSuggestion('joke')"><i class="fas fa-laugh"></i> Joke</button>
                <button class="suggestion-chip" onclick="sendSuggestion('fakta')"><i class="fas fa-leaf"></i> Fun Fact</button>
                <button class="suggestion-chip" onclick="sendSuggestion('Status pesanan')"><i class="fas fa-box"></i> Pesanan</button>
                <button class="suggestion-chip" onclick="sendSuggestion('menu')"><i class="fas fa-bars"></i> Menu</button>
            </div>

            <form class="chatbot-input-area" id="botForm">
                @csrf
                <input type="text" name="message" id="botInput" class="form-input" placeholder="Ketik pesan..." autocomplete="off" autofocus>
                <button type="submit" class="btn btn-primary" id="botSendBtn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
var botForm = document.getElementById('botForm');
var botInput = document.getElementById('botInput');
var botMessages = document.getElementById('botMessages');
var botSendBtn = document.getElementById('botSendBtn');

botForm.addEventListener('submit', function(e) {
    e.preventDefault();
    sendMessage(botInput.value);
});

function sendSuggestion(text) {
    botInput.value = text;
    sendMessage(text);
}

function sendMessage(text) {
    if (!text.trim()) return;

    // Add user message
    var userDiv = document.createElement('div');
    userDiv.className = 'chatbot-msg user';
    userDiv.innerHTML = '<div class="chatbot-msg-content">' + escapeHtml(text) + '</div>';
    botMessages.appendChild(userDiv);

    botInput.value = '';
    botSendBtn.disabled = true;
    botSendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    // Scroll to bottom
    botMessages.scrollTop = botMessages.scrollHeight;

    // Send to server
    fetch('{{ route("chatbot.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ message: text })
    })
    .then(res => res.json())
    .then(data => {
        // Add bot response with typing delay
        setTimeout(function() {
            var botDiv = document.createElement('div');
            botDiv.className = 'chatbot-msg bot';
            botDiv.innerHTML = '<div class="chatbot-msg-avatar"><i class="fas fa-robot"></i></div><div class="chatbot-msg-content">' + nl2br(escapeHtml(data.response)) + '</div>';
            botMessages.appendChild(botDiv);
            botMessages.scrollTop = botMessages.scrollHeight;
        }, 500);
    })
    .catch(err => {
        var botDiv = document.createElement('div');
        botDiv.className = 'chatbot-msg bot';
        botDiv.innerHTML = '<div class="chatbot-msg-avatar"><i class="fas fa-robot"></i></div><div class="chatbot-msg-content">Maaf, terjadi kesalahan. Coba lagi ya! 🙏</div>';
        botMessages.appendChild(botDiv);
        botMessages.scrollTop = botMessages.scrollHeight;
    })
    .finally(() => {
        botSendBtn.disabled = false;
        botSendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        botInput.focus();
    });
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function nl2br(text) {
    return text.replace(/\n/g, '<br>');
}

// Auto scroll on load
botMessages.scrollTop = botMessages.scrollHeight;
</script>
@endsection
