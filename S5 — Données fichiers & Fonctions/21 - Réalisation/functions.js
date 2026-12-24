function countRecords(records) {
    let count = records.length;
    return count;
}

function hasRecords(count) {
    if (count > 0) {
        return true;
    }
    return false;
}

function getTitle(count, title) {
    let exists = hasRecords(count);

    if (exists == true) {
        return title + ": " + count;
    }

    return title + ": No records";
}

let records = document.querySelectorAll(".data-table tbody tr");
let count = countRecords(records);
let heading = document.querySelector(".legal-card h1");
let title = getTitle(count, heading.textContent);

heading.textContent = title;