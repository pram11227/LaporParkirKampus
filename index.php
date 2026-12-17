<?php
session_start();
error_reporting(0);
if($_POST['clogin']){

  $tuser=$_POST['tuser'];
  $tpass=md5($_POST['tpass']);

  require_once 'config.php';
  $db=new Database();

  $ada=$db->countWhere("users",[
    'user'=>$tuser,
    'pass'=>$tpass
  ]);

  if($ada>0){
    $d=$db->get("users",['user'=>$tuser]);
    $role=$d['role'];

    $_SESSION[$role]=true;
    $_SESSION['user']=$tuser;
    header("location: ./$role");
  }else{
    echo "<script>alert('Username atau Password salah!');</script>";
  }

  // $sql="select count(*) from users where user='$tuser' and pass=md5('$tpass')";
  // $conn->query($sql)


}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AYO LAPOR PARKIR SEMBARANGAN DI LINGKUNGAN KAMPUS</title>
    <link rel="icon" type="image/png" href="assets/img/logopo.jpg">
    <!-- SEO Optimization -->
    <meta name="description" content="WEBSITE LAPOR PARKIR SEMBARANGAN DI LINGKUNGAN KAMPUS">
    <meta name="author" content="Spark Admin Team">
    
    <!-- Favicon -->
   
    
    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="assets/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/libs/bootstrap-icons/bootstrap-icons.css">
    
    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

    <!-- ==========================================
         START: Authentication Container & Login Card
         ========================================== -->
    <div class="login-wrapper">
        <!-- Glowing background shapes for modern visual appearance -->
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>
        
        <!-- Main centered login card -->
        <div class="login-card">
            
            <!-- Brand Identity -->
            <a class="login-brand text-decoration-none">
                <i class="fa-solid fa-motorcycle"></i>
                <span>LaporParkirKampus</span>
            </a>
            
            <p class="login-subtitle">Login Untuk Melaporkan Parkir Sembarangan Kampus</p>
            
            <!-- Login Form -->
           <form action="#" method="post">
            <label class="visually-hidden" for="loginEmail">Username</label>
            <div class="input-group mb-3">
              <input id="loginEmail" type="text" class="form-control" placeholder="Username" name="tuser"
              required />
              <div class="input-group-text">
                <span class="bi bi-people"></span>
              </div>
            </div>
            <label class="visually-hidden" for="loginPassword">Password</label>
            <div class="input-group mb-3">
              <input
                id="loginPassword"
                type="password"
                class="form-control"
                placeholder="Password"
                name="tpass"
                required
              />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <!--begin::Row-->
            <div class="row">
              <div class="col-8">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                  <label class="form-check-label" for="flexCheckDefault"> Ingat saya</label>
                </div>
              </div>
              <!-- /.col -->
              <div class="col-4">
                <div class="d-grid gap-2">
                  <input type="submit" class="btn-login" name="clogin" value="Masuk">
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>
            
            <!-- Divider -->
           
            
            <!-- Social Logins -->
            <div class="social-login-grid">
                
                
            </div>
            <!-- Footer Link -->
            <p class="login-footer-text">
              
            Bagi Mahasiswa Login Menggunakan NIM Dan Password Berupa NIM
            </p>
            
        </div>
    </div>
    <!-- END: Authentication Container -->

    <!-- Local Bootstrap bundle -->
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Authentication interactions script -->
    <script src="assets/js/auth.js"></script>
</body>
</html>