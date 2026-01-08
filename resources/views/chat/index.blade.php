<!DOCTYPE html>
<html>
<head>
    <title>Chat Testing</title>
</head>
<body>

<h3>Chat dengan {{ $user->name }}</h3>

<div id="chat-box" style="height:400px;border:1px solid #ccc;overflow-y:scroll;padding:10px;">
    @foreach($messages as $msg)
        <div style="text-align: {{ $msg->sender_id == $senderId ? 'right' : 'left' }}">
            <span style="
                display:inline-block;
                padding:8px 12px;
                margin:4px 0;
                background: {{ $msg->sender_id == $senderId ? '#4CAF50' : '#eee' }};
                color: {{ $msg->sender_id == $senderId ? '#fff' : '#000' }};
                border-radius:10px;
            ">
                {{ $msg->message }}
            </span>
        </div>
    @endforeach
</div>

<form id="chat-form" style="margin-top:10px;">
    @csrf
    <input type="hidden" name="receiver_id" value="{{ $user->id }}">
    <input type="text" name="message" placeholder="Ketik pesan" required>
    <button type="submit">Kirim</button>
</form>

<!-- ================= LANGKAH 7 ================= -->
<script>
document.getElementById('chat-form').addEventListener('submit', function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch('/chat/send', {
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
    fetch('/chat/fetch/{{ $user->id }}')
        .then(res => res.json())
        .then(data => {
            let box = document.getElementById('chat-box');
            box.innerHTML = '';

            data.forEach(msg => {
                let align = msg.sender_id == {{ $senderId }} ? 'right' : 'left';
                let bg = msg.sender_id == {{ $senderId }} ? '#4CAF50' : '#eee';
                let color = msg.sender_id == {{ $senderId }} ? '#fff' : '#000';

                box.innerHTML += `
                    <div style="text-align:${align}">
                        <span style="
                            display:inline-block;
                            padding:8px 12px;
                            margin:4px 0;
                            background:${bg};
                            color:${color};
                            border-radius:10px;
                        ">
                            ${msg.message}
                        </span>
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
