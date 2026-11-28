<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SPK SAW SLB Triasih</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f2f5fa;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .login-container {
            width: 100%;
            max-width: 1180px;
            min-height: 690px;
            background: #fff;
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 65px rgba(22, 44, 82, .12);
        }

        /* BAGIAN KIRI */
        .visual-section {
            position: relative;
            min-height: 690px;
            background:
                linear-gradient(
                    180deg,
                    rgba(13, 39, 81, .25) 0%,
                    rgba(13, 39, 81, .55) 45%,
                    rgba(13, 39, 81, .96) 100%
                ),
                url("{{ asset('images/sekolah.jpg') }}") center center / cover no-repeat;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
        }

        .school-identity {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .school-logo {
            width: 62px;
            height: 62px;
            object-fit: contain;
            background: white;
            padding: 5px;
            border-radius: 12px;
        }

        .school-name {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .school-subtitle {
            font-size: 11px;
            color: rgba(255,255,255,.75);
            margin-top: 5px;
        }

        .visual-content {
            max-width: 490px;
            margin-bottom: 10px;
        }

        .visual-tag {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 30px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            font-size: 11px;
            letter-spacing: .5px;
            margin-bottom: 20px;
        }

        .visual-content h1 {
            font-size: 38px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .visual-content p {
            color: rgba(255,255,255,.8);
            font-size: 14px;
            line-height: 1.9;
            max-width: 420px;
        }

        .achievement-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            margin-top: 30px;
            max-width: 350px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 12px;
            backdrop-filter: blur(8px);
        }

        .achievement-card img {
            width: 92px;
            height: 68px;
            object-fit: cover;
            border-radius: 8px;
        }

        .achievement-card strong {
            font-size: 12px;
            display: block;
            margin-bottom: 5px;
        }

        .achievement-card small {
            color: rgba(255,255,255,.75);
            font-size: 10px;
            line-height: 1.5;
        }

        .visual-footer {
            font-size: 10px;
            color: rgba(255,255,255,.65);
        }

        /* BAGIAN KANAN */
        .form-section {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .small-label {
            color: #174ea6;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .form-heading h2 {
            font-size: 27px;
            font-weight: 800;
            color: #172d50;
            margin-bottom: 10px;
        }

        .form-heading p {
            font-size: 13px;
            color: #8490a3;
            line-height: 1.7;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #34445d;
            margin-bottom: 9px;
        }

        .input-group {
            margin-bottom: 23px;
        }

        .input-group-text {
            background: #f8faff;
            border: 1px solid #e1e7f0;
            border-right: none;
            color: #8290a5;
            padding-left: 15px;
        }

        .form-control {
            min-height: 51px;
            background: #f8faff;
            border: 1px solid #e1e7f0;
            border-left: none;
            font-size: 13px;
            color: #263449;
            box-shadow: none !important;
        }

        .form-control:focus {
            background: white;
            border-color: #174ea6;
        }

        .input-group:focus-within .input-group-text {
            background: white;
            border-color: #174ea6;
            color: #174ea6;
        }

        .password-toggle {
            cursor: pointer;
            background: #f8faff;
            border: 1px solid #e1e7f0;
            border-left: none;
            color: #8290a5;
        }

        .btn-login {
            width: 100%;
            min-height: 51px;
            border: none;
            border-radius: 8px;
            background: #174ea6;
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
            margin-top: 7px;
        }

        .btn-login:hover {
            background: #103b82;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(23,78,166,.2);
        }

        .login-note {
            background: #f3f7fd;
            border: 1px solid #e5edf8;
            border-radius: 9px;
            padding: 13px;
            margin-top: 25px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .login-note i {
            color: #174ea6;
            font-size: 17px;
        }

        .login-note p {
            color: #68778d;
            font-size: 10px;
            line-height: 1.6;
            margin: 0;
        }

        .form-footer {
            text-align: center;
            color: #a0aabb;
            font-size: 10px;
            margin-top: 40px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 520px;
            }

            .visual-section {
                min-height: 340px;
                padding: 30px;
            }

            .visual-content h1 {
                font-size: 27px;
            }

            .visual-content p {
                font-size: 12px;
            }

            .visual-footer {
                display: none;
            }

            .achievement-card {
                display: none;
            }

            .form-section {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            .login-page {
                padding: 12px;
            }

            .login-container {
                border-radius: 12px;
            }

            .visual-section {
                min-height: 290px;
                padding: 24px;
            }

            .form-section {
                padding: 35px 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="login-container">

        <!-- VISUAL SEKOLAH -->
        <section class="visual-section">

            <div class="school-identity">

                <img src="{{ asset('images/logo.jpg') }}"
                     alt="Logo SLB Triasih"
                     class="school-logo">

                <div>
                    <div class="school-name">SLB TRIASIH</div>
                    <div class="school-subtitle">
                        Sistem Informasi Penilaian Murid
                    </div>
                </div>

            </div>

            <div class="visual-content">

                <div class="visual-tag">
                    <i class="bi bi-mortarboard-fill me-2"></i>
                    SISTEM PENDUKUNG KEPUTUSAN
                </div>

                <h1>
                    SPK SAW<br>
                    SLB Triasih
                </h1>

                <p>
                    Sistem Pendukung Keputusan untuk membantu proses
                    penilaian kesiapan kenaikan kelas murid berdasarkan
                    kriteria perkembangan dan kemampuan masing-masing murid.
                </p>

                <div class="achievement-card">

                    <img src="{{ asset('images/prestasi.jpg') }}"
                         alt="Prestasi murid SLB Triasih">

                    <div>
                        <strong>Prestasi Murid SLB Triasih</strong>
                        <small>
                            Mendukung proses pendidikan dan perkembangan
                            setiap murid.
                        </small>
                    </div>

                </div>

            </div>

            <div class="visual-footer">
                &copy; {{ date('Y') }} SPK SAW SLB Triasih
            </div>

        </section>

        <!-- FORM LOGIN -->
        <section class="form-section">

            <div class="form-heading">

                <div class="small-label">
                    ADMINISTRATOR
                </div>

                <h2>Selamat Datang</h2>

                <p>
                    Silakan masuk menggunakan akun administrator
                    untuk mengakses sistem.
                </p>

            </div>

            @if ($errors->any())
                <div class="alert alert-danger small py-2">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">

                @csrf

                <label class="form-label">Alamat Email</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan alamat email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                    >
                </div>

                <label class="form-label">Password</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="input-group-text password-toggle"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>

                <button type="submit" class="btn btn-login">
                    Masuk ke Sistem
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <div class="login-note">
                <i class="bi bi-shield-lock-fill"></i>
                <p>
                    Halaman ini hanya dapat diakses oleh administrator
                    yang memiliki akun terdaftar.
                </p>
            </div>

            <div class="form-footer">
                &copy; {{ date('Y') }} SPK SAW SLB Triasih.
                Seluruh hak cipta dilindungi.
            </div>

        </section>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>
