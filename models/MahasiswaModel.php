<?php
class MahasiswaModel {
    private $conn;
    private $table_name = "mahasiswa";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Tampilkan & Cari Data
    public function read($keyword = "") {
        $query = "SELECT * FROM " . $this->table_name;
        if (!empty($keyword)) {
            $query .= " WHERE nama LIKE :keyword OR nim LIKE :keyword";
        }
        $query .= " ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);

        if (!empty($keyword)) {
            $keyword = "%{$keyword}%";
            $stmt->bindParam(':keyword', $keyword);
        }

        $stmt->execute();
        return $stmt;
    }

    // Tambah Data
    public function create($nim, $nama, $kelas, $nilai_tugas) {
        $query = "INSERT INTO " . $this->table_name . " SET nim=:nim, nama=:nama, kelas=:kelas, nilai_tugas=:nilai_tugas";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nim", htmlspecialchars(strip_tags($nim)));
        $stmt->bindParam(":nama", htmlspecialchars(strip_tags($nama)));
        $stmt->bindParam(":kelas", htmlspecialchars(strip_tags($kelas)));
        $stmt->bindParam(":nilai_tugas", htmlspecialchars(strip_tags($nilai_tugas)));
        
        return $stmt->execute();
    }

    // Ambil 1 Data untuk Edit
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update Data
    public function update($id, $nim, $nama, $kelas, $nilai_tugas) {
        $query = "UPDATE " . $this->table_name . " SET nim=:nim, nama=:nama, kelas=:kelas, nilai_tugas=:nilai_tugas WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nim", htmlspecialchars(strip_tags($nim)));
        $stmt->bindParam(":nama", htmlspecialchars(strip_tags($nama)));
        $stmt->bindParam(":kelas", htmlspecialchars(strip_tags($kelas)));
        $stmt->bindParam(":nilai_tugas", htmlspecialchars(strip_tags($nilai_tugas)));
        $stmt->bindParam(":id", htmlspecialchars(strip_tags($id)));

        return $stmt->execute();
    }

    // Hapus Data
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }
}
?>