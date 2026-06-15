<?php
class Schedule {
    private $conn;
    private $table_name = "schedules";

    public $id;
    public $route_id;
    public $bus_id;
    public $driver_id;
    public $departure_time;
    public $arrival_time;
    public $status;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get total schedules count
    public function getCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Get count of schedules today
    public function getCountToday() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE DATE(departure_time) = CURRENT_DATE()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Get count of schedules by status
    public function getCountByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Get upcoming schedules with details
    public function getUpcomingSchedules($limit = 5) {
        $query = "SELECT s.id, s.departure_time, s.arrival_time, s.status, 
                         r.route_name, b.bus_no, d.name as driver_name,
                         s.route_id, s.bus_id, s.driver_id
                  FROM " . $this->table_name . " s
                  JOIN routes r ON s.route_id = r.id
                  JOIN buses b ON s.bus_id = b.id
                  JOIN drivers d ON s.driver_id = d.id
                  ORDER BY s.departure_time ASC 
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        // Bind parameter for LIMIT
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function getAllSchedules() {
        $query = "SELECT s.id, s.departure_time, s.arrival_time, s.status, 
                         r.route_name, b.bus_no, d.name as driver_name,
                         s.route_id, s.bus_id, s.driver_id
                  FROM " . $this->table_name . " s
                  JOIN routes r ON s.route_id = r.id
                  JOIN buses b ON s.bus_id = b.id
                  JOIN drivers d ON s.driver_id = d.id
                  ORDER BY s.departure_time DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Check for scheduling conflicts for a bus or driver
    public function hasConflict($bus_id, $driver_id, $departure_time, $arrival_time, $exclude_id = null) {
        // We only check conflicts for scheduled or active trips (completed/cancelled don't cause conflicts)
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE (bus_id = :bus_id OR driver_id = :driver_id) 
                  AND status IN ('scheduled', 'active')
                  AND (
                      (departure_time < :arrival_time AND arrival_time > :departure_time)
                  )";
                  
        if ($exclude_id !== null) {
            $query .= " AND id != :exclude_id";
        }

        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->bindParam(':driver_id', $driver_id);
        $stmt->bindParam(':departure_time', $departure_time);
        $stmt->bindParam(':arrival_time', $arrival_time);
        
        if ($exclude_id !== null) {
            $stmt->bindParam(':exclude_id', $exclude_id);
        }

        $stmt->execute();
        $row = $stmt->fetch();
        
        return $row['total'] > 0;
    }

    // Create schedule
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET route_id=:route_id, bus_id=:bus_id, driver_id=:driver_id, departure_time=:departure_time, arrival_time=:arrival_time, status=:status";
        $stmt = $this->conn->prepare($query);

        $this->route_id = htmlspecialchars(strip_tags($this->route_id));
        $this->bus_id = htmlspecialchars(strip_tags($this->bus_id));
        $this->driver_id = htmlspecialchars(strip_tags($this->driver_id));
        $this->departure_time = htmlspecialchars(strip_tags($this->departure_time));
        $this->arrival_time = htmlspecialchars(strip_tags($this->arrival_time));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":route_id", $this->route_id);
        $stmt->bindParam(":bus_id", $this->bus_id);
        $stmt->bindParam(":driver_id", $this->driver_id);
        $stmt->bindParam(":departure_time", $this->departure_time);
        $stmt->bindParam(":arrival_time", $this->arrival_time);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update schedule
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET route_id=:route_id, bus_id=:bus_id, driver_id=:driver_id, departure_time=:departure_time, arrival_time=:arrival_time, status=:status WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->route_id = htmlspecialchars(strip_tags($this->route_id));
        $this->bus_id = htmlspecialchars(strip_tags($this->bus_id));
        $this->driver_id = htmlspecialchars(strip_tags($this->driver_id));
        $this->departure_time = htmlspecialchars(strip_tags($this->departure_time));
        $this->arrival_time = htmlspecialchars(strip_tags($this->arrival_time));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":route_id", $this->route_id);
        $stmt->bindParam(":bus_id", $this->bus_id);
        $stmt->bindParam(":driver_id", $this->driver_id);
        $stmt->bindParam(":departure_time", $this->departure_time);
        $stmt->bindParam(":arrival_time", $this->arrival_time);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete schedule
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
