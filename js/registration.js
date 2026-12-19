

const form = document.getElementById("registrationForm");

const name = document.getElementById("name");
const email = document.getElementById("email");
const mobile = document.getElementById("mobile");

const pickup = document.getElementById("pickup");
const purpose = document.getElementById("purpose");

const emergency = document.getElementById("emergency");

const password = document.getElementById("password");
const confirm = document.getElementById("confirm");

const terms = document.getElementById("terms");

const message = document.getElementById("message");

const registerBtn = document.getElementById("registerBtn");
const clearBtn = document.getElementById("clearBtn");




form.addEventListener("submit", function(event) {

    let errors = [];

    

    let nameValue = name.value.trim();
    let emailValue = email.value.trim();
    let mobileValue = mobile.value.trim();

    let pickupValue = pickup.value.trim();
    let emergencyValue = emergency.value.trim();

    let passwordValue = password.value;
    let confirmValue = confirm.value;

    

    let vehicle = document.querySelector(
        'input[name="vehicle"]:checked'
    );

    if (
        nameValue === "" ||
        emailValue === "" ||
        mobileValue === "" ||
        vehicle === null ||
        pickupValue === "" ||
        purpose.value === "" ||
        emergencyValue === "" ||
        passwordValue === "" ||
        confirmValue === "" ||
        !terms.checked
    ) {

        event.preventDefault();
        message.innerHTML = "Please fill up all fields!";
        message.style.color = "red";

        return;
    }


    
if (isNaN(nameValue)) {
    // Name is valid
}
else {
    errors.push("Name should contain only letters.");
}




    if (!emailValue.includes("@") ||
        !emailValue.includes(".")) {

        errors.push("Enter a valid email address.");

    }


    

 if (mobileValue.length != 11 || mobileValue.substring(0, 2) != "01") {
    errors.push("Enter a valid 11 digit mobile number.");
}

    

    if (vehicle === null) {

        errors.push("Please select a vehicle.");

    }


    

    if (pickupValue === "") {

        errors.push("Please enter pickup area.");

    }


    

    if (purpose.value === "") {

        errors.push("Please select travel purpose.");

    }




    if (mobileValue.length != 11 || mobileValue.substring(0, 2) != "01") {
    errors.push("Enter a valid 11 digit mobile number.");
}


    
if (passwordValue.length < 6) {
    errors.push("Password must contain at least 6 characters.");
}

let hasNumber = false;

for (let i = 0; i < passwordValue.length; i++) {

    if (passwordValue[i] >= '0' && passwordValue[i] <= '9') {
        hasNumber = true;
    }

}

if (hasNumber == false) {
    errors.push("Password must contain at least one number.");
}


    

    if (passwordValue !== confirmValue) {

        errors.push("Passwords do not match.");

    }


    

    if (!terms.checked) {

        errors.push("Please agree to Terms & Conditions.");

    }


    

  if (errors.length > 0) {

    event.preventDefault();

    message.innerHTML = "Please Fix These Errors: " + errors.join(" ");

    message.style.color = "red";

}

});




registerBtn.addEventListener("mouseover", function() {

    registerBtn.style.backgroundColor = "green";

});

registerBtn.addEventListener("mouseout", function() {

    registerBtn.style.backgroundColor = "";

});

registerBtn.addEventListener("click", function() {

    console.log("Register Button Clicked");

});




form.addEventListener("keydown", function(event) {

    console.log("Key Pressed: " + event.key);

});

form.addEventListener("keyup", function(event) {

    console.log("Key Released: " + event.key);

});




clearBtn.addEventListener("click", function() {

    message.innerHTML = "";

});




form.addEventListener("change", function() {

    message.innerHTML = "";

});


// AJAX + JSON: check if the email is already registered
email.addEventListener("blur", function() {

    let value = email.value.trim();
    let status = document.getElementById("emailStatus");

    if (value === "") {
        status.innerHTML = "";
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "../controller/checkemailcontrol.php?email=" + encodeURIComponent(value), true);

    xhr.onload = function() {
        let res = JSON.parse(xhr.responseText);

        if (res.status === "success" && res.exists) {
            status.style.color = "red";
            status.innerHTML = "Email already registered";
        } else if (res.status === "success") {
            status.style.color = "green";
            status.innerHTML = "Email available";
        } else {
            status.style.color = "red";
            status.innerHTML = res.message;
        }
    };

    xhr.send();
});
