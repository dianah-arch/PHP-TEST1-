<?php
require_once "db.php";

class Staff {
    private $db;

    public function __construct() {
        $this->db = new database ();
    }

    // CREATE
    public function create($first_name, $last_name, $email, $phone, $position, $salary, $date_hired) {
        $stmt = $this->db->conn->prepare(
            "INSERT INTO staff (first_name, last_name, email, phone, position, salary, date_hired) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) die("Prepare failed: " . $this->db->conn->error);

        $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $position, $salary, $date_hired);
        $result = $stmt->execute();
        $stmt->close();
        $this->db->close();
        return $result;
    }

    // READ
    public function read() {
        $sql = "SELECT * FROM staff";
        $result = $this->db->conn->query($sql);
        if (!$result) die("Query failed: " . $this->db->conn->error);
        return $result;
    }

    // GET ONE RECORD
    public function getById($id) {
        $stmt = $this->db->conn->prepare("SELECT * FROM staff WHERE id=?");
        if (!$stmt) die("Prepare failed: " . $this->db->conn->error);

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }

    // UPDATE
    public function update($id, $first_name, $last_name, $email, $phone, $position, $salary, $date_hired) {
        $stmt = $this->db->conn->prepare(
            "UPDATE staff SET first_name=?, last_name=?, email=?, phone=?, position=?, salary=?, date_hired=? WHERE id=?"
        );
        if (!$stmt) die("Prepare failed: " . $this->db->conn->error);

        $stmt->bind_param("sssssssi", $first_name, $last_name, $email, $phone, $position, $salary, $date_hired, $id);
        $result = $stmt->execute();
        $stmt->close();
        $this->db->close();
        return $result;
    }

    // DELETE
    public function delete($id) {
        $stmt = $this->db->conn->prepare("DELETE FROM staff WHERE id=?");
        if (!$stmt) die("Prepare failed: " . $this->db->conn->error);

        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        $this->db->close();
        return $result;
    }
}
?>
