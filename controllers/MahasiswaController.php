<?php
require_once 'config/Database.php';
require_once 'models/MahasiswaModel.php';

class MahasiswaController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->model = new MahasiswaModel($db);
    }

    public function index() {
        $keyword = isset($_GET['search']) ? $_GET['search'] : "";
        $stmt = $this->model->read($keyword);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once 'views/list.php';
    }

    public function create() {
        require_once 'views/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->create($_POST['nim'], $_POST['nama'], $_POST['kelas'], $_POST['nilai_tugas']);
            header("Location: index.php");
        }
    }

    public function edit() {
        $id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID tidak ditemukan.');
        $data = $this->model->getById($id);
        require_once 'views/edit.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->update($_POST['id'], $_POST['nim'], $_POST['nama'], $_POST['kelas'], $_POST['nilai_tugas']);
            header("Location: index.php");
        }
    }

    public function delete() {
        $id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID tidak ditemukan.');
        $this->model->delete($id);
        header("Location: index.php");
    }
}
?>