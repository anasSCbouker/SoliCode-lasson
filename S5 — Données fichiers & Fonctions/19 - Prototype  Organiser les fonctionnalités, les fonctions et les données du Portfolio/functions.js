function countProjects(projects) {
    return projects.length;
}

function hasProjects(count) {
    return count > 0;
}

function getTitle(count) {
    if (hasProjects(count)) {
        return "My Projects (" + count + ")";
    }
    return "No projects";
}

let projects = document.querySelectorAll(".cards article");
let count = countProjects(projects);

document.querySelector("#projects h2").textContent = getTitle(count);
