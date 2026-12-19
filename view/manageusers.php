<?php
include "../controller/manageusercontrol.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manage Customers</title>

    <link rel="stylesheet" href="../css/manageusers.css">
</head>

<body>

<header>
    <h1>E-Ride Services - Customer Database</h1>
</header>

<nav>
    <a href="home.php">Home</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="searchuser.php">Search</a>
    <a href="edituser.php">Edit Profile</a>
    <a href="../controller/logout.php">Logout</a>
</nav>

<main>

    <h2>Customer CRUD Management</h2>

    <p>Total Customers:
        <b><?php echo $total; ?></b>
    </p>

    <?php
    if ($notice != "") {
        echo '<p class="msg">' . htmlspecialchars($notice) . '</p>';
    }
    ?>

    <!-- Search Form -->

    <form method="get">

        <input type="text" name="name" placeholder="Search by name">

        <input type="text" name="email" placeholder="Search by email">

        <select name="vehicle">

            <option value="">All Vehicles</option>
            <option value="Bike">Bike</option>
            <option value="Scooter">Scooter</option>

        </select>

        <button type="submit">Search / Filter</button>

        <a class="btn" href="manageusers.php">Reset</a>

    </form>

    <!-- Customer Table -->

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Vehicle</th>
            <th>Pickup</th>
            <th>Purpose</th>
            <th>Emergency</th>
            <th>Action</th>
        </tr>

        <?php

        if ($result && $result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

        ?>

        <tr>

            <td><?php echo $row["id"]; ?></td>

            <td><?php echo htmlspecialchars($row["name"]); ?></td>

            <td><?php echo htmlspecialchars($row["email"]); ?></td>

            <td><?php echo htmlspecialchars($row["mobile"]); ?></td>

            <td><?php echo htmlspecialchars($row["vehicle"]); ?></td>

            <td><?php echo htmlspecialchars($row["pickup_area"]); ?></td>

            <td><?php echo htmlspecialchars($row["travel_purpose"]); ?></td>

            <td><?php echo htmlspecialchars($row["emergency"]); ?></td>

            <td>
            <?php if ((int)$row["id"] === $_SESSION["user_id"]) { ?>

                <a class="btn"
                   href="edituser.php">
                   Edit
                </a>

                <form method="post"
                      style="display:inline"
                      onsubmit="return confirm('Delete your account permanently?')">

                    <input type="hidden"
                           name="delete_id"
                           value="<?php echo $row['id']; ?>">

                    <button type="submit" class="del">
                        Delete
                    </button>

                </form>
            <?php } else { echo "-"; } ?>

            </td>

        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="9">No customer records found.</td>
        </tr>

        <?php
        }
        ?>

    </table>

</main>

</body>
</html>
