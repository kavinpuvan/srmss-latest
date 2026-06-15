<?php
class FuelLog {
    private $conn;
    private $table_name = "fuel_logs";

    public $id;
    public $bus_id;
    public $fuel_amount_litres;
    public $cost;
    public $log_date;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get total fuel cost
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

    // Get recent fuel logs with bus info
    public function getRecent($limit = 5) {
        $query = "SELECT f.*, b.bus_no 
                  FROM " . $this->table_name . " f
                  JOIN buses b ON f.bus_id = b.id
                  ORDER BY f.log_date DESC, f.id DESC 
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
    // Get all fuel logs
    public function getAll() {
        $query = "SELECT f.*, b.bus_no 
                  FROM " . $this->table_name . " f
                  JOIN buses b ON f.bus_id = b.id
                  ORDER BY f.log_date DESC, f.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get a single fuel log by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create fuel log
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET bus_id=:bus_id, fuel_amount_litres=:fuel_amount_litres, cost=:cost, log_date=:log_date";
        $stmt = $this->conn->prepare($query);

        $this->bus_id = htmlspecialchars(strip_tags($this->bus_id));
        $this->fuel_amount_litres = htmlspecialchars(strip_tags($this->fuel_amount_litres));
        $this->cost = htmlspecialchars(strip_tags($this->cost));
        $this->log_date = htmlspecialchars(strip_tags($this->log_date));

        $stmt->bindParam(":bus_id", $this->bus_id);
        $stmt->bindParam(":fuel_amount_litres", $this->fuel_amount_litres);
        $stmt->bindParam(":cost", $this->cost);
        $stmt->bindParam(":log_date", $this->log_date);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update fuel log
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET bus_id=:bus_id, fuel_amount_litres=:fuel_amount_litres, cost=:cost, log_date=:log_date WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->bus_id = htmlspecialchars(strip_tags($this->bus_id));
        $this->fuel_amount_litres = htmlspecialchars(strip_tags($this->fuel_amount_litres));
        $this->cost = htmlspecialchars(strip_tags($this->cost));
        $this->log_date = htmlspecialchars(strip_tags($this->log_date));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":bus_id", $this->bus_id);
        $stmt->bindParam(":fuel_amount_litres", $this->fuel_amount_litres);
        $stmt->bindParam(":cost", $this->cost);
        $stmt->bindParam(":log_date", $this->log_date);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete fuel log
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
