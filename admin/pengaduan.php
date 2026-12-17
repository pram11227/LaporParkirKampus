
<script>
  function konfirmasi(id) {
    
    if(confirm("Apakah data akan dihapus")==true){
      window.location.assign("./?page=hapus-pengaduan&id="+id);
    }
  }
</script>

<main class="app-main">

    <link rel="stylesheet" href="../assets/css/pengaduan.css">

    <!-- Judul Halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="fw-bold mb-1">Data Pengaduan Parkir</h3>
            <p class="text-muted mb-0">
                Daftar laporan parkir sembarangan di lingkungan kampus.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card pengaduan-card">

                <div class="card-header">
                    <h5 class="fw-bold mb-1">
                        <i class="fa-solid fa-clipboard-list text-primary me-2"></i>
                        Daftar Pengaduan
                    </h5>
                    <small class="text-muted">
                        Informasi laporan yang telah dikirim mahasiswa.
                    </small>
                </div>

                <div class="card-body p-4">

                    <!-- Form Pencarian -->
                    

                    <!-- Tabel Pengaduan -->
                    <div class="table-responsive">

                        <table class="table table-bordered table-hover table-pengaduan">

                            <thead>
                                <tr>
                                    <th width="55">No</th>
                                    <th width="150">Foto Bukti</th>
                                    <th>Lokasi Parkir</th>
                                    <th>Waktu Lapor</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>

                            <?php

                           {
                              $data=$db->show("pengaduan");
                            }

                            $a=0;
                            foreach ($data as $d) {
                              $a++;

                              if($d['gambar']!=""){
                              $gambar="<a href='../assets/img2/$d[gambar]' target='blank'><img src='../assets/img2/$d[gambar]' width='300' height='300'></a>";
                              }else{
                                $gambar="No Picture!";
                              }

                            if($d['status']=="Sudah Dipindahkan"){
                            $status="<span style='background-color:#198754; color:white; padding:6px 12px; border-radius:6px;'>Sudah Dipindahkan</span>";
                        }else{
                            $status="<span style='background-color:#6c757d; color:white; padding:6px 12px; border-radius:6px;'>".$d['status']."</span>";
                        }
                              echo"<tr><td>$a</td><td>$gambar</td><td>$d[lokasi]</td><td>$d[waktu_kejadian]</td><td>$d[keterangan]</td><td>$status</td><td><a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a></td>";

                            }


                            ?>

                        </table>

                    </div>

                </div>

                <div class="card-footer bg-white text-muted small">
                    <i class="fa-solid fa-shield-halved me-1"></i>
                    LaporParkirKampus - Sistem Pengaduan Parkir Kampus
                </div>

            </div>

        </div>
    </div>

</main>
