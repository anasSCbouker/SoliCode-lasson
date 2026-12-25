function countHolidays(holidays) {
    let count = holidays.length;
    return count;
}

function hasHolidays(count) {
    if (count > 0) {
        return true;
    }
    return false;
}

function getTitle(count) {
    let exists = hasHolidays(count);
    if (exists == true) {
        return "Holidays: " + count;
    }
    return "No holidays";
}

let holidays = document.querySelectorAll(".data-table tbody tr");
let count = countHolidays(holidays);
let title = getTitle(count);
let heading = document.querySelector(".page-header h1");

if (heading != null) {
    heading.textContent = title;
}