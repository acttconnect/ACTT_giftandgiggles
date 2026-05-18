<form action="{{ route('product.review.store', $product->id) }}" method="POST" enctype="multipart/form-data" class="review-form">
    @csrf

    <h2>⭐ Submit Your Review</h2>
    
    <input type="hidden" name="order_id" value="{{ $order->id }}">
    <!-- Name -->
    <div class="form-group">
        <label>Your Name</label>
        <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" placeholder="Your Name" required>
    </div>

    <!-- Star Rating -->
        <div class="form-group">
            <label>Rating</label>
            <div class="star-rating">
                <input type="radio" name="rating" id="star5" value="5"><label for="star5" title="5 star">★</label>
                <input type="radio" name="rating" id="star4" value="4"><label for="star4" title="4 stars">★</label>
                <input type="radio" name="rating" id="star3" value="3"><label for="star3" title="3 stars">★</label>
                <input type="radio" name="rating" id="star2" value="2"><label for="star2" title="2 stars">★</label>
                <input type="radio" name="rating" id="star1" value="1"><label for="star1" title="1 stars">★</label>
            </div>
        </div>

    <!-- Review -->
    <div class="form-group">
        <label>Your Review</label>
        <textarea name="review" placeholder="Write your review" required></textarea>
    </div>

    <!-- Images -->
    <div class="form-group">
        <label>Upload Images <span>(optional)</span></label>
        <input type="file" name="images[]" multiple accept="image/*">
    </div>

    <!-- Video -->
    <div class="form-group">
        <label>Upload Video <span>(optional)</span></label>
        <input type="file" name="video" accept="video/*">
    </div>

    <!-- Submit -->
    <div class="form-group">
        <button type="submit">Submit Review</button>
    </div>
</form>

<style>
/* ===== FORM CONTAINER ===== */
.review-form {
    max-width: 600px;
    margin: 40px auto;
    padding: 30px 25px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', sans-serif;
}

/* ===== FORM TITLE ===== */
.review-form h2 {
    text-align: center;
    font-size: 24px;
    color: #333;
    margin-bottom: 25px;
    font-weight: 700;
}

/* ===== FORM GROUP ===== */
.review-form .form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 18px;
}

.review-form label {
    font-weight: 600;
    color: #555;
    margin-bottom: 6px;
    font-size: 14px;
}

.review-form label span {
    font-weight: 400;
    color: #aaa;
    font-size: 12px;
}

/* ===== INPUT, TEXTAREA ===== */
.review-form input[type="text"],
.review-form input[type="file"],
.review-form textarea {
    padding: 12px 15px;
    border-radius: 12px;
    border: 1px solid #ddd;
    font-size: 14px;
    transition: all 0.3s ease;
    outline: none;
}

.review-form input[type="text"]:focus,
.review-form textarea:focus,
.review-form input[type="file"]:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
}

.review-form textarea {
    resize: none;
    min-height: 100px;
}

/* ===== STAR RATING ===== */
.star-rating {
    display: flex;
    flex-direction: row; /* Stars from left to right */
    font-size: 35px; /* Bigger stars */
    justify-content: flex-start;
    gap: 5px;
}

.star-rating input {
    display: none; /* Hide radio buttons */
}

.star-rating label {
    color: #ddd; /* Default gray stars */
    cursor: pointer;
    transition: color 0.2s, transform 0.2s;
}

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input:checked ~ label {
    color: #fbbf24; /* Yellow stars */
}

.star-rating label:hover {
    transform: scale(1.2); /* Slight enlarge on hover */
}

/* ===== BUTTON ===== */
.review-form button {
    background: linear-gradient(90deg, #6366f1, #8b5cf6);
    color: #fff;
    padding: 12px 25px;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.review-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(99,102,241,0.3);
}

/* ===== RESPONSIVE ===== */
@media(max-width: 640px) {
    .review-form {
        padding: 25px 15px;
    }
}
</style>