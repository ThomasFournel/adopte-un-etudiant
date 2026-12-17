const connection_form = document.getElementById("connection");
const forgot_password_form = document.getElementById("forgot_password");
const creation_form = document.getElementById("creation");

let isRight = false;
const form_bar = document.getElementById("form__bar");
const form_container = document.getElementById("form__container");

/** @param {String} toRight @param {HTMLFormElement} form */
function move(toRight, form) {
    if (isRight == toRight) return;

    if (window.matchMedia("(min-width: 700px)").matches) {
        const decalage = form_bar.clientWidth - form_container.clientWidth;

        form_container.animate(
            [
                { transform: isRight ? `translateX(${decalage}px)` : "translateX(0px)" },
                { transform: isRight ? "translateX(0px)" : `translateX(${decalage}px)` },
            ],
            {
                duration: 700,
                fill: "forwards",
                iterations: 1,
            },
        );

        setTimeout(() => {
            connection_form.classList.add("hidden");
            forgot_password_form.classList.add("hidden");
            creation_form.classList.add("hidden");
            form.classList.remove("hidden");
        }, 350);
    } else {
        connection_form.classList.add("hidden");
        forgot_password_form.classList.add("hidden");
        creation_form.classList.add("hidden");
        form.classList.remove("hidden");
    }

    isRight = toRight;
}

document.querySelectorAll(".swap").forEach((elem) => {
    elem.onclick = () => {
        const direction = elem.dataset.to;
        move(direction !== "connection", document.getElementById(direction));
    };
});
