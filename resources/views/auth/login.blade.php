<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* Import Google Font */
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-container {
            max-width: 400px;
            width: 100%;
            padding: 32px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.6s ease;
        }

        h2 {
            text-align: center;
            margin-bottom: 24px;
            color: #333;
        }

        label {
            font-size: 14px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            transition: all 0.3s;
        }

        input:focus {
            border-color: #0984e3;
            box-shadow: 0 0 6px rgba(9, 132, 227, 0.3);
        }

        button {
            width: 100%;
            padding: 10px;
            background: #0984e3;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #74b9ff;
        }

        .alert {
            margin-bottom: 16px;
            padding: 10px;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            background-color: #f8d7da;
            color: #721c24;
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="login-container">
        @if(session()->has('loginError'))
            <div class="alert">
                {{ session('loginError') }}
            </div>
        @endif

        <h2>Login</h2>
        <form method="POST" action="{{ route('login.perform') }}">
            @csrf
            <div>
                <label for="email">Email</label>
                @error('email')
                    <div style="color:red;font-size:12px;">{{ $message }}</div>
                @enderror
                <input type="email" id="email" name="email" required class="@error('email') is-invalid @enderror">
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
            @if($errors->any())
                <div style="color:red;font-size:13px;margin-top:10px;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif
            <from>
                <p style="margin-top:10px; font-size:14px;">Belum punya akun? <a href="{{ route('register.form') }}">Daftar di sini</a></p></from>
        </form>
    </div>

</body>
</html>
