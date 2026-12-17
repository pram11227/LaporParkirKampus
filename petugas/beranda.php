<main class="app-main">
<ma class="app-main">
<div class="container-fluid py-4">


    <style>
        .welcome-container {
            max-width: 1050px;
            margin: 35px auto;
        }

        .welcome-card {
            background: linear-gradient(135deg, #1769aa, #238ed0);
            border-radius: 18px;
            padding: 55px 35px;
            text-align: center;
            color: white;
            box-shadow: 0 8px 25px rgba(23,105,170,0.18);
        }

        .welcome-logo {
            width: 85px;
            height: 85px;
            background: rgba(255,255,255,0.18);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 38px;
        }

        .welcome-card h2 {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .welcome-card p {
            font-size: 15px;
            line-height: 1.8;
            max-width: 700px;
            margin: 0 auto;
            color: rgba(255,255,255,0.9);
        }

        .welcome-button {
            display: inline-block;
            margin-top: 28px;
            padding: 13px 28px;
            background: white;
            color: #1769aa;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .welcome-button:hover {
            background: #eaf4ff;
            color: #12548a;
            transform: translateY(-2px);
        }

        .welcome-footer {
            margin-top: 22px;
            text-align: center;
            color: #777;
            font-size: 13px;
        }

        @media(max-width: 576px) {
            .welcome-card {
                padding: 40px 20px;
            }

            .welcome-card h2 {
                font-size: 23px;
            }
        }
    </style>

    <div class="welcome-container">

        <div class="welcome-card">

            <div class="welcome-logo">
                <i class="fa-solid fa-motorcycle"></i>
            </div>

            <h2>
                Selamat Datang Petugas di<br>
                LaporParkirKampus
            </h2>

            <p>
                Sistem Informasi Pengaduan Parkir Sembarangan
                di Lingkungan Kampus.
                <br>
                Mari bersama-sama menciptakan lingkungan kampus
                yang tertib, aman, dan nyaman dengan melaporkan
                kendaraan yang parkir tidak pada tempatnya.
            </p>

            <a href="./?page=lapor_pengaduan"
               class="welcome-button">
                <i class="fa-solid fa-file-circle-plus me-2"></i>
                Lihat Laporan Terbaru
            </a>

        </div>

        <div class="welcome-footer">
            <i class="fa-solid fa-shield-halved me-1"></i>
            LaporParkirKampus | Sistem Pengaduan Parkir Kampus
        </div>

    </div>

</div>
</main>