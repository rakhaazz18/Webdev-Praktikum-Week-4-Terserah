<?php
require_once "Mahasiswa.php";

class Kelas {
    protected $ruangkelas;
    protected Mahasiswa $mahasiswa;

    public function __construct($ruangkelas = null, Mahasiswa $mahasiswa = null) {
        $this->ruangkelas = $ruangkelas;
        $this->mahasiswa = $mahasiswa;
}

public function setRuangKelas($ruangkelas) {
    $this->ruangkelas = $ruangkelas;
}
public function getRuangKelas() {
    return $this->ruangkelas;
}
public function setMahasiswa($mahasiswa) {
    $this->mahasiswa = $mahasiswa;
}
public function getMahasiswa() {
    return $this->mahasiswa;
}
    public function tampilkanKelas() {
        echo "Ruang Kelas" . $this->ruangkelas . "<br>";
        if ($this->mahasiswa) {
            $this->mahasiswa->tampilkanData();
        }
    }
}
?>