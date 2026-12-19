<?php
class mydb
{
    function openConn()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli("localhost", "root", "", "e_ride");
        if ($conn->connect_error) {
            die("Database connection failed: " . $conn->connect_error);
        }
        return $conn;
    }

    function closeConn($conn)
    {
        $conn->close();
    }

    // 1. CREATE: new manager account (returns new id, or false)
    function insertManager($conn, $table, $fullname, $email, $phone, $dob, $username, $password, $employeeId, $staffCount, $shift)
    {
        $sql = "INSERT INTO $table (fullname,email,phone,dob,username,password,employee_id,staff_count,shift)
                VALUES (?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("sssssssis", $fullname, $email, $phone, $dob, $username, $password, $employeeId, $staffCount, $shift);
        if ($stmt->execute()) {
            $id = $conn->insert_id;
            $stmt->close();
            return $id;
        }
        $stmt->close();
        return false;
    }

    // 2. CREATE: new station for a manager
    function insertStation($conn, $table, $managerId, $name, $address, $block, $area, $capacity)
    {
        $sql = "INSERT INTO $table (manager_id,station_name,station_address,block,area,capacity)
                VALUES (?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("issssi", $managerId, $name, $address, $block, $area, $capacity);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // 3. READ: login check (username or email). Returns the manager row, or false
    function checkLogin($conn, $table, $login, $password)
    {
        $sql = "SELECT * FROM $table WHERE username=? OR email=?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row && password_verify($password, $row["password"])) {
            return $row;
        }
        return false;
    }

    // 4. READ: is this username / email already used by someone else?
    function isTaken($conn, $table, $field, $value, $excludeId = 0)
    {
        if (!in_array($field, ["username", "email"], true)) {
            return false;
        }
        $sql = "SELECT id FROM $table WHERE $field=? AND id<>?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $value, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        $taken = $stmt->num_rows > 0;
        $stmt->close();
        return $taken;
    }

    // 5. READ: one manager (profile)
    function getManagerById($conn, $table, $id)
    {
        $sql = "SELECT * FROM $table WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    // 6. UPDATE: manager profile
    function updateManagerById($conn, $table, $fullname, $email, $phone, $dob, $employeeId, $staffCount, $shift, $id)
    {
        $sql = "UPDATE $table SET fullname=?, email=?, phone=?, dob=?, employee_id=?, staff_count=?, shift=?
                WHERE id=?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("sssssisi", $fullname, $email, $phone, $dob, $employeeId, $staffCount, $shift, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // 7. READ: all stations of one manager
    function getStationsByManager($conn, $table, $managerId)
    {
        $sql = "SELECT * FROM $table WHERE manager_id=? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $managerId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // 8. READ (SEARCH): stations of one manager matching name / block / area
    function searchStations($conn, $table, $managerId, $keyword)
    {
        $like = "%" . $keyword . "%";
        $sql = "SELECT * FROM $table
                WHERE manager_id=? AND (station_name LIKE ? OR block LIKE ? OR area LIKE ?)
                ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $managerId, $like, $like, $like);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // 9. READ: one station (only if it belongs to this manager)
    function getStationById($conn, $table, $id, $managerId)
    {
        $sql = "SELECT * FROM $table WHERE id=? AND manager_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $managerId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    // 10. UPDATE: station
    function updateStationById($conn, $table, $name, $address, $block, $area, $capacity, $id, $managerId)
    {
        $sql = "UPDATE $table SET station_name=?, station_address=?, block=?, area=?, capacity=?
                WHERE id=? AND manager_id=?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("ssssiii", $name, $address, $block, $area, $capacity, $id, $managerId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // 11. DELETE: station
    function deleteStationById($conn, $table, $id, $managerId)
    {
        $sql = "DELETE FROM $table WHERE id=? AND manager_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $managerId);
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }
}
?>
