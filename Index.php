<?php
require_once "Mahasiswa.php";
require_once "Kelas.php";
require_once "beasiswa.php";

$mhs1 = new MhsBeasiswa(1,"Chloe","000001","IMT","Chloe@gmail.com", "Chloe.jpg", "4", "Ruby");

$mhs2 = new MhsBeasiswa();
$mhs2 -> setId("2");
$mhs2 ->setNama("Rimuru");
$mhs2 ->setNIM("000002");
$mhs2 -> setJurusan("IMT");
$mhs2 -> setEmail("Rimuru@gmail.com");
$mhs2 ->setfoto("Rimuru.jpg");
$mhs2 ->setIpk("4");
$mhs2 -> setjenisBeasiswa("Ruby");

$kelas1 = new Kelas("505",$mhs1);
$kelas2 = new Kelas("504",$mhs2);

$kelas1 -> tampilkanKelas();
$kelas2 -> tampilkanKelas();
?>