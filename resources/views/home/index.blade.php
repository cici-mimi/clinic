<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Clinic Homepage</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  @include('home.css')
  <style>
    .chat-float-btn {
      position: fixed;
      bottom: 100px;
      right: 20px;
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
    .chat-float-btn:hover {
      background-color: #0048a4;
    }
    .chat-banner {
      background-color: #e9f2ff;
      padding: 3rem 1rem;
      text-align: center;
      border-radius: 0.75rem;
      margin: 2rem auto;
      max-width: 800px;
    }
    .chat-banner h2 {
      color: #002d72;
      margin-bottom: 1rem;
    }
    .chat-banner p {
      font-size: 1.2rem;
      color: #333;
    }
  </style>
</head>
<body>

  <header>
    @if(Auth::check())
      @include('home.userheaderstart')
    @else
      @include('home.headerstart')
    @endif
  </header>

  <main>
    @include('home.slider')

    <!-- ✨ Chat Invitation Banner -->
    <section class="chat-banner">
      <h2>Need Help?</h2>
      <p>Our admins are online and ready to chat with you.</p>
      <a href="{{ route('userchats') }}" class="btn btn-primary btn-lg">
        <i class="bi me-2"></i> Start Chatting
      </a>
    </section>

    @include('home.galleryproducts')
  </main>

  <footer>
    @include('home.footer')
  </footer>

  @include('home.scrollup')
  @include('home.js')

  <!-- ✨ Floating Chat Button -->
  @auth
    @if(Auth::user()->usertype === 'user')
      <a href="{{ route('userchats') }}" class="chat-float-btn" title="Chat with Admin">
        <i class="bi bi-person-lines-fill"></i>
      </a>
    @endif
  @endauth

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>