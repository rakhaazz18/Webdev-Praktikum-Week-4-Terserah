<?php
class Mahasiswa
{
    public $id,
        $nama,
        $nim,
        $jurusan,
        $email,
        $foto;

    public function __construct($id, $nama, $nim, $jurusan, $email, $foto)
    {
        $this->id = $id;
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
        $this->email = $email;
        $this->foto = $foto;
    }

    public function tampilkanData()
    {
        echo "No    : " . $this->id . "<br>";
        echo "Nama  : " . $this->nama . "<br>";
        echo "NIM   : " . $this->nim . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
        echo "Email : " . $this->email . "<br>";
        echo "Foto  : " . $this->foto . "<br>";
    }
}

class MahasiswaBeasiswa extends Mahasiswa
{
    private $ipk,
        $jenisBeasiswa;

    public function __construct($id, $nama, $nim, $jurusan, $email, $foto, $ipk, $jenisBeasiswa)
    {
        parent::__construct($id, $nama, $nim, $jurusan, $email, $foto);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }
}
