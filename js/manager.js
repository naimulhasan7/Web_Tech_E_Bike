var form = document.getElementById("registerForm");
var resetBtn = document.getElementById("resetBtn");
var successBox = document.getElementById("successMessage");

function showError(errorId, message) {
    document.getElementById(errorId).innerHTML = message;
}

function clearError(errorId) {
    document.getElementById(errorId).innerHTML = "";
}

function validateName() {
    var name = document.getElementById("fullname").value.trim();

    if (name === "") {
        showError("nameError", "Name cannot be empty.");
        return false;
    }
    if (name.length < 4) {
        showError("nameError", "Name must be at least 4 characters long.");
        return false;
    }
    clearError("nameError");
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

function validateConfirmPassword() {
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirm_password").value;

    if (confirm === "") {
        showError("confirmError", "Confirm password cannot be empty.");
        return false;
    }
    if (confirm !== password) {
        showError("confirmError", "Passwords do not match.");
        return false;
    }
    clearError("confirmError");
    return true;
}

form.addEventListener("submit", function (event) {
    event.preventDefault();

    var nameOk = validateName();
    var blockOk = validateBlock();
    var areaOk = validateArea();
    var capacityOk = validateCapacity();
    var confirmOk = validateConfirmPassword();

    if (nameOk && blockOk && areaOk && capacityOk && confirmOk) {
        successBox.innerHTML = "Registration Successful!";
    } else {
        successBox.innerHTML = "";
    }
});

document.getElementById("fullname").addEventListener("change", validateName);
document.getElementById("block").addEventListener("change", validateBlock);
document.getElementById("area").addEventListener("change", validateArea);
document.getElementById("station_capacity").addEventListener("change", validateCapacity);
document.getElementById("confirm_password").addEventListener("change", validateConfirmPassword);

resetBtn.addEventListener("click", function () {
    clearError("nameError");
    clearError("blockError");
    clearError("areaError");
    clearError("capacityError");
    clearError("confirmError");
    successBox.innerHTML = "";
});