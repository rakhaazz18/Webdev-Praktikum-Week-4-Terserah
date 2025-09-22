<?php
class Mahasiswa {
    protected $id, 
              $nama, 
              $nim, 
              $jurusan, 
              $email, 
              $foto;
    public function __construct($id, $nama, $nim, $jurusan, $email, $foto) {
        $this->id = $id;
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
        $this->email = $email;
        $this->foto = $foto;
    }
}