<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Chat | Llagas Clinic</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f5f7fa;
      padding-top: 2rem;
      font-family: 'Segoe UI', sans-serif;
    }
    main {
      background-color: #ffffff;
      padding: 2rem;
      border-radius: 0.75rem;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .card {
      border-radius: 0.75rem;
      border: none;
    }
    h3 {
      margin-bottom: 1rem;
      color: #002d72;
      font-weight: 600;
    }
    .chat-bubble {
      display: inline-block;
      padding: 0.6rem 1rem;
      border-radius: 1rem;
      max-width: 75%;
      word-wrap: break-word;
      font-size: 0.95rem;
      line-height: 1.4;
    }
    .chat-left {
      background-color: #e9ecef;
      text-align: left;
    }
    .chat-right {
      background-color: #002d72;
      color: white;
      text-align: right;
      margin-left: auto;
    }
    .input-group input {
      border-radius: 1rem 0 0 1rem;
    }
    .input-group .btn {
      border-radius: 0 1rem 1rem 0;
    }
    .admin-item:hover {
      background-color: #f0f4ff;
    }
    .admin-item strong {
      font-size: 1rem;
      color: #002d72;
    }
    .admin-item small {
      font-size: 0.85rem;
      color: #6c757d;
    }
    .chat-icon {
      width: 35px;
      height: 35px;
      font-size: 18px;
    }
    @media (min-width: 992px) {
      .col-lg-6 {
        flex: 0 0 48%;
        max-width: 48%;
      }
      .row.justify-content-center {
        gap: 4%;
      }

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
    }
  </style>
</head>
<body>
  @include('home.preloader')

  <main>
    <div class="container">
      <div class="row justify-content-center">
        <!-- Admin List -->
        <div class="col-lg-6 mb-4">
          <div class="card shadow">
            <div class="card-body">
              <h3>Available Admins</h3>
              <ul class="list-group" id="adminList">
                @foreach ($admins as $admin)
                  <li class="list-group-item admin-item d-flex align-items-center" data-id="{{ $admin->id }}" style="cursor: pointer;">
                    @if ($admin->picture)
                      <img src="{{ asset('storage/' . $admin->picture) }}" class="rounded-circle me-3" width="45" height="45">
                    @else
                      <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3 chat-icon">
                        <i class="bi bi-person-fill"></i>
                      </div>
                    @endif
                    <div>
                      <strong>{{ $admin->name }}</strong><br>
                      <small class="text-muted">{{ $admin->email }}</small>
                    </div>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>

        <!-- Chat Box -->
        <div class="col-lg-6 mb-4">
          <div class="card shadow">
            <div class="card-body d-flex flex-column" style="height: 500px;">
              <h3>Chat</h3>
              <div id="chatMessages" class="flex-grow-1 overflow-auto mb-3" style="max-height: 350px;">
                <p class="text-muted">Select an admin to start chatting.</p>
              </div>
              <form id="chatForm">
                @csrf
                <input type="hidden" id="receiver_id" name="receiver_id">
                <div class="input-group">
                  <input type="text" id="message" name="message" class="form-control" placeholder="Type your message..." autocomplete="off">
                  <button type="submit" class="btn btn-primary">Send</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 🏠 Floating Home Button -->
    <a href="{{ route('mainhomepage') }}" class="home-float-btn" title="Back to Home">
      <i class="bi bi-house-fill"></i>
    </a>
  </main>

  @include('home.scrollup')
  @include('home.js')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const currentUserId = {{ $user->id }};
    let selectedAdminId = null;

    document.querySelectorAll('.admin-item').forEach(item => {
      item.addEventListener('click', () => {
        selectedAdminId = item.getAttribute('data-id');
        document.getElementById('receiver_id').value = selectedAdminId;
        fetchMessages(selectedAdminId);
      });
    });

    function fetchMessages(adminId) {
      fetch(`/chat/messages/${adminId}`)
        .then(res => res.json())
        .then(messages => {
          const chatBox = document.getElementById('chatMessages');
          chatBox.innerHTML = '';
          messages.forEach(msg => {
            const isCurrentUser = msg.sender_id === currentUserId;
            const icon = `
              <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2 chat-icon">
                <i class="bi bi-person-fill"></i>
              </div>
            `;
            const bubble = `
              <div class="chat-bubble ${isCurrentUser ? 'chat-right' : 'chat-left'}">${msg.message}</div>
            `;
            const wrapper = document.createElement('div');
            wrapper.className = 'mb-2 d-flex align-items-start';
            wrapper.innerHTML = isCurrentUser ? `${bubble}${icon}` : `${icon}${bubble}`;
            chatBox.appendChild(wrapper);
          });
          chatBox.scrollTop = chatBox.scrollHeight;
        });
    }

    document.getElementById('chatForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const message = document.getElementById('message').value;
      const receiver_id = document.getElementById('receiver_id').value;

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
        }
      });
    });

    Echo.private(`chat.{{ $user->id }}`)
      .listen('.message.sent', (e) => {
        if (e.sender_id === parseInt(selectedAdminId)) {
          fetchMessages(selectedAdminId);
        }
      });
  </script>
</body>
</html>