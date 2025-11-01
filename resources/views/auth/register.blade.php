<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Akun</title>
    <style>
        /* Gaya umum halaman */
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #74b9ff, #a29bfe);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;  /* Tengah horizontal */
            align-items: center;      /* Tengah vertikal */
            height: 100vh;            /* Tinggi layar penuh */
        }

        /* Kotak form */
        .register-box {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            width: 350px;
        }

        /* Judul */
        h2 {
            text-align: center;
            color: #2d3436;
            margin-bottom: 25px;
        }

        /* Label dan input */
        label {
            font-weight: 600;
            color: #2d3436;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #b2bec3;
            border-radius: 8px;
            transition: border-color 0.3s;
        }

        input:focus {
            border-color: #0984e3;
            outline: none;
            box-shadow: 0 0 4px rgba(9,132,227,0.4);
        }

        /* Tombol daftar */
        button {
            width: 100%;
            background-color: #0984e3;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #74b9ff;
        }

        /* Error messages */
        .error-list {
            background-color: #ffe6e6;
            color: #d63031;
            border: 1px solid #ff7675;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Buat Akun Baru</h2>

        @if ($errors->any())
            <div class="error-list">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label>Nama:</label>
            <input type="text" name="name" value="{{ old('name') }}" required>

            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Konfirmasi Password:</label>
            <input type="password" name="password_confirmation" required>

            <button type="submit">Daftar</button>
        </form>
    </div>
</body>
</html>
