<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-box {
            width: 100%;
            max-width: 420px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #2563eb;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #64748b;
            font-size: 15px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        
        .form-group {
            margin-bottom: 16px;
        }
        
        label {
            display: block;
            margin-bottom: 6px;
            color: #475569;
            font-size: 14px;
            font-weight: 500;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            background: white;
            transition: border-color 0.2s;
        }
        
        input:focus {
            outline: none;
            border-color: #3b82f6;
        }
        
        .error {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #fecaca;
        }
        
        .error ul {
            padding-left: 20px;
        }
        
        .error li {
            margin-bottom: 4px;
        }
        
        .error li:last-child {
            margin-bottom: 0;
        }
        
        .btn {
            width: 100%;
            background: #3b82f6;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #2563eb;
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 14px;
        }
        
        .login-link a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .card {
                padding: 25px 20px;
            }
            
            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="register-box">
        <div class="header">
            <h1>📚 Perpustakaan</h1>
            <p>Buat akun baru</p>
        </div>
        
        <div class="card">
            @if ($errors->any())
                <div class="error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ url('/register') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>NIS</label>
                    <div class="input-wrapper">
                        <input type="text" 
                               name="nis" 
                               placeholder="Masukkan NIS"
                               value="{{ old('nis') }}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <div class="input-wrapper">
                        <input type="text" 
                               name="name" 
                               placeholder="Masukkan nama lengkap"
                               value="{{ old('name') }}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Kelas</label>
                    <div class="input-wrapper">
                        <input type="text" 
                               name="kelas" 
                               placeholder="Contoh: XII IPA 1"
                               value="{{ old('kelas') }}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Jurusan</label>
                    <div class="input-wrapper">
                        <input type="text" 
                               name="jurusan" 
                               placeholder="Contoh: IPA, IPS, Bahasa"
                               value="{{ old('jurusan') }}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrapper">
                        <input type="email" 
                               name="email" 
                               placeholder="nama@email.com"
                               value="{{ old('email') }}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <input type="password" 
                               name="password" 
                               placeholder="Masukkan password">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <input type="password" 
                               name="password_confirmation" 
                               placeholder="Masukkan password lagi">
                    </div>
                </div>
                
                <button type="submit" class="btn">
                    Daftar
                </button>
            </form>
            
            <div class="login-link">
                Sudah punya akun? 
                <a href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Focus on first input
            const firstInput = document.querySelector('input[name="nis"]');
            if (firstInput) {
                firstInput.focus();
            }
            
            // Form validation
            const form = document.querySelector('form');
            const submitBtn = form.querySelector('.btn');
            
            form.addEventListener('submit', function(e) {
                // Simple validation
                const password = form.querySelector('input[name="password"]').value;
                const confirmPassword = form.querySelector('input[name="password_confirmation"]').value;
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Password dan konfirmasi password tidak sama');
                    return;
                }
                
                // Disable button on submit
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses...';
                
                // Re-enable after 3 seconds if something goes wrong
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Daftar';
                }, 3000);
            });
        });
    </script>
</body>
</html>