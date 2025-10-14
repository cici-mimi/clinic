<!DOCTYPE html>
<html lang="en">
<base href="/public">
<head>
    <meta charset="UTF-8">
    <title>Admin Chat</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .home-float-btn {
      position: fixed;
      bottom: 100px;
      left: 20px;
      background-color: #002d72;
      color: white;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      font-size: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      z-index: 999;
      transition: background-color 0.3s ease;
    }
    .home-float-btn:hover {
      background-color: #0048a4;
    }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4 text-center">💬 Admin Chat with Users</h2>
    <div class="row">
        <!-- User List -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Users</div>
                <ul class="list-group list-group-flush" id="userList">
                    @foreach ($users as $user)
                        <li class="list-group-item user-item d-flex justify-content-between align-items-center" data-id="{{ $user->id }}" style="cursor: pointer;">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle fs-4 text-primary me-2"></i>
                                <div>
                                    <strong>{{ $user->name }}</strong><br>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                            @if ($unreadCounts[$user->id] ?? 0 > 0)
                                <span class="badge bg-danger rounded-pill">{{ $unreadCounts[$user->id] }}</span>
                            @endif
                        </li>
                    @endforeach

                </ul>
            </div>
        </div>

        <!-- Chat Box -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">Chat</div>
                <div class="card-body" id="chatMessages" style="height: 300px; overflow-y: auto;">
                    <p class="text-muted">Select a user to start chatting.</p>
                </div>
                <div class="card-footer">
                    <form id="chatForm">
                        @csrf
                        <input type="hidden" id="receiver_id" name="receiver_id">
                        <div class="input-group">
                            <input type="text" id="message" name="message" class="form-control" placeholder="Type your message...">
                            <button type="submit" class="btn btn-primary">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

 <!-- 🏠 Floating Home Button -->
    <a href="{{ route('home') }}" class="home-float-btn" title="Back to Home">
      <i class="bi bi-house-fill"></i>
    </a>

<!-- Bootstrap JS + Echo dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>

<script>
    const currentAdminId = {{ Auth::id() }};
    let selectedUserId = null;

    // Select user and fetch messages
    document.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', () => {
            selectedUserId = item.getAttribute('data-id');
            document.getElementById('receiver_id').value = selectedUserId;
            fetchMessages(selectedUserId);
        });
    });

    // Fetch messages
    function fetchMessages(userId) {
        fetch(`/admin/chat/messages/${userId}`)
            .then(res => res.json())
            .then(messages => {
                const chatBox = document.getElementById('chatMessages');
                chatBox.innerHTML = '';
                messages.forEach(msg => {
                    const bubble = document.createElement('div');
                    bubble.className = msg.sender_id === currentAdminId ? 'text-end mb-2' : 'text-start mb-2';
                    bubble.innerHTML = `<span class="badge bg-${msg.sender_id === currentAdminId ? 'primary' : 'secondary'}">${msg.message}</span>`;
                    chatBox.appendChild(bubble);
                });
                chatBox.scrollTop = chatBox.scrollHeight;
            });
    }

    // Send message
    document.getElementById('chatForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const message = document.getElementById('message').value.trim();
        const receiver_id = document.getElementById('receiver_id').value;

        if (!receiver_id || !message) {
            alert("Please select a user and type a message.");
            return;
        }

        fetch('/send-message', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message, receiver_id })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message').value = '';
                fetchMessages(receiver_id);
            } else {
                alert("Message failed to send.");
            }
        })
        .catch(error => {
            console.error('Message send error:', error);
            alert("Something went wrong. Please try again.");
        });
    });

    // Echo listener
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ config('broadcasting.connections.pusher.key') }}',
        cluster: '{{ config('broadcasting.connections.pusher.cluster') }}',
        forceTLS: true
    });

    Echo.private(`chat.${currentAdminId}`)
        .listen('.message.sent', (e) => {
            if (e.sender_id === parseInt(selectedUserId)) {
                fetchMessages(selectedUserId);
            }
        });
</script>
</body>
</html>