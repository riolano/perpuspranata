<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1a1f36 0%, #2d3561 50%, #1a1f36 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem 0;
        }

        .register-container {
            width: 100%;
            max-width: 450px;
            padding: 2rem;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .register-header {
            background: linear-gradient(135deg, #1a1f36 0%, #2d3561 100%);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .register-header i {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            display: block;
        }

        .register-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .register-header p {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .register-body {
            padding: 1.75rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            font-weight: 600;
            color: #1a1f36;
            margin-bottom: 0.5rem;
            display: block;
            font-size: 0.95rem;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.7rem 0.9rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .form-control:focus {
            border-color: #0066ff;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.1);
            outline: none;
        }

        .btn-register {
            width: 100%;
            padding: 0.8rem;
            font-size: 1rem;
            font-weight: 700;
            background: linear-gradient(135deg, #0066ff 0%, #0052cc 100%);
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 102, 255, 0.3);
        }

        .register-footer {
            text-align: center;
            padding: 1.25rem 1.75rem;
            border-top: 1px solid #e0e0e0;
            background-color: #f8f9fa;
        }

        .register-footer p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .register-footer a {
            color: #0066ff;
            text-decoration: none;
            font-weight: 600;
        }

        .alert-danger {
            background-color: #fee;
            border: 1px solid #fcc;
            border-radius: 8px;
            color: #c33;
            padding: 0.875rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    @php $errorBag = $errors instanceof \Illuminate\Support\ViewErrorBag ? $errors : new \Illuminate\Support\ViewErrorBag(); @endphp
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <i class="fas fa-user-plus"></i>
                <h1>Daftar Anggota</h1>
                <p>Bergabunglah dengan perpustakaan kami</p>
            </div>

            <div class="register-body">
                @if($errorBag->any())
                    <div class="alert alert-danger">
                        <strong>Gagal Mendaftar!</strong><br>
                        @foreach($errorBag->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @if($errorBag->has('name')) is-invalid @endif" 
                               id="name" name="name" placeholder="Masukkan nama Anda" 
                               value="{{ old('name') }}" required>
                        @if($errorBag->has('name'))
                            <small class="text-danger">{{ $errorBag->first('name') }}</small>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @if($errorBag->has('email')) is-invalid @endif" 
                               id="email" name="email" placeholder="Masukkan email Anda" 
                               value="{{ old('email') }}" required>
                        @if($errorBag->has('email'))
                            <small class="text-danger">{{ $errorBag->first('email') }}</small>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @if($errorBag->has('password')) is-invalid @endif" 
                               id="password" name="password" placeholder="Buat password" required>
                        @if($errorBag->has('password'))
                            <small class="text-danger">{{ $errorBag->first('password') }}</small>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" 
                               placeholder="Konfirmasi password" required>
                    </div>

                    <button type="submit" class="btn-register">
                        <i class="fas fa-check"></i> Daftar Sekarang
                    </button>
                </form>
            </div>

            <div class="register-footer">
                <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
