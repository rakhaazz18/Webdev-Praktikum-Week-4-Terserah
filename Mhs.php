<?php

require_once "Mhs.php";
require_once "Beasiswa.php";
require_once "Kelas.php";

//langsung menggunakan contructor
$mhs1 = new Mahasiswa(1, "Budi", "0110221001", "Teknik Informatika", "budi@ciputra.ac.id", "budi.jpg",3.5,"Gold");


//diisi lewat setter
$mhs2 = new Mahasiswa();
$mhs2->setId(2);
$mhs2->setNama("Andi");
$mhs2->setNim("0110221002");
$mhs2->setJurusan("Sistem Informasi");
$mhs2->setEmail("andi@ciputra.ac.id");
$mhs2->setFoto("andi.jpg");
$mhs2->setIpk(3.7);
$mhs2->setJenisBeasiswa("Platinum");

//Masukkan ke kelas
$kelas1 = new Kelas("606", $mhs1);
$kelas2 = new Kelas("607", $mhs2);

//Tampilkan data
$kelas1->tampilkanKelas();
$kelas2->tampilkanKelas();

//laury channnnnnnnnnnnnnnnn