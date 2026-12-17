
<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil ID pengumuman dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data pengumuman berdasarkan ID
$data = $db->get("pengaduan", [
    'id' => $id
]);

// Memeriksa apakah pengumuman tersedia
if (!$data) {
    echo "<div class='alert alert-danger'>Pengumuman tidak ditemukan.</div>";
    return;
}

// Proses mengirim komentar
if (isset($_POST['kirim'])) {

    $isi = trim($_POST['isi_komentar']);

    // Mengambil nama mahasiswa dari session
    // Sesuaikan 'nama' dengan session login milikmu
    $nama = $_SESSION['nama'] ?? 'Mahasiswa';

    if (!empty($isi)) {

        // Mengamankan data untuk query SQL
        $nama = addslashes($nama);
        $isi = addslashes($isi);

        // Menyimpan komentar ke database
        $db->sql("
            INSERT INTO komentar_pengumuman
            (id_pengumuman, nama_mahasiswa, isi_komentar)
            VALUES
            ('$id', '$nama', '$isi')
        ");

        // Mengarahkan kembali ke halaman pengumuman
        echo "<script>
            window.location.href='./?page=bukaPeng&id=$id&pesan=sukses';
        </script>";
        exit;
    }
}

// Mengambil komentar berdasarkan ID pengumuman
$komentar = $db->sql("
    SELECT * FROM komentar_pengumuman
    WHERE id_pengumuman='$id'
    ORDER BY waktu_komentar DESC
");

// Menghitung jumlah komentar
$jumlah = count($komentar);
?>

<main class="app-main">

    <!-- Header halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Detail Pengumuman</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="./">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="./?page=pengumuman">Pengumuman</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Detail
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    <!-- Isi halaman -->
    <div class="app-content">
        <div class="container-fluid">

            <!-- Tombol kembali -->
            <div class="mb-3">
                <a href="./?page=pengumuman"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            </div>


            <!-- Kartu detail pengumuman -->
            <div class="card card-dark card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-megaphone"></i>
                        Informasi Pengumuman
                    </h3>
                </div>

                <div class="card-body">

                    <h3>
                        <?= htmlspecialchars($data['judul']) ?>
                    </h3>

                    <p class="text-secondary">
                        <i class="bi bi-calendar"></i>
                        <?= htmlspecialchars($data['waktu']) ?>
                        &nbsp; | &nbsp;
                        <i class="bi bi-person"></i>
                        Dosen
                    </p>

                    <hr>

                    <h5>Isi Pengumuman</h5>

                    <div style="white-space: pre-line;">
                        <?= htmlspecialchars($data['isipengumuman']) ?>
                    </div>

                </div>
            </div>


            <!-- Kartu komentar -->
            <div class="card card-dark card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-chat-dots"></i>
                        Komentar Mahasiswa
                    </h3>

                    <div class="card-tools">
                        <span class="badge text-bg-primary">
                            <?= $jumlah ?> Komentar
                        </span>
                    </div>
                </div>


                <div class="card-body">

                    <!-- Pesan berhasil -->
                    <?php
                    if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') {
                        echo "
                        <div class='alert alert-success'>
                            Komentar berhasil dikirim.
                        </div>";
                    }
                    ?>


                    <!-- Daftar komentar -->
                    <?php

                    if ($jumlah > 0) {

                        foreach ($komentar as $k) {

                            echo "
                            <div class='border-bottom pb-3 mb-3'>

                                <div class='d-flex align-items-center gap-2'>
                                    <i class='bi bi-person-circle fs-3'></i>

                                    <div>
                                        <b>"
                                        . htmlspecialchars($k['nama_mahasiswa']) .
                                        "</b>

                                        <br>

                                        <small class='text-secondary'>"
                                        . htmlspecialchars($k['waktu_komentar']) .
                                        "</small>
                                    </div>
                                </div>

                                <p class='mt-2 mb-0'>"
                                . nl2br(htmlspecialchars($k['isi_komentar'])) .
                                "</p>

                            </div>";
                        }

                    } else {

                        echo "
                        <div class='text-center text-secondary py-3'>
                            <i class='bi bi-chat-left-text fs-2'></i>
                            <p>Belum ada komentar pada pengumuman ini.</p>
                        </div>";

                    }

                    ?>

                </div>
            </div>


            <!-- Kartu form komentar -->
            <div class="card card-dark card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-pencil-square"></i>
                        Tulis Komentar
                    </h3>
                </div>

                <div class="card-body">

                    <form method="post"
                          action="./?page=bukaPeng&id=<?= $id ?>">

                        <div class="mb-3">

                            <label class="form-label">
                                Komentar Anda
                            </label>

                            <textarea
                                name="isi_komentar"
                                class="form-control"
                                rows="4"
                                placeholder="Tuliskan pertanyaan, tanggapan, atau komentar Anda..."
                                required></textarea>

                        </div>

                        <button type="submit"
                                name="kirim"
                                class="btn btn-success">

                            <i class="bi bi-send"></i>
                            Kirim Komentar

                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</main>
