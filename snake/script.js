const stars = document.querySelectorAll(".star");
const ratingText = document.getElementById("rating-text");

let selectedRating = 0;

stars.forEach(star => {

    // Hover effect
    star.addEventListener("mouseover", function () {
        resetStars();
        highlightStars(this.dataset.value);
    });

    // Remove hover when mouse leaves
    star.addEventListener("mouseout", function () {
        resetStars();
        highlightStars(selectedRating);
    });

    // Click event
    star.addEventListener("click", function () {
        selectedRating = this.dataset.value;
        ratingText.innerText = `You rated ${selectedRating} star(s)!`;
    });
});

function highlightStars(rating) {
    stars.forEach(star => {
        if (star.dataset.value <= rating) {
            star.classList.add("hovered");
        }
    });
}

function resetStars() {
    stars.forEach(star => {
        star.classList.remove("hovered");
        star.classList.remove("selected");
    });
}