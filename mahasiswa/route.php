<?php

$p=$_GET['page'];

switch ($p) {
	case 'pengaduan':
		require_once 'pengaduan.php';
		break;

	
	case 'beranda':
		require_once 'beranda.php';
		break;
	
	case 'tambah-pengaduan':
		require_once 'lapor_parkir.php';
		break;
	
	case 'ubah_pw':
    require_once 'ubahpw.php';
    break;

	default:
		require_once 'beranda.php';
		break;
}