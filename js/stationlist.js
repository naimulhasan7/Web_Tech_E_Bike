var searchForm = document.getElementById("searchForm");
var keywordInput = document.getElementById("keyword");
var stationBody = document.getElementById("stationBody");
var searchStatus = document.getElementById("searchStatus");
var searchTimer = null;

// AJAX: server theke JSON niye page reload chhara table update kore
function searchStations() {
    var keyword = keywordInput.value.trim();
    var xhr = new XMLHttpRequest();

    xhr.open("GET", "../controller/stationsearch_control.php?keyword=" + encodeURIComponent(keyword), true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4) {
            return;
        }

        if (xhr.status === 401) {
            window.location.href = "login.php";
            return;
        }

        if (xhr.status === 200) {
            try {
                var data = JSON.parse(xhr.responseText);
                showStations(data.stations);
                searchStatus.textContent = data.count + " station(s) found";
            } catch (e) {
                searchStatus.textContent = "Invalid response from server.";
            }
        } else {
            searchStatus.textContent = "Search failed. Please try again.";
        }
    };

    searchStatus.textContent = "Searching...";
    xhr.send();
}

function addCell(row, text) {
    var td = document.createElement("td");
    td.textContent = text;   // textContent: script thakleo run hobe na
    row.appendChild(td);
}

function showStations(stations) {
    while (stationBody.firstChild) {
        stationBody.removeChild(stationBody.firstChild);
    }

    if (stations.length === 0) {
        var emptyRow = document.createElement("tr");
        var emptyCell = document.createElement("td");
        emptyCell.colSpan = 7;
        emptyCell.textContent = "No stations found.";
        emptyRow.appendChild(emptyCell);
        stationBody.appendChild(emptyRow);
        return;
    }

    for (var i = 0; i < stations.length; i++) {
        var s = stations[i];
        var row = document.createElement("tr");

        addCell(row, i + 1);
        addCell(row, s.station_name);
        addCell(row, s.station_address === null ? "" : s.station_address);
        addCell(row, s.block);
        addCell(row, s.area);
        addCell(row, s.capacity);

        var actionTd = document.createElement("td");
        var actionDiv = document.createElement("div");
        actionDiv.className = "action-cell";

        var editLink = document.createElement("a");
        editLink.href = "stationedit.php?id=" + s.id;
        editLink.className = "btn btn-primary btn-small";
        editLink.textContent = "Edit";

        var deleteForm = document.createElement("form");
        deleteForm.action = "../controller/stationdelete_control.php";
        deleteForm.method = "post";
        deleteForm.addEventListener("submit", function (event) {
            if (!confirm("Delete this station?")) {
                event.preventDefault();
            }
        });

        var idInput = document.createElement("input");
        idInput.type = "hidden";
        idInput.name = "id";
        idInput.value = s.id;

        var deleteBtn = document.createElement("button");
        deleteBtn.type = "submit";
        deleteBtn.name = "delete";
        deleteBtn.className = "btn btn-danger btn-small";
        deleteBtn.textContent = "Delete";

        deleteForm.appendChild(idInput);
        deleteForm.appendChild(deleteBtn);
        actionDiv.appendChild(editLink);
        actionDiv.appendChild(deleteForm);
        actionTd.appendChild(actionDiv);
        row.appendChild(actionTd);

        stationBody.appendChild(row);
    }
}

// lekhar sathe sathe search (300ms thama porjonto opekkha kore)
keywordInput.addEventListener("keyup", function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(searchStations, 300);
});

// Search button chaple o reload hobe na
searchForm.addEventListener("submit", function (event) {
    event.preventDefault();
    searchStations();
});
