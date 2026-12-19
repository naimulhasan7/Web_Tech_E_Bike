<?php include "../controller/stationlist_control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Stations - E-Ride Services</title>
    <link rel="stylesheet" href="../css/manager.css">
</head>
<body>

    <?php $activePage = "stations"; include "managernav.php"; ?>

    <main class="page-wrapper">
        <div class="form-container wide" id="manager-form">
            <span class="role-badge">Station Manager</span>

            <h2>My Stations</h2>
            <p class="subtitle">Search, edit or delete your stations.</p>

            <?php if ($flash !== "") { ?>
                <div class="flash"><?php echo htmlspecialchars($flash); ?></div>
            <?php } ?>

            <form id="searchForm" action="" method="get" class="search-form">
                <input type="text" id="keyword" name="keyword" placeholder="Search by station name, block or area"
                       value="<?php echo htmlspecialchars($keyword); ?>">
                <button type="submit" class="btn btn-primary btn-small">Search</button>
                <a href="stationlist.php" class="btn btn-secondary btn-small">Clear</a>
                <a href="stationadd.php" class="btn btn-primary btn-small">Add Station</a>
            </form>

            <p id="searchStatus" class="subtitle"></p>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Station Name</th>
                            <th>Address</th>
                            <th>Block</th>
                            <th>Area</th>
                            <th>Capacity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="stationBody">

                    <?php if (count($stations) == 0) { ?>
                        <tr>
                            <td colspan="7">No stations found.</td>
                        </tr>
                    <?php } ?>

                    <?php $no = 1; foreach ($stations as $row) { ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row["station_name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["station_address"] ?? ""); ?></td>
                            <td><?php echo htmlspecialchars($row["block"]); ?></td>
                            <td><?php echo htmlspecialchars($row["area"]); ?></td>
                            <td><?php echo (int)$row["capacity"]; ?></td>
                            <td>
                                <div class="action-cell">
                                    <a href="stationedit.php?id=<?php echo (int)$row["id"]; ?>" class="btn btn-primary btn-small">Edit</a>
                                    <form action="../controller/stationdelete_control.php" method="post"
                                          onsubmit="return confirm('Delete this station?');">
                                        <input type="hidden" name="id" value="<?php echo (int)$row["id"]; ?>">
                                        <button type="submit" name="delete" class="btn btn-danger btn-small">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="../js/stationlist.js"></script>
</body>
</html>
