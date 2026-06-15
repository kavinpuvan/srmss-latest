<?php
class Route {
    private $conn;
    private $table_name = "routes";

    public $id;
    public $route_name;
    public $start_location;
    public $start_lat;
    public $start_lng;
    public $end_location;
    public $end_lat;
    public $end_lng;
    public $distance_km;
    public $duration_minutes;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get total route count
    public function getCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Get all routes
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY route_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get a single route by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create route
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET route_name=:route_name, start_location=:start_location, start_lat=:start_lat, start_lng=:start_lng, end_location=:end_location, end_lat=:end_lat, end_lng=:end_lng, distance_km=:distance_km, duration_minutes=:duration_minutes";
        $stmt = $this->conn->prepare($query);

        $this->route_name = htmlspecialchars(strip_tags($this->route_name));
        $this->start_location = htmlspecialchars(strip_tags($this->start_location));
        $this->start_lat = !empty($this->start_lat) ? htmlspecialchars(strip_tags($this->start_lat)) : null;
        $this->start_lng = !empty($this->start_lng) ? htmlspecialchars(strip_tags($this->start_lng)) : null;
        $this->end_location = htmlspecialchars(strip_tags($this->end_location));
        $this->end_lat = !empty($this->end_lat) ? htmlspecialchars(strip_tags($this->end_lat)) : null;
        $this->end_lng = !empty($this->end_lng) ? htmlspecialchars(strip_tags($this->end_lng)) : null;
        $this->distance_km = htmlspecialchars(strip_tags($this->distance_km));
        $this->duration_minutes = htmlspecialchars(strip_tags($this->duration_minutes));

        $stmt->bindParam(":route_name", $this->route_name);
        $stmt->bindParam(":start_location", $this->start_location);
        $stmt->bindParam(":start_lat", $this->start_lat);
        $stmt->bindParam(":start_lng", $this->start_lng);
        $stmt->bindParam(":end_location", $this->end_location);
        $stmt->bindParam(":end_lat", $this->end_lat);
        $stmt->bindParam(":end_lng", $this->end_lng);
        $stmt->bindParam(":distance_km", $this->distance_km);
        $stmt->bindParam(":duration_minutes", $this->duration_minutes);

        try {
            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    // Update route
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET route_name=:route_name, start_location=:start_location, start_lat=:start_lat, start_lng=:start_lng, end_location=:end_location, end_lat=:end_lat, end_lng=:end_lng, distance_km=:distance_km, duration_minutes=:duration_minutes WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->route_name = htmlspecialchars(strip_tags($this->route_name));
        $this->start_location = htmlspecialchars(strip_tags($this->start_location));
        $this->start_lat = !empty($this->start_lat) ? htmlspecialchars(strip_tags($this->start_lat)) : null;
        $this->start_lng = !empty($this->start_lng) ? htmlspecialchars(strip_tags($this->start_lng)) : null;
        $this->end_location = htmlspecialchars(strip_tags($this->end_location));
        $this->end_lat = !empty($this->end_lat) ? htmlspecialchars(strip_tags($this->end_lat)) : null;
        $this->end_lng = !empty($this->end_lng) ? htmlspecialchars(strip_tags($this->end_lng)) : null;
        $this->distance_km = htmlspecialchars(strip_tags($this->distance_km));
        $this->duration_minutes = htmlspecialchars(strip_tags($this->duration_minutes));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":route_name", $this->route_name);
        $stmt->bindParam(":start_location", $this->start_location);
        $stmt->bindParam(":start_lat", $this->start_lat);
        $stmt->bindParam(":start_lng", $this->start_lng);
        $stmt->bindParam(":end_location", $this->end_location);
        $stmt->bindParam(":end_lat", $this->end_lat);
        $stmt->bindParam(":end_lng", $this->end_lng);
        $stmt->bindParam(":distance_km", $this->distance_km);
        $stmt->bindParam(":duration_minutes", $this->duration_minutes);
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

    // Delete route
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
