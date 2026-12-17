<?php

$id=$_GET['id'];
if(!empty($id)){

$d=$db->get("pengaduan",['id'=>$id]);
if($d['gambar']!=""){
  unlink("../assets/img2/$d[gambar]");
}

$db->del("pengaduan",['id'=>$id]);
echo "<script>window.location.assign('./?page=lapor_pengaduan');</script>";
}