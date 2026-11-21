
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Akun</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: #FAE3C6;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #533B4D;
        }

        .register-container {
            background-color: white;
            width: 100%;
            max-width: 450px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(83, 59, 77, 0.12);
        }

        h2 {
            text-align: center;
            color: #533B4D;
            margin-top: 0;
            margin-bottom: 10px;
        }

        .deskripsi {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #FAA4BD;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border: 2px solid #F564A9;
        }

        button {
            width: 100%;
            padding: 13px;
            background-color: #F564A9;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #533B4D;
        }

        .login {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
        }

        .login a {
            color: #F564A9;
            font-weight: bold;
            text-decoration: none;
        }

        .login a:hover {
            color: #533B4D;
            text-decoration: underline;
        }

        .error {
            background-color: #ffe5e5;
            color: #c62828;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .error p {
            margin: 5px 0;
        }
    </style>
</head>

<body>

    <div class="register-container">

        <h2>Register Akun</h2>
        <p class="deskripsi">Buat akun baru untuk mengakses Data Kos.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf

            <label>Nama Lengkap</label>
            <input type="text" name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap" required>

            <label>Username</label>
            <input type="text" name="username"
                value="{{ old('username') }}"
                placeholder="Masukkan username" required>

            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password"
                placeholder="Masukkan password" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                placeholder="Ulangi password" required>

            <button type="submit">Register</button>
        </form>

        <p class="login">
            Sudah punya akun?
            <a href="/login">Login di sini</a>
        </p>

    </div>

</body>
</html>
