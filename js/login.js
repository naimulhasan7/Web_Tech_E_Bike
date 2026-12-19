

const form = document.getElementById("loginForm");

const username = document.getElementById("username");

const password = document.getElementById("password");

const category = document.getElementById("category");

const message = document.getElementById("message");




function validateLogin() {

    

    let usernameValue = username.value.trim();

    let passwordValue = password.value;

    let categoryValue = category.value;


    

    let errors = [];


    

    if (usernameValue === "") {

        errors.push("Username / Email cannot be empty.");

    }

    
else {

    if (category.value !== "Manager" && (!usernameValue.includes("@") || !usernameValue.includes("."))) {

        errors.push("Enter a valid email address.");

    }

}

    

    if (passwordValue === "") {

        errors.push("Password cannot be empty.");

    }

    

    else if (passwordValue.length < 6) {

        errors.push("Password must contain at least 6 characters.");

    }


    

    if (categoryValue === "") {

        errors.push("Please select your category.");

    }


    
    if (errors.length > 0) {

    message.innerHTML = "Login Failed! Please check your information.";
    message.style.color = "red";

    return false;

}
else {

    message.innerHTML = "Login Successful! All information is valid.";
    message.style.color = "green";

    return true;

}


    }






form.addEventListener("submit", function(event) {

    

    if (!validateLogin()) {
        event.preventDefault();
    }

});


// 11. Change Event

form.addEventListener("change", function() {

    message.innerHTML = "";

});
