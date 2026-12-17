/** @type {HTMLInputElement} */
const image_input = document.getElementById("student__image__upload");
/** @type {HTMLFormElement} */
const image_from = document.getElementById("student__image__form");

image_input.addEventListener("change", () => {
    image_from.requestSubmit();
});
