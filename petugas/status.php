<?php

$id=$_GET['id'];

//cari dari tbl pengumuman berdasarkan id=$id
if(!empty($id)){
$data=$db->get("pengaduan",['id'=>$id]);
}
//var_dump($data);
//exit;


if(isset($_POST['csimpan'])){
    $tstatus=$_POST['tstatus'];

    $db->save("pengaduan",[
        'status'=>$tstatus
    ],['id'=>$id]);

    echo"<script>window.location.assign('./?page=lapor_pengaduan');</script>";
}
?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Tambah Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Pengumuman</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Masukkan data dengan benar</h3>

                    <div class="card-tools">
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse"
                        aria-label="Collapse card"
                      >
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        aria-label="Remove card"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
<form method="post" action="#">

    <div class="mb-3">
        <label class="form-label">Lokasi Parkir</label>
        <input type="text" class="form-control"
        value="<?=$data['lokasi'];?>" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea class="form-control" readonly><?=$data['keterangan'];?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Status Pengaduan</label>

        <select name="tstatus" class="form-select">
            <option value="Proses"
            <?=$data['status']=="Proses" ? "selected" : "";?>>Proses</option>

            <option value="Sudah Dipindahkan"
            <?=$data['status']=="Sudah Dipindahkan" ? "selected" : "";?>>Sudah Dipindahkan</option>
        </select>
    </div>

    <a href="./?page=pengaduan" class="btn btn-secondary">Batal</a>

    <button type="submit" name="csimpan" class="btn btn-primary">
        Simpan Perubahan
    </button>

</form>
<?php

if($data['gambar']!=""){
  echo"<img src='../assets/img2/$data[gambar]' height='100' width='150'>";
}

?>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer"></div>
                  <!-- /.card-footer -->
                </div>
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>