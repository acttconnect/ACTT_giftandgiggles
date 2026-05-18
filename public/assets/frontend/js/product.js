

    let selectedRating = 0;

    // store all reviews
    let reviews = [];

// STAR RATING LOGIC
document.querySelectorAll(".star").forEach(star => {
        star.addEventListener("click", function () {
            selectedRating = Number(this.dataset.value);

            document.querySelectorAll(".star").forEach((s, index) => {
                if (index < selectedRating) {
                    s.classList.remove("fa-regular");
                    s.classList.add("fa-solid", "text-yellow-400");
                } else {
                    s.classList.add("fa-regular");
                    s.classList.remove("fa-solid", "text-yellow-400");
                }
            });
        });
});

    // SUBMIT REVIEW
    function submitReview() {
  const name = document.getElementById("reviewName").value.trim();
    const text = document.getElementById("reviewText").value.trim();

    if (!name || !text || selectedRating === 0) {
        alert("Please enter name, review and rating");
    return;
  }

    // add review at top
    reviews.unshift({
        name,
        text,
        rating: selectedRating
  });

    updateReviewsUI();

    // reset form
    document.getElementById("reviewName").value = "";
    document.getElementById("reviewText").value = "";
    selectedRating = 0;

  document.querySelectorAll(".star").forEach(star => {
        star.className = "fa-regular fa-star star text-xl cursor-pointer";
  });
}

    // UPDATE UI (TOP 5 + COUNT)
    function updateReviewsUI() {
  const container = document.getElementById("reviewsContainer");
    container.innerHTML = "";

    // total reviews count
    document.getElementById("totalReviews").innerText = reviews.length;

  // show only top 5 reviews
  reviews.slice(0, 5).forEach(review => {
    const stars =
    "★".repeat(review.rating) +
    "☆".repeat(5 - review.rating);

    container.innerHTML += `
    <div class="border-b pb-4 mb-4">
        <div class="flex justify-between mb-1">
            <span class="font-semibold">${review.name}</span>
            <span class="text-yellow-400">${stars}</span>
        </div>
        <p class="text-gray-600 text-sm">${review.text}</p>
    </div>
    `;
  });
}
