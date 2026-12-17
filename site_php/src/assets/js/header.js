const header = document.getElementById("header");
const navBurger = header.querySelector("#navBurger");
const nav = header.querySelector("#header__nav");

navBurger.addEventListener("click", function () {
    if (navBurger.name == "menu-outline") {
        navBurger.name = "close-outline";
        nav.classList.remove("hidden");
    } else {
        navBurger.name = "menu-outline";
        nav.classList.add("hidden");
    }
});
