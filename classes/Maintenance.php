<?php
class Maintenance {
    private $conn;
    private $table_name = "maintenance_logs";

    public $id;
    public $bus_id;
    public $description;
    public $cost;
    public $log_date;
    public $status;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get count of pending maintenance tasks
    public function getPendingCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = 'pending'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Get total maintenance costs
    public function getTotalCost($start_date = null, $end_date = null) {
        $query = "SELECT SUM(cost) as total FROM " . $this->table_name;
        
        $conditions = [];
        if ($start_date) {
            $conditions[] = "log_date >= :start_date";
        }
        if ($end_date) {
            $conditions[] = "log_date <= :end_date";
        }
        
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($start_date) {
            $stmt->bindParam(':start_date', $start_date);
        }
        if ($end_date) {
            $stmt->bindParam(':end_date', $end_date);
        }
        
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'] ?? 0.00;
    }

    // Get recent maintenance logs with bus info
    public function getRecent($limit = 5) {
        $query = "SELECT m.*, b.bus_no 
                  FROM " . $this->table_name . " m
                  JOIN buses b ON m.bus_id = b.id
                  ORDER BY m.log_date DESC, m.id DESC 
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
    // Get all maintenance logs
    public function getAll() {
        $query = "SELECT m.*, b.bus_no 
                  FROM " . $this->table_name . " m
                  JOIN buses b ON m.bus_id = b.id
                  ORDER BY m.log_date DESC, m.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get a single maintenance log by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create maintenance log
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET bus_id=:bus_id, description=:description, cost=:cost, log_date=:log_date, status=:status";
        $stmt = $this->conn->prepare($query);

        $this->bus_id = htmlspecialchars(strip_tags($this->bus_id));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->cost = htmlspecialchars(strip_tags($this->cost));
        $this->log_date = htmlspecialchars(strip_tags($this->log_date));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":bus_id", $this->bus_id);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":cost", $this->cost);
        $stmt->bindParam(":log_date", $this->log_date);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update maintenance log
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET bus_id=:bus_id, description=:description, cost=:cost, log_date=:log_date, status=:status WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->bus_id = htmlspecialchars(strip_tags($this->bus_id));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->cost = htmlspecialchars(strip_tags($this->cost));
        $this->log_date = htmlspecialchars(strip_tags($this->log_date));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":bus_id", $this->bus_id);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":cost", $this->cost);
        $stmt->bindParam(":log_date", $this->log_date);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete maintenance log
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
