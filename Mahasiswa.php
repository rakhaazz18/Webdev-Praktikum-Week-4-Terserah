<?php
class Mahasiswa {
    protected $id,
              $nama,
              $nim,
              $jurusan,
              $email,
              $foto;
    
    public function __construct($id = null, $nama = null, $nim = null, $jurusan = null, $email = null , $foto = null, $ipk = null, $jenisBeasiswa = null) {
        $this->id = $id;
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
        $this->email = $email;
        $this->foto = $foto;
    }

    public function setId($id) {
        $this->id = $id;
}
    public function getId() {
        return $this->id;
}
    public function setNama($nama){
        if(!is_string($nama)){
            throw new Exception("Nama harus string");
        }
        $this->nama = $nama;
    }
    public function getNama() {
        return $this->nama;
    }
    public function setNIM($nim){
        $this->nim = $nim;
    }
    public function getNim(){
        return $this->nim;
    }
    public function setJurusan($jurusan){
        $this->jurusan = $jurusan;
    }
    public function getJurusan(){
        return $this->jurusan;
    }
    public function setEmail($email){
        $this->email = $email;
    }
    public function getEmail(){
        return $this->email;
    }
    public function setfoto($foto){
        $this->foto = $foto;
    }
    public function getFoto(){
        return $this->foto;
    }
    public function tampilkanData(){
        echo "Nama = ". $this->nama ."<br>";
        echo "NIM = ". $this->nim ."<br>";
        echo "Jurusan = ". $this->jurusan ."<br>";
        echo "Email = ". $this->email ."<br>";
        echo "Foto = ". $this->foto ."<br>";
    }
}
?>