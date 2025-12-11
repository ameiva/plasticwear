<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PlasticWear Admin</title>

    <style>
        /* ===== GLOBAL ===== */
        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #a9d3ff, #ffe8a3);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Glow Orbs Background */
        body::before, body::after {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.35;
        }
        body::before { background: #7db7ff; top: -80px; left: -50px; }
        body::after  { background: #ffe27b; bottom: -90px; right: -50px; }

        /* ===== CARD ===== */
        .card {
            background: #ffffffdd;
            backdrop-filter: blur(12px);
            padding: 38px 32px;
            width: 360px;
            border-radius: 24px;

            /* Electric Border */
            position: relative;
            border: 2px solid rgba(130,170,255,0.4);
            box-shadow: 
                0 0 15px rgba(130,170,255,0.35),
                0 0 30px rgba(255,220,120,0.25);

            animation: fadeIn 0.85s ease-out;
        }

        .card::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 24px;
            padding: 2px;
            background: linear-gradient(135deg, #78a8ff, #ffe27b);
            -webkit-mask: 
                linear-gradient(#fff 0 0) content-box, 
                linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        /* ===== TEXT ===== */
        h3 {
            text-align: center;
            margin-bottom: 22px;
            font-weight: 800;
            color: #1b1b1b;
            text-shadow: 0 0 10px rgba(120,160,255,0.4);
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        /* ===== INPUT ===== */
        input {
            width: 100%;
            padding: 13px;
            margin-top: 5px;
            margin-bottom: 16px;
            border-radius: 14px;
            border: 1px solid rgba(150,150,150,0.35);
            font-size: 14px;
            outline: none;
            background: #fff;
            transition: .25s;
        }

        input:focus {
            border-color: #4a8fff;
            box-shadow: 0 0 12px rgba(90,150,255,0.45);
        }

        /* ===== BUTTON ===== */
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #ffd84d, #ffb600);
            border: none;
            border-radius: 14px;
            color: #111;
            font-weight: 700;
            cursor: pointer;
            font-size: 15px;
            transition: .25s;
            box-shadow: 0 6px 18px rgba(255,190,0,0.28);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255,190,0,0.45);
        }

        /* ===== ALERT ===== */
        .alert {
            background: rgba(255,110,110,0.18);
            border: 1px solid rgba(255,110,110,0.35);
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 16px;
            color: #a10000;
            font-size: 14px;
            backdrop-filter: blur(4px);
        }

        /* ===== ANIMATION ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="card">
    <h3>Admin Login</h3>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('plasticwear.admin.login.submit') }}">
        @csrf

        <label>Username</label>
        <input type="text" name="username" placeholder="your username" required>
a
        <label>Password</label>
        <input type="password" name="password" placeholder="********" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>