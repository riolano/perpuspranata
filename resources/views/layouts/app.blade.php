<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Perpustakaan Modern')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a1f36;
            --secondary-color: #4a5f8f;
            --accent-color: #0066ff;
        }

        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            font-size: 1.8rem;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            margin-left: 1rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
        }

        .nav-link.active {
            color: var(--accent-color) !important;
            font-weight: 600;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-radius: 8px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .chatbot-widget {
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            width: 320px;
            max-width: calc(100% - 3rem);
            z-index: 1050;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .chatbot-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(0,0,0,0.16);
            background: #ffffff;
            border: 1px solid rgba(0,0,0,0.08);
        }

        .chatbot-header {
            background: linear-gradient(135deg, #1a1f36 0%, #4a5f8f 100%);
            color: white;
            padding: 0.95rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chatbot-header h5 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 700;
        }

        .chatbot-header button {
            border: none;
            background: transparent;
            color: white;
            font-size: 1rem;
            cursor: pointer;
        }

        .chatbot-body {
            padding: 1rem;
            max-height: 360px;
            overflow-y: auto;
            background: #f8fbff;
        }

        .chatbot-message {
            margin-bottom: 0.85rem;
            display: flex;
            gap: 0.75rem;
        }

        .chatbot-message.bot {
            justify-content: flex-start;
        }

        .chatbot-message.user {
            justify-content: flex-end;
        }

        .chatbot-message-content {
            max-width: 78%;
            padding: 0.85rem 1rem;
            border-radius: 18px;
            line-height: 1.5;
            box-shadow: 0 4px 14px rgba(0,0,0,0.05);
        }

        .chatbot-message.bot .chatbot-message-content {
            background: #ffffff;
            color: #1a1f36;
            border-top-left-radius: 4px;
        }

        .chatbot-message.user .chatbot-message-content {
            background: #1a73ff;
            color: white;
            border-top-right-radius: 4px;
        }

        .chatbot-input-wrapper {
            display: flex;
            gap: 0.5rem;
            padding: 0.9rem;
            border-top: 1px solid rgba(0,0,0,0.08);
            background: white;
        }

        .chatbot-input {
            flex: 1;
            padding: 0.75rem 1rem;
            border-radius: 999px;
            border: 1px solid #d1d9e6;
            outline: none;
        }

        .chatbot-send {
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 999px;
            background: #1a73ff;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        .chatbot-minimized {
            display: none;
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            z-index: 1050;
        }

        .chatbot-minimized button {
            border: none;
            border-radius: 999px;
            background: #1a73ff;
            color: white;
            padding: 0.85rem 1rem;
            box-shadow: 0 12px 32px rgba(0,0,0,0.18);
            cursor: pointer;
            font-weight: 600;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }

        .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #0052cc;
            border-color: #0052cc;
        }

        main {
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
        }

        footer {
            background-color: var(--primary-color);
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
            text-align: center;
        }

        .sidebar {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 1.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--primary-color);
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .sidebar-link:hover {
            background-color: #f0f2f5;
            color: var(--accent-color);
        }

        .sidebar-link.active {
            background-color: #e3f2fd;
            color: var(--accent-color);
            font-weight: 600;
        }

        .sidebar-link i {
            width: 1.5rem;
            margin-right: 0.75rem;
        }

        .badge-overdue {
            background-color: #dc3545;
        }

        .badge-unpaid {
            background-color: #ffc107;
            color: #000;
        }

        .status-active {
            color: #28a745;
        }

        .status-returned {
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.2rem;
            }

            .nav-link {
                margin-left: 0.5rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-book"></i>
                Perpustakaan Modern
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('catalog') }}">
                            <i class="fas fa-list"></i> Katalog Buku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('borrowing.history') }}">
                            <i class="fas fa-history"></i> Riwayat Peminjaman
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('penalties') }}">
                            <i class="fas fa-exclamation-circle"></i> Denda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="event.preventDefault(); toggleChatbot();">
                            <i class="fas fa-robot"></i> Chatbot
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.books.index') }}">
                                <i class="fas fa-cogs"></i> Admin
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    @endauth

    <main>
        @php $errorBag = $errors instanceof \Illuminate\Support\ViewErrorBag ? $errors : new \Illuminate\Support\ViewErrorBag(); @endphp
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errorBag->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errorBag->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @auth
    <div class="chatbot-widget" id="chatbotWidget">
        <div class="chatbot-card">
            <div class="chatbot-header">
                <h5>Chatbot Perpustakaan</h5>
                <button type="button" onclick="toggleChatbot()" aria-label="Tutup chatbot">×</button>
            </div>
            <div class="chatbot-body" id="chatbotBody">
                <div class="chatbot-message bot">
                    <div class="chatbot-message-content">
                        Halo! Saya bisa bantu tentang katalog, pinjam buku, denda, dan layanan perpustakaan.
                    </div>
                </div>
            </div>
            <div class="chatbot-input-wrapper">
                <input type="text" id="chatbotInput" class="chatbot-input" placeholder="Tanya sesuatu..." aria-label="Masukkan pesan chatbot">
                <button class="chatbot-send" type="button" onclick="sendChatbotMessage()">Kirim</button>
            </div>
        </div>
    </div>
    <div class="chatbot-minimized" id="chatbotMinimized">
        <button type="button" onclick="toggleChatbot()">
            <i class="fas fa-robot"></i> Buka Chatbot
        </button>
    </div>
    @endauth

    <footer>
        <p>&copy; 2026 Perpustakaan Modern. Semua hak dilindungi.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        @auth
        const chatbotWidget = document.getElementById('chatbotWidget');
        const chatbotMinimized = document.getElementById('chatbotMinimized');
        const chatbotBody = document.getElementById('chatbotBody');
        const chatbotInput = document.getElementById('chatbotInput');
        const chatbotEndpoint = '{{ route('chatbot.message') }}';
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function toggleChatbot() {
            const isHidden = chatbotWidget.style.display === 'none' || chatbotWidget.style.display === '' && window.getComputedStyle(chatbotWidget).display === 'none';
            chatbotWidget.style.display = isHidden ? 'block' : 'none';
            chatbotMinimized.style.display = isHidden ? 'none' : 'block';
            if (isHidden) {
                chatbotInput.focus();
            }
        }

        function appendChatbotMessage(message, sender = 'bot') {
            const messageWrapper = document.createElement('div');
            messageWrapper.className = `chatbot-message ${sender}`;
            const messageContent = document.createElement('div');
            messageContent.className = 'chatbot-message-content';
            messageContent.textContent = message;
            messageWrapper.appendChild(messageContent);
            chatbotBody.appendChild(messageWrapper);
            chatbotBody.scrollTop = chatbotBody.scrollHeight;
            return messageWrapper;
        }

        function sendChatbotMessage() {
            const text = chatbotInput.value.trim();
            if (!text) {
                return;
            }

            appendChatbotMessage(text, 'user');
            chatbotInput.value = '';
            const loadingBubble = appendChatbotMessage('Sedang memproses...', 'bot');

            fetch(chatbotEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ message: text }),
            })
                .then(response => response.json())
                .then(data => {
                    loadingBubble.querySelector('.chatbot-message-content').textContent = data.message || data.error || 'Maaf, terjadi kesalahan.';
                })
                .catch(() => {
                    loadingBubble.querySelector('.chatbot-message-content').textContent = 'Tidak dapat menghubungi AI. Silakan coba lagi.';
                });
        }

        chatbotInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                sendChatbotMessage();
            }
        });

        window.addEventListener('load', function() {
            chatbotWidget.style.display = 'block';
            chatbotMinimized.style.display = 'none';
        });
        @endauth
    </script>
    @yield('scripts')
</body>
</html>
