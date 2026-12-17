<?php

$id=$_GET['id'];

//cari dari tbl pengumuman berdasarkan id=$id
if(!empty($id)){
$data=$db->get("pengaduan",['id'=>$id]);
}
//var_dump($data);
//exit;


if(isset($_POST['csimpan'])){
  $tlokasi=$_POST['tlokasi'];
  $tketerangan=$_POST['tketerangan'];
  $waktu=date('Y-m-d H:i');
  $tfile=$_FILES['tfile'];
  $namafile=basename($tfile['name']);
  $ukuran=number_format($tfile['size']/1024); // KB
  $tipefile=$tfile['type'];


  if(empty($id)){
    $db->insert("pengaduan",[
      'lokasi'=>$tlokasi,
      'keterangan'=>$tketerangan,
      'waktu_kejadian'=>$waktu,
      'gambar'=>$namafile,
      'status'=>'Proses'
    ]);
  }else{

    if($data['gambar']!=""){
      unlink("../assets/img2/$data[gambar]");
    }
    $db->save("pengaduan",[
      'lokasi'=>$tlokasi,
      'keterangan'=>$tketerangan,
      'waktu_kejadian'=>$waktu,
      'gambar'=>$namafile
    ],['id'=>$id]);
  }

  if(!empty($namafile)){
    move_uploaded_file($tfile['tmp_name'], "../assets/img2/$namafile");
  }

  echo"<script>window.location.assign('./?page=pengaduan');</script>";

}

?>



<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-1 fw-bold">Buat Pengaduan Parkir</h3>
            <p class="text-muted mb-0">
                Silakan isi formulir pengaduan parkir dengan lengkap dan benar.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-lg-9 col-xl-8">

                    <div class="card border-0 shadow-sm">

                        <div class="card-header bg-white py-3">
                            <h5 class="mb-1 fw-bold">
                                <i class="fa-solid fa-file-circle-plus text-primary me-2"></i>
                                Formulir Laporan Parkir
                            </h5>
                            <small class="text-muted">
                                Lengkapi informasi kendaraan yang parkir sembarangan.
                            </small>
                        </div>

                        <div class="card-body p-4">

                            <form method="post" action="#" enctype="multipart/form-data">

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="fa-solid fa-location-dot text-primary me-2"></i>
                                        Lokasi Parkir
                                    </label>

                                    <input type="text" name="tlokasi" class="form-control" value="<?=$data['lokasi'];?>">

                                    <small class="text-muted">
                                        Masukkan lokasi kendaraan yang parkir sembarangan.
                                    </small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="fa-solid fa-align-left text-primary me-2"></i>
                                        Keterangan Pengaduan
                                    </label>

                                    <textarea class="form-control" name="tketerangan"><?=$data['keterangan'];?></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="fa-solid fa-camera text-primary me-2"></i>
                                        Foto Bukti Pengaduan
                                    </label>

                                    <input
                                        type="file"
                                        name="tfile"
                                        class="form-control"
                                        accept="image/*"
                                    >

                                    <small class="text-muted">
                                        Masukkan foto kendaraan sebagai bukti pengaduan.
                                    </small>

                                    <?php
                                    if($data['gambar']!=""){
                                        echo "
                                        <div class='mt-3'>
                                            <p class='fw-semibold mb-2'>Foto Saat Ini:</p>
                                            <img src='../assets/img2/$data[gambar]'
                                                class='img-thumbnail'
                                                style='max-width:220px; max-height:180px; object-fit:cover;'>
                                        </div>";
                                    }
                                    ?>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-end gap-2">

                                    

                                    <button
                                        type="submit"
                                        name="csimpan"
                                        class="btn btn-primary px-4">
                                        <i class="fa-solid fa-paper-plane me-2"></i>
                                        Kirim Pengaduan
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>

                    <div class="text-center text-muted mt-3 small">
                        <i class="fa-solid fa-shield-halved me-1"></i>
                        LaporParkirKampus - Bersama Ciptakan Kampus Tertib
                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
