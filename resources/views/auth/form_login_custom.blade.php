<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{
            background: linear-gradient(135deg, #1a1f36 0%, #2d3561 50%, #1a1f36 100%);
            min-height: 100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-login{
            width:100%;
            max-width:420px;
            background:rgba(255,255,255,.95);
            border-radius:12px;
            box-shadow:0 20px 60px rgba(0,0,0,.3);
            overflow:hidden;
        }
        .card-login .header{
            background:linear-gradient(135deg,#1a1f36 0%,#2d3561 100%);
            color:#fff;
            padding:3rem 2rem;
            text-align:center;
        }
        .card-login .header i{font-size:3rem;display:block;margin-bottom:1rem;}
        .card-login .body{padding:2rem;}
    </style>
</head>
<body>
    <div class="card-login">
        <div class="header">
            <i class="fas fa-right-to-bracket"></i>
            <h1 class="h3 mb-1">Login</h1>
            <p class="mb-0" style="opacity:.9;">Masuk untuk melanjutkan</p>
        </div>

        <div class="body">
            @php $errorBag = $errors instanceof \Illuminate\Support\ViewErrorBag ? $errors : new \Illuminate\Support\ViewErrorBag(); @endphp
            @if($errorBag->any())
                <div class="alert alert-danger">
                    <strong>Gagal Login!</strong>
                    <ul class="mb-0">
                        @foreach($errorBag->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control @if($errorBag->has('email')) is-invalid @endif" value="{{ old('email') }}" required autofocus>
                    @if($errorBag->has('email'))
                        <div class="invalid-feedback">{{ $errorBag->first('email') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control @if($errorBag->has('password')) is-invalid @endif" required>
                    @if($errorBag->has('password'))
                        <div class="invalid-feedback">{{ $errorBag->first('password') }}</div>
                    @endif
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
        </div>

        <div class="p-3 border-top" style="background:#f8f9fa; text-align:center;">
            <a href="{{ route('register') }}">Belum punya akun? Daftar</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

