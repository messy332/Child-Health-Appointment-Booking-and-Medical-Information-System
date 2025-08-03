const body = document.querySelector("body"),
    sidenav = body.querySelector(".sidenav"),
    toogle = body.querySelector(".toogle");

toogle.addEventListener("click", () => {
    sidenav.classList.toggle("close"); 
});



