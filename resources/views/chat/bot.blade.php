<!DOCTYPE html>
<html>
<head>
    <title>Chat Bot</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0f2f5;
        }
        .chat-box {
            height: 70vh;
            overflow-y: auto;
            background: #fff;
            padding: 15px;
            border-radius: 15px;
        }
        .bubble {
            max-width: 75%;
            padding: 10px 15px;
            border-radius: 15px;
            margin-bottom: 10px;
        }
        .user {
            background: #4CAF50;
            color: #fff;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }
        .bot {
            background: #eee;
            color: #000;
            margin-right: auto;
            border-bottom-left-radius: 0;
        }.quick-reply {
    border-radius: 20px;
    padding: 6px 14px;
    transition: all 0.2s;
}
.quick-reply:hover {
    background-color: #4CAF50;
    color: white;
}

    </style>
</head>

<body>
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white text-center">
            🤖 Chat Bot
        </div>

        <div class="card-body chat-box" id="chat-box">
            @foreach($messages as $msg)
                <div class="d-flex {{ $msg->sender_id == $userId ? 'justify-content-end' : 'justify-content-start' }}">
                    <div class="bubble {{ $msg->sender_id == $userId ? 'user' : 'bot' }}">
                        {{ $msg->message }}
                    </div>
                </div>
            @endforeach
        </div>
<div class="p-3 border-top bg-light">
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-success btn-sm quick-reply" data-text="Apa itu Ecocash">
            Apa itu Ecocash
        </button>

        <button class="btn btn-outline-success btn-sm quick-reply" data-text="Panduan aplikasi">
            Panduan aplikasi
        </button>

        <button class="btn btn-outline-success btn-sm quick-reply" data-text="Sampah daur ulang">
            Sampah daur ulang
        </button>

        <button class="btn btn-outline-success btn-sm quick-reply" data-text="Cara lapor masalah">
            Cara lapor masalah
        </button>
    </div>
</div>

        <div class="card-footer">
            <form id="chat-form" class="d-flex gap-2">
                @csrf
                <input type="text" name="message" class="form-control" placeholder="Tulis pesan..." required>
                <button class="btn btn-success">Kirim</button>
            </form>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.quick-reply').forEach(btn => {
    btn.addEventListener('click', function () {
        sendMessage(this.dataset.text);
    });
});

function sendMessage(text) {
    fetch('/chat-bot/send', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ message: text })
    }).then(() => loadMessages());
}
</script>

<script>
document.getElementById('chat-form').addEventListener('submit', function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch('/chat-bot/send', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
        },
        body: formData
    }).then(() => {
        this.message.value = '';
        loadMessages();
    });
});

function loadMessages() {
    fetch('/chat-bot/fetch')
        .then(res => res.json())
        .then(data => {
            let box = document.getElementById('chat-box');
            box.innerHTML = '';

            data.forEach(msg => {
                let side = msg.sender_id == {{ $userId }} ? 'justify-content-end' : 'justify-content-start';
                let type = msg.sender_id == {{ $userId }} ? 'user' : 'bot';

                box.innerHTML += `
                    <div class="d-flex ${side}">
                        <div class="bubble ${type}">
                            ${msg.message}
                        </div>
                    </div>
                `;
            });

            box.scrollTop = box.scrollHeight;
        });
}

setInterval(loadMessages, 2000);
</script>

</body>
</html>
