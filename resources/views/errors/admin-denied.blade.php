<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akses Ditolak</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(6px);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .modal-box {
            background: #fff;
            padding: 32px;
            width: 90%;
            max-width: 420px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            animation: popup .35s ease;
        }

        .icon {
            font-size: 50px;
            margin-bottom: 8px;
        }

        h2 {
            margin: 10px 0;
            color: #e63946;
        }

        p {
            color: #555;
            font-size: 15px;
            line-height: 1.6;
        }

        button {
            margin-top: 22px;
            padding: 12px 22px;
            border-radius: 12px;
            border: none;
            background: #1d3557;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            transition: .3s;
        }

        button:hover {
            background: #457b9d;
        }

        @keyframes popup {
            from {
                transform: scale(.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>
<body>

<div class="modal">
    <div class="modal-box">
        <div class="icon">🚫</div>
        <h2>Akses Ditolak</h2>
        <p>
            Maaf, halaman ini hanya dapat diakses oleh <b>Admin</b>.<br>
            Anda akan diarahkan ke halaman utama.
        </p>

        <button onclick="goHome()">Ke Halaman Utama</button>
    </div>
</div>

<script>
    function goHome() {
        window.location.href = "{{ url('/') }}";
    }

    setTimeout(goHome, 3000);
</script>

</body>
</html>
