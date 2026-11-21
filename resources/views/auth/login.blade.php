
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Akun</title>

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

        .login-container {
            background-color: white;
            width: 100%;
            max-width: 420px;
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
            margin-bottom: 25px;
            color: #777;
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
            margin-bottom: 20px;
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

        .register {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
        }

        .register a {
            color: #F564A9;
            font-weight: bold;
            text-decoration: none;
        }

        .register a:hover {
            color: #533B4D;
            text-decoration: underline;
        }

        .success {
            background-color: #FCF5FA;
            color: #533B4D;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .error {
            background-color: #ffe5e5;
            color: #c62828;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <h2>Login Akun</h2>
        <p class="deskripsi">Silakan login untuk mengakses Data Kos.</p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <label>Username</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                placeholder="Masukkan username"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">Login</button>
        </form>

        <p class="register">
            Belum punya akun?
            <a href="/register">Register di sini</a>
        </p>

    </div>

</body>
</html>
