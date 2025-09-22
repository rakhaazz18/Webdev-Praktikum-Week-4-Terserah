<?php

require_once "Mhs.php";

class MahasiswaBeasiswa extends Mahasiswa {
    private $ipk, 
            $jenisBeasiswa;

    public function __construct($id = null, $nama = null, $nim = null, $jurusan = null, $email = null, $foto = null, $ipk = null, $jenisBeasiswa = null) {
        parent::__construct($id, $nama, $nim, $jurusan, $email, $foto);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function setIpk($ipk) {
        $this->ipk = $ipk;
    }

    public function getIpk() {
        return $this->ipk;
    }

    public function setJenisBeasiswa($jenisBeasiswa) {
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function getJenisBeasiswa() {
        return $this->jenisBeasiswa;
    }
}