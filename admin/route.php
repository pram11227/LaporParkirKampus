<?php

$p=$_GET['page'];

switch ($p) {
	case 'lapor_pengaduan':
		require_once 'pengaduan.php';
		break;
	
	case 'beranda':
		require_once 'beranda.php';
		break;

	case 'status-pengaduan':
		require_once 'status.php';
		break;

	case 'hapus-pengaduan':
		require_once 'del-pengaduan.php';
		break;

	
	default:
		require_once 'beranda.php';
		break;
}