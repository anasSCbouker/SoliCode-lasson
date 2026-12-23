function countProjects(projects) {
    let count = projects.length;
    return count;
}

function hasProjects(count) {
    if (count > 0) {
        return true;
    }
    return false;
}

function getTitle(count) {
    let exists = hasProjects(count);

    if (exists == true) {
        return "Projects: " + count;
    }
    return "No Projects";
}

let projects = document.querySelectorAll(".cards article");
let count = countProjects(projects);
let title = getTitle(count);
let heading = document.querySelector("#projects h2");

heading.textContent = title;