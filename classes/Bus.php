<?php
class Bus {
    private $conn;
    private $table_name = "buses";

    public $id;
    public $bus_no;
    public $capacity;
    public $model;
    public $status;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get total bus count
    public function getCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Get count by status (active, maintenance, inactive)
    public function getCountByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Get all buses
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY bus_no ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get a single bus by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create bus
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET bus_no=:bus_no, capacity=:capacity, model=:model, status=:status";
        $stmt = $this->conn->prepare($query);

        $this->bus_no = htmlspecialchars(strip_tags($this->bus_no));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->model = htmlspecialchars(strip_tags($this->model));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":bus_no", $this->bus_no);
        $stmt->bindParam(":capacity", $this->capacity);
        $stmt->bindParam(":model", $this->model);
        $stmt->bindParam(":status", $this->status);

        try {
            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    // Update bus
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET bus_no=:bus_no, capacity=:capacity, model=:model, status=:status WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->bus_no = htmlspecialchars(strip_tags($this->bus_no));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->model = htmlspecialchars(strip_tags($this->model));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":bus_no", $this->bus_no);
        $stmt->bindParam(":capacity", $this->capacity);
        $stmt->bindParam(":model", $this->model);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(':id', $this->id);

        try {
            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    // Delete bus
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
