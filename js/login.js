var loginForm = document.getElementById("loginForm");

function showError(errorId, message) {
    document.getElementById(errorId).innerHTML = message;
}

function clearError(errorId) {
    document.getElementById(errorId).innerHTML = "";
}

function validateUsername() {
    var username = document.getElementById("username").value.trim();
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (username === "") {
        showError("usernameError", "Username or email cannot be empty.");
        return false;
    }
    if (username.indexOf("@") !== -1 && !emailPattern.test(username)) {
        showError("usernameError", "Enter a valid email address.");
        return false;
    }
    clearError("usernameError");
    return true;
}

function validatePassword() {
    var password = document.getElementById("password").value;

    if (password === "") {
        showError("passwordError", "Password cannot be empty.");
        return false;
    }
    if (password.length < 6) {
        showError("passwordError", "Password must contain at least 6 characters.");
        return false;
    }
    clearError("passwordError");
    return true;
}

function validateCategory() {
    var category = document.getElementById("category").value;

    if (category === "") {
        showError("categoryError", "Please select a user category.");
        return false;
    }
    clearError("categoryError");
    return true;
}

loginForm.addEventListener("submit", function (event) {
    var usernameOk = validateUsername();
    var passwordOk = validatePassword();
    var categoryOk = validateCategory();

    if (!(usernameOk && passwordOk && categoryOk)) {
        event.preventDefault();
    }
});

document.getElementById("username").addEventListener("change", validateUsername);
document.getElementById("password").addEventListener("change", validatePassword);
document.getElementById("category").addEventListener("change", validateCategory);