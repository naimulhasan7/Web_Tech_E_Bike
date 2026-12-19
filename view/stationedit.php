<?php include "../controller/stationedit_control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Station - E-Ride Services</title>
    <link rel="stylesheet" href="../css/manager.css">
</head>
<body>

    <?php $activePage = "stations"; include "managernav.php"; ?>

    <main class="page-wrapper">
        <div class="form-container" id="manager-form">
            <span class="role-badge">Station Manager</span>

            <h2>Edit Station</h2>
            <p class="subtitle">Update station information.</p>

            <form id="stationForm" action="" method="post" novalidate>
                <table class="form-table" cellpadding="5">

                    <tr>
                        <td class="label-col"><label for="station_name">Station Name</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="text" id="station_name" name="station_name" value="<?php echo htmlspecialchars($stationName); ?>">
                            <span class="error" id="stationNameError"><?php echo $stationNameError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="station_address">Station Address</label></td>
                        <td class="colon">:</td>
                        <td><textarea id="station_address" name="station_address" rows="2"><?php echo htmlspecialchars($stationAddress ?? ""); ?></textarea></td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="block">Block</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="text" id="block" name="block" placeholder="e.g., 4B" value="<?php echo htmlspecialchars($block); ?>">
                            <span class="error" id="blockError"><?php echo $blockError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="area">Area</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="text" id="area" name="area" value="<?php echo htmlspecialchars($area); ?>">
                            <span class="error" id="areaError"><?php echo $areaError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="station_capacity">Station Capacity (vehicles)</label></td>
                        <td class="colon">:</td>
                        <td>
                            <input type="number" id="station_capacity" name="station_capacity" value="<?php echo htmlspecialchars($capacity); ?>">
                            <span class="error" id="capacityError"><?php echo $capacityError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td></td>
                        <td>
                            <div class="button-row">
                                <button type="submit" name="update" class="btn btn-primary">Update</button>
                                <a href="stationlist.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </main>

    <script src="../js/station.js"></script>
</body>
</html>
