function toggleSchedule() {
    const overlay = document.getElementById("overlay");
    const scheduleDiv = document.getElementById("scheduleTable");
    
    overlay.style.display = (overlay.style.display === "block") ? "none" : "block";
    scheduleDiv.style.display = (scheduleDiv.style.display === "block") ? "none" : "block";
}

function closeSchedule() {
    document.getElementById("overlay").style.display = "none";
    document.getElementById("scheduleTable").style.display = "none";
}
