<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* BACKGROUND BLUR */
        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: url("/image/bg 1.jpeg") no-repeat center center/cover;
            filter: blur(8px);
            z-index: -1;
        }

        /* FIX AGAR LOGIN MUNCUL */
        .overlay {
            position: relative;
            z-index: 1;

            background: rgba(255, 255, 255, 0.9);
            width: 90%;
            max-width: 500px;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .logo {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .logo img {
            width: 70px;
        }

        h2 {
            color: #2f3b63;
            margin-bottom: 25px;
            font-size: 20px;
        }

        .input-box {
            margin-bottom: 15px;
        }

        .input-box input,
        .input-box select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn button {
            width: 100%;
            background: #2f3b63;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn button:hover {
            background: #1f2a4d;
        }
    </style>
</head>

<body>

<div class="overlay">

    <div class="logo">
        <img src="/image/logo 1.png" alt="logo">
        <img src="/image/logo 3.png" alt="logo">
    </div>

    <h2>
        SISTEM MANAJEMEN PEMINJAMAN <br>
        PERALATAN PRAKTIK
    </h2>

    <form action="/login-proses" method="POST">
        @csrf

        <div class="input-box">
            <input type="text" name="email" placeholder="Username">
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password">
        </div>

        <div class="input-box">
            <select name="role">
                <option>Pilih Role</option>
                <option>Admin</option>
                <option>Guru</option>
            </select>
        </div>

        <div class="btn">
            <button type="submit">Login</button>
        </div>
    </form>

</div>

</body>
</html>