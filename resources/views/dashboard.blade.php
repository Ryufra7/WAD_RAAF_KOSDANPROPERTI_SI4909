
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Data Kos</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background-color: #FAE3C6;
            color: #533B4D;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            background-color: #533B4D;
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin-top: 0;
        }

        .content {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
        }

        .menu-card {
            background-color: #FCF5FA;
            border: 2px solid #FAA4BD;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }

        .menu-card a {
            display: inline-block;
            background-color: #F564A9;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 10px;
        }

        .menu-card a:hover {
            background-color: #533B4D;
        }

        .logout {
            margin-top: 25px;
            text-align: right;
        }

        .logout button {
            background-color: #533B4D;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            cursor: pointer;
        }

        .logout button:hover {
            background-color: #F564A9;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Dashboard Data Kos</h1>
        <p>Selamat datang, {{ Auth::user()->name }}!</p>
        <p>Role: {{ ucfirst(Auth::user()->role) }}</p>
    </div>

    <div class="content">
        <h2>Menu Data Kos</h2>
        <p>Silakan pilih menu yang ingin kamu akses.</p>

        <div class="menu-card">
            <h3>Data Staff Kos</h3>
            <p>Kelola dan lihat informasi data staff kos.</p>
            <a href="/">Buka Data Staff Kos</a>
        </div>

        <div class="logout">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>
