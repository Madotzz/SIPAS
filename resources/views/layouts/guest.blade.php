<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIPAS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a56db;
            --primary-dark: #1241b0;
            --bg-gradient: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --glass: rgba(255, 255, 255, 0.96);
            --radius: 16px;
            /* Kurva transisi premium (Ultra Smooth Out) */
            --transition-smooth: 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            --transition-form: 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Animasi Masuk Utama yang Ultra Lembut & Sinematik */
        @keyframes smoothFadeInUp {
            from {
                opacity: 0;
                transform: translateY(12px);
                filter: blur(4px);
                /* Blur memudar memunculkan kesan elegan */
            }

            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        .auth-container {
            width: 100%;
            max-width: 420px;
            animation: smoothFadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .auth-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 40px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            box-shadow: 0 10px 15px -3px rgba(26, 86, 219, 0.2);
            transition: transform var(--transition-form);
        }

        .auth-card:hover .brand-icon {
            transform: scale(1.03);
            /* Sentuhan interaksi pasif yang lembut */
        }

        .brand-icon svg {
            width: 28px;
            height: 28px;
            fill: white;
        }

        .brand-text {
            font-size: 24px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.5px;
        }

        .brand-sub {
            font-size: 14px;
            color: #6b7280;
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            /* Transisi fokus input diperhalus durasinya */
            transition: border-color var(--transition-form), box-shadow var(--transition-form), transform var(--transition-form);
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26, 86, 219, 0.06);
            transform: translateY(-0.5px);
            /* Naik sangat tipis */
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(26, 86, 219, 0.1.5);
            /* Efek hover tombol dibuat lebih lambat agar terasa mantap */
            transition: background 0.3s ease, transform var(--transition-smooth), box-shadow var(--transition-smooth);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 12px 20px -3px rgba(26, 86, 219, 0.2);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .auth-footer {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            color: #6b7280;
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .auth-footer a:hover {
            color: var(--primary-dark);
        }

        /* Efek Getar Error Mikro (Gentle Shake) */
        @keyframes gentleShake {

            0%,
            100% {
                transform: translateX(0);
            }

            20%,
            60% {
                transform: translateX(-2px);
            }

            40%,
            80% {
                transform: translateX(2px);
            }
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            border: 1px solid #fee2e2;
            animation: gentleShake 0.4s cubic-bezier(.36, .07, .19, .97) both;
        }

        .invalid-feedback {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        .is-invalid {
            border-color: #fca5a5 !important;
            background: #fffafb;
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-logo">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                </svg>
            </div>
            <div class="brand-text">SIPAS</div>
            <div class="brand-sub">Sistem Informasi Manajemen Aset Desa</div>
        </div>

        <div class="auth-card">
            @yield('content')
        </div>
    </div>
</body>

</html>
