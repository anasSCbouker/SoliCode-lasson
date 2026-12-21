function calculateAverage(notes) {
    let sum = 0;

    for (let i = 0; i < notes.length; i++) {
        sum += notes[i];
    }

    return sum / notes.length;
}

let groupA = [12, 14, 16];
let groupB = [10, 18, 11, 13];

console.log("Group A Average: " + calculateAverage(groupA));
console.log("Group B Average: " + calculateAverage(groupB));
