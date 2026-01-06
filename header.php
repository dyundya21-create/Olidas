<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>OLIDAS | Academic System</title>

    <!-- CSS Utama -->
    <link rel="stylesheet" href="/akademik/assets/style.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }

        /* HEADER */
        .olidas-header {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: white;
            padding: 28px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,.15);
        }

        .olidas-title h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .olidas-title p {
            margin: 6px 0 0;
            font-size: 13px;
            opacity: 0.9;
            line-height: 1.4;
        }

        .olidas-nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 600;
            font-size: 14px;
            opacity: 0.9;
        }

        .olidas-nav a:hover {
            opacity: 1;
            text-decoration: underline;
        }

        /* POPUP */
        .popup {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .popup-box {
            background: white;
            padding: 35px;
            border-radius: 18px;
            text-align: center;
            width: 360px;
            box-shadow: 0 20px 40px rgba(0,0,0,.2);
            animation: pop 0.4s ease;
        }

        @keyframes pop {
            from { transform: scale(.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .popup-box h2 {
            margin-top: 0;
            color: #1f2937;
        }

        .popup-box p {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .popup-box .btn {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .popup-box .btn:hover {
            background: #4338ca;
        }
    </style>
</head>

<body>

<header class="olidas-header">
    <div class="olidas-title">
        <h1>OLIDAS</h1>
        <p>
            Online Learning & Information Data Academic System<br>
            Olidas University
        </p>
    </div>

    <nav class="olidas-nav">
        <a href="/akademik/index.php">Dashboard</a>
        <a href="/akademik/mahasiswa/index.php">Mahasiswa</a>
        <a href="/akademik/matakuliah/index.php">Mata Kuliah</a>
        <a href="/akademik/nilai/hasil.php">Nilai</a>
    </nav>
</header>

<!-- POPUP WELCOME -->
<div id="popup" class="popup" style="display:none;">
    <div class="popup-box">
        <h2>👋 Welcome to <span style="color:#4f46e5;">OLIDAS</span></h2>
        <p>
            <b>Online Learning & Information Data Academic System</b><br>
            Olidas University
        </p>
        <button class="btn" onclick="closePopup()">Masuk Dashboard</button>
    </div>
</div>
