const searchkey = document.getElementById("searchkey");
const by = document.getElementById("by");
const vehicleSel = document.getElementById("vehicle");
const info = document.getElementById("info");
const tbody = document.querySelector("#resultTable tbody");

function esc(text) {
    const d = document.createElement("div");
    d.textContent = text;
    return d.innerHTML;
}

function loadUsers() {
    const url = "../controller/searchusercontrol.php?searchkey=" + encodeURIComponent(searchkey.value.trim()) +
        "&by=" + by.value + "&vehicle=" + vehicleSel.value;

    const xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);

    xhr.onload = function () {
        let res;
        try { res = JSON.parse(xhr.responseText); }
        catch (e) { info.textContent = "Server error"; return; }

        if (res.status !== "success") {
            info.textContent = res.message;
            tbody.innerHTML = "";
            return;
        }

        info.textContent = res.count + " customer(s) found";
        tbody.innerHTML = "";

        res.data.forEach(function (u) {
            tbody.innerHTML += "<tr><td>" + u.id + "</td><td>" + esc(u.name) + "</td><td>" + esc(u.email) +
                "</td><td>" + esc(u.mobile) + "</td><td>" + esc(u.vehicle) + "</td><td>" + esc(u.pickup_area) +
                "</td><td>" + esc(u.travel_purpose) + "</td></tr>";
        });
    };

    xhr.send();
}

searchkey.addEventListener("keyup", loadUsers);
by.addEventListener("change", loadUsers);
vehicleSel.addEventListener("change", loadUsers);
loadUsers();
