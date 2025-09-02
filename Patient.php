<?php
// get the database connection file
require_once 'database.php';

class patient{
    private $conn;
    private $table= 'tlb_patient';

    //pateint constructor
    public function __construct(){
        $database = new Database();
        $this->conn = $database->getConnection();
    }


    public function create ($first_name, $last_name, $email){
        $sql = "INSERT INTO " . $this->table . "(first_name, last_name, email) VALUES (:first_name, :last_name, :email)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['first_name' => $first_name, 'last_name' => $last_name, 'email' => $email]);
    }

    public function readAll(){
        $sql = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->query($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }

    public function update($id, $first_name, $last_name, $email){
        $sql = "UPDATE " . $this->table . " SET first_name = :first_name, last_name = :last_name, email = :email WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id, 'first_name' => $first_name, 'last_name' => $last_name, 'email' => $email]);
    }

    public function delete($id){
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }





}

?>