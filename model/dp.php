<?php
// MODEL: all database operations for the Customer (user) category.
class mydb
{
    private $allowedTables = ["users"];

    private function t($table)
    {
        if (!in_array($table, $this->allowedTables, true)) {
            die("Invalid table");
        }
        return "`" . $table . "`";
    }

    // 1. Open connection
    function openConn()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli("localhost", "root", "", "E-ride-service");
        if ($conn->connect_error) {
            die("Connection Failed");
        }
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    // 2. CREATE - insert a new customer
    function insertUsers($conn, $table, $name, $email, $password, $mobile, $vehicle, $pickup, $purpose, $emergency, $terms)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $terms = (int)$terms;
        $sql = "INSERT INTO " . $this->t($table) . "
                (name, email, password, mobile, vehicle, pickup_area, travel_purpose, emergency, terms)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) { return false; }
        $stmt->bind_param("ssssssssi", $name, $email, $password, $mobile, $vehicle, $pickup, $purpose, $emergency, $terms);
        return $stmt->execute();
    }

    // 3. READ - all customers
    function getAllUsers($conn, $table)
    {
        return $conn->query("SELECT * FROM " . $this->t($table) . " ORDER BY id DESC");
    }

    // 4. READ - one customer by id
    function getUserByID($conn, $table, $id)
    {
        $stmt = $conn->prepare("SELECT * FROM " . $this->t($table) . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    // 5. SEARCH - by name
    function searchUserByName($conn, $table, $name)
    {
        $stmt = $conn->prepare("SELECT * FROM " . $this->t($table) . " WHERE name LIKE ? ORDER BY id DESC");
        $like = "%" . $name . "%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        return $stmt->get_result();
    }

    // 6. SEARCH - by email
    function searchUserByEmail($conn, $table, $email)
    {
        $stmt = $conn->prepare("SELECT * FROM " . $this->t($table) . " WHERE email LIKE ? ORDER BY id DESC");
        $like = "%" . $email . "%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        return $stmt->get_result();
    }

    // 7. FILTER - by vehicle
    function filterUserByVehicle($conn, $table, $vehicle)
    {
        $stmt = $conn->prepare("SELECT * FROM " . $this->t($table) . " WHERE vehicle = ? ORDER BY id DESC");
        $stmt->bind_param("s", $vehicle);
        $stmt->execute();
        return $stmt->get_result();
    }

    // 8. UPDATE - profile
    function updateUserByID($conn, $table, $name, $email, $mobile, $vehicle, $pickup, $purpose, $emergency, $id)
    {
        $sql = "UPDATE " . $this->t($table) . " SET name=?, email=?, mobile=?, vehicle=?,
                pickup_area=?, travel_purpose=?, emergency=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) { return false; }
        $stmt->bind_param("sssssssi", $name, $email, $mobile, $vehicle, $pickup, $purpose, $emergency, $id);
        return $stmt->execute();
    }

    // 9. UPDATE - password
    function updatePassword($conn, $table, $id, $newPassword)
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE " . $this->t($table) . " SET password=? WHERE id=?");
        $stmt->bind_param("si", $hash, $id);
        return $stmt->execute();
    }

    // 10. DELETE - customer by id
    function deleteUserByID($conn, $table, $id)
    {
        $stmt = $conn->prepare("DELETE FROM " . $this->t($table) . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // 11. COUNT - customers (optionally per vehicle)
    function countUsers($conn, $table)
    {
        $row = $conn->query("SELECT COUNT(*) AS total FROM " . $this->t($table))->fetch_assoc();
        return $row["total"];
    }

    function countByVehicle($conn, $table)
    {
        return $conn->query("SELECT vehicle, COUNT(*) AS total FROM " . $this->t($table) . " GROUP BY vehicle");
    }

    // 12. LOGIN - returns the user row or false
    function loginUser($conn, $table, $email, $password, $category)
    {
        $stmt = $conn->prepare("SELECT * FROM " . $this->t($table) . " WHERE email = ? AND category = ?");
        $stmt->bind_param("ss", $email, $category);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row && password_verify($password, $row["password"])) {
            return $row;
        }
        return false;
    }

    // 13. Get by email
    function getUserByEmail($conn, $table, $email)
    {
        $stmt = $conn->prepare("SELECT * FROM " . $this->t($table) . " WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result();
    }

    // 14. Email taken by someone else? (used by AJAX + validation)
    function emailExists($conn, $table, $email, $exceptId = 0)
    {
        $stmt = $conn->prepare("SELECT id FROM " . $this->t($table) . " WHERE email = ? AND id <> ?");
        $stmt->bind_param("si", $email, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}
?>
