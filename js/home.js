


const year = document.getElementById("year");

const message = document.getElementById("message");




let currentYear = new Date().getFullYear();

year.innerHTML = currentYear;




function showWelcome() {

    message.innerHTML =
        "<h3>Welcome to E-Ride Services!</h3>" +
        "<p>Enjoy your safe and comfortable ride.</p>";

}




window.addEventListener("load", function() {

    showWelcome();

});
