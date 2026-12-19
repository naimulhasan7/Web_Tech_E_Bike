var stationForm = document.getElementById("stationForm");

function showError(errorId, message) {
    document.getElementById(errorId).innerHTML = message;
}

function clearError(errorId) {
    document.getElementById(errorId).innerHTML = "";
}

function validateStationName() {
    var name = document.getElementById("station_name").value.trim();

    if (name === "") {
        showError("stationNameError", "Station name cannot be empty.");
        return false;
    }
    clearError("stationNameError");
    return true;
}

function validateBlock() {
    var block = document.getElementById("block").value.trim();
    var blockPattern = /^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/;

    if (block === "") {
        showError("blockError", "Block cannot be empty.");
        return false;
    }
    if (!blockPattern.test(block)) {
        showError("blockError", "Block must be in alphanumeric format.");
        return false;
    }
    clearError("blockError");
    return true;
}

function validateArea() {
    var area = document.getElementById("area").value.trim();

    if (area === "") {
        showError("areaError", "Area cannot be empty.");
        return false;
    }
    if (area.length < 3) {
        showError("areaError", "Area name must be at least 3 characters.");
        return false;
    }
    clearError("areaError");
    return true;
}

function validateCapacity() {
    var capacity = document.getElementById("station_capacity").value.trim();
    var numberPattern = /^[0-9]+$/;

    if (capacity === "") {
        showError("capacityError", "Station capacity cannot be empty.");
        return false;
    }
    if (!numberPattern.test(capacity) || Number(capacity) < 1 || Number(capacity) > 100) {
        showError("capacityError", "Station capacity must be between 1 and 100.");
        return false;
    }
    clearError("capacityError");
    return true;
}

stationForm.addEventListener("submit", function (event) {
    var nameOk = validateStationName();
    var blockOk = validateBlock();
    var areaOk = validateArea();
    var capacityOk = validateCapacity();

    if (!(nameOk && blockOk && areaOk && capacityOk)) {
        event.preventDefault();
    }
});

document.getElementById("station_name").addEventListener("change", validateStationName);
document.getElementById("block").addEventListener("change", validateBlock);
document.getElementById("area").addEventListener("change", validateArea);
document.getElementById("station_capacity").addEventListener("change", validateCapacity);
