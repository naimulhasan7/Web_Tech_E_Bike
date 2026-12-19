var availabilityTimer = null;

// AJAX: username / email age thekei ache kina JSON e jene nei
function checkAvailability(field, inputId, errorId) {
    var input = document.getElementById(inputId);
    var errorBox = document.getElementById(errorId);
    var value = input.value.trim();

    if (value === "") {
        errorBox.innerHTML = "";
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../controller/checkavailability_control.php?field=" + field + "&value=" + encodeURIComponent(value), true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4 || xhr.status !== 200) {
            return;
        }

        // user ar kichu lekhe thakle purono uttor dekhabo na
        if (input.value.trim() !== value) {
            return;
        }

        try {
            var data = JSON.parse(xhr.responseText);
            if (data.success) {
                errorBox.textContent = data.message;
                errorBox.style.color = data.available ? "green" : "red";
            }
        } catch (e) {
            errorBox.innerHTML = "";
        }
    };

    xhr.send();
}

document.getElementById("username").addEventListener("keyup", function () {
    clearTimeout(availabilityTimer);
    availabilityTimer = setTimeout(function () {
        checkAvailability("username", "username", "usernameError");
    }, 400);
});

document.getElementById("email").addEventListener("change", function () {
    var email = document.getElementById("email").value.trim();
    if (email.indexOf("@") > 0 && email.indexOf(".") > 0) {
        checkAvailability("email", "email", "emailError");
    }
});
