const THROW_THRESHOLD = 80; // px — minimum drag to trigger a swipe
const MAX_ROTATION = 18; // degrees — cap on tilt
const VISIBLE_COUNT = 4; // how many stacked cards to render

const stack = document.getElementById("swipe__stack");
const doneEl = document.getElementById("swipe__end");
const nopeBtn = document.getElementById("swipe__pass");
const likeBtn = document.getElementById("swipe__like");
const restart = document.getElementById("swipe__restart");

/** @type {HTMLInputElement} */
const liked_accounts_input = document.getElementById("liked_accounts");

const cards = [...stack.querySelectorAll(".account__card")].toReversed();
let remaining_cards = [...cards]; // remaining cards (top of array = top of visual stack)
let topCard = null; // the DOM element currently being dragged
let isDragging = false;
let startX = 0,
    startY = 0,
    currentX = 0,
    currentY = 0;

/* ────────────────────────────────────────────
   Build / re-render the visible card stack
   ──────────────────────────────────────────── */
function renderStack() {
    topCard = null;

    if (remaining_cards.length === 0) {
        const count = liked_accounts_input.value.replaceAll(",", "").length;
        doneEl.querySelector(".swipe__end__text").innerText = `Vous êtes intéressé par ${count} étudiant${count > 1 ? "s" : ""} !`;
        doneEl.classList.remove("hidden");
        return;
    }

    doneEl.classList.add("hidden");

    // Render up to VISIBLE_COUNT cards, bottom-first so top card is last in DOM (highest z-index naturally)
    const visible = remaining_cards.slice(0, VISIBLE_COUNT);
    visible.reverse().forEach((card, revIdx) => {
        const idx = visible.length - 1 - revIdx; // 0 = top card
        if (idx === 0) topCard = card;
    });

    if (topCard) attachDragListeners(topCard);
}

/* ────────────────────────────────────────────
   Apply drag transform to the top card
   ──────────────────────────────────────────── */
function applyDragTransform(card, dx, dy) {
    const rotate = Math.min(Math.max(dx / 12, -MAX_ROTATION), MAX_ROTATION);
    card.style.transform = `translate(${dx}px, ${dy}px) rotate(${rotate}deg)`;
}

/* ────────────────────────────────────────────
   Fly card off-screen then remove from deck
   ──────────────────────────────────────────── */
function flyOut(card, direction) {
    const flyX = direction === "right" ? 600 : -600;
    card.classList.add("is-flying");
    card.style.transform = `translate(${flyX}px, ${currentY * 0.5}px) rotate(${direction === "right" ? MAX_ROTATION : -MAX_ROTATION}deg)`;
    card.style.opacity = "0";

    if (direction === "right") {
        liked_accounts_input.value += card.dataset.id + ",";
    }

    // Remove from deck and re-render after animation
    remaining_cards.shift();
    card.addEventListener(
        "transitionend",
        () => {
            renderStack();
        },
        { once: true },
    );
}

/* ────────────────────────────────────────────
   Snap card back to stack position
   ──────────────────────────────────────────── */
function snapBack(card) {
    card.classList.remove("is-dragging");
    card.style.transform = "translateY(0px) scale(1)";
}

/* ────────────────────────────────────────────
   Drag event handlers (mouse + touch)
   ──────────────────────────────────────────── */
function getEventCoords(e) {
    if (e.touches && e.touches.length) {
        return { x: e.touches[0].clientX, y: e.touches[0].clientY };
    }
    return { x: e.clientX, y: e.clientY };
}

function onPointerDown(e) {
    if (e.button !== undefined && e.button !== 0) return; // left-click only for mouse
    isDragging = true;
    const coords = getEventCoords(e);
    startX = coords.x;
    startY = coords.y;
    currentX = 0;
    currentY = 0;
    topCard.classList.add("is-dragging");
}

function onPointerMove(e) {
    if (!isDragging || !topCard) return;
    const coords = getEventCoords(e);
    currentX = coords.x - startX;
    currentY = coords.y - startY;
    applyDragTransform(topCard, currentX, currentY);
}

function onPointerUp() {
    if (!isDragging || !topCard) return;
    isDragging = false;
    topCard.classList.remove("is-dragging");

    if (Math.abs(currentX) >= THROW_THRESHOLD) {
        flyOut(topCard, currentX > 0 ? "right" : "left");
    } else {
        snapBack(topCard);
    }
}

function attachDragListeners(card) {
    // Mouse
    card.addEventListener("mousedown", onPointerDown);
    document.addEventListener("mousemove", onPointerMove);
    document.addEventListener("mouseup", onPointerUp);
    // Touch
    card.addEventListener("touchstart", onPointerDown, { passive: true });
    document.addEventListener("touchmove", onPointerMove, { passive: true });
    document.addEventListener("touchend", onPointerUp);
}

/* ────────────────────────────────────────────
   Programmatic swipe (buttons / keyboard)
   ──────────────────────────────────────────── */
function triggerSwipe(direction) {
    if (!topCard || remaining_cards.length === 0) return;

    // Brief pause so user sees the stamp, then fly out
    currentY = 0;
    setTimeout(() => flyOut(topCard, direction), 120);
}

/* ────────────────────────────────────────────
   Button listeners
   ──────────────────────────────────────────── */
nopeBtn.addEventListener("click", () => triggerSwipe("left"));
likeBtn.addEventListener("click", () => triggerSwipe("right"));

/* ────────────────────────────────────────────
   Keyboard listeners
   ──────────────────────────────────────────── */
document.addEventListener("keydown", (e) => {
    if (e.key === "ArrowLeft") triggerSwipe("left");
    if (e.key === "ArrowRight") triggerSwipe("right");
});

/* ────────────────────────────────────────────
   Restart
   ──────────────────────────────────────────── */
restart.addEventListener("click", () => {
    remaining_cards = [...cards];
    liked_accounts_input.value = "";
    remaining_cards.forEach((card) => {
        card.style.transform = "";
        card.style.opacity = 1;
    });
    renderStack();
});

/* ────────────────────────────────────────────
   Init
   ──────────────────────────────────────────── */
renderStack();
