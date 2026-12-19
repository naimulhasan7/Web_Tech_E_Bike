const account = document.getElementById("account");
const info = document.getElementById("info");

const xhr = new XMLHttpRequest();
xhr.open("GET", "../controller/viewacountcontrol.php", true);

xhr.onload = function () {
    let res;
    try { res = JSON.parse(xhr.responseText); }
    catch (e) { info.textContent = "Server error"; return; }

    if (res.status !== "success") {
        info.textContent = res.message;
        return;
    }

    const labels = {
        id: "ID", name: "Name", email: "Email", mobile: "Mobile", vehicle: "Vehicle",
        pickup_area: "Pickup Area", travel_purpose: "Travel Purpose",
        emergency: "Emergency Contact", category: "Category", created_at: "Member Since"
    };

    Object.keys(labels).forEach(function (key) {
        const tr = document.createElement("tr");
        const th = document.createElement("th");
        const td = document.createElement("td");
        th.textContent = labels[key];
        td.textContent = res.data[key];
        tr.appendChild(th);
        tr.appendChild(td);
        account.appendChild(tr);
    });
};

xhr.send();
