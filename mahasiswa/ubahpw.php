
<?php

if($_POST['csimpan']){

    $tlama=md5($_POST['tlama']);
    $tbaru=md5($_POST['tbaru']);
    $tkonfirmasi=md5($_POST['tkonfirmasi']);

    $user=$_SESSION['user'];

    $data=$db->get("users",['user'=>$user]);

    if($data['pass']!=$tlama){
        echo "<script>alert('Password lama salah!');</script>";
    }elseif($tbaru!=$tkonfirmasi){
        echo "<script>alert('Konfirmasi password tidak sama!');</script>";
    }else{

        $db->save("users",[
            'pass'=>$tbaru
        ],[
            'user'=>$user
        ]);

        echo "<script>alert('Password berhasil diubah!');</script>";
    }
}
?>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Ubah Password</h3>
            </div>

            <div class="card-body">

                <form method="post" action="">

                    <div class="mb-3">
                        <label>Password Lama</label>
                        <input type="password" name="tlama"
                        class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password Baru</label>
                        <input type="password" name="tbaru"
                        class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="tkonfirmasi"
                        class="form-control" required>
                    </div>

                    <button type="submit" name="csimpan"
                    value="1" class="btn btn-primary">
                        Simpan Password
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
