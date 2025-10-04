<style>
    /* Review Form Styling (same as booking form) */
    .review-form {
        background: rgba(5, 197, 250, 0.12);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.35);
        color: #100000ff;
        width: 100%;
        max-width: 700px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: fadeIn 0.8s ease;
        align:center;
    }
    .review-form:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 35px rgba(245, 62, 62, 0.45);
    }

    .review-form h5 {
        font-weight: 600;
        color: #f00808ff;
        letter-spacing: 1px;
        text-shadow: 0 0 8px rgba(0,0,0,0.5);
    }
    .review-form h5:hover {
        color: #000000ff;
        text-shadow: 0 0 12px rgba(205, 21, 122, 0.8);
    }

    /* Floating Labels */
    .form-floating-group {
        position: relative;
        margin-bottom: 1.5rem;
    }
    .form-floating-group input,
    .form-floating-group textarea {
        border-radius: 10px;
        height: 45px;
        font-size: 14px;
        background: rgba(231, 238, 17, 0.15);
        color: #d9c917ff;
        border: 1px solid rgba(255,255,255,0.3);
        padding: 15px 12px 5px 12px;
        width: 100%;
        transition: all 0.3s ease;
    }
    .form-floating-group textarea {
        min-height: 100px;
        resize: none;
        padding-top: 15px;
    }
    .form-floating-group label {
        position: absolute;
        left: 12px;
        top: 15px;
        color: rgba(239, 14, 14, 0.6);
        font-size: 14px;
        pointer-events: none;
        transition: all 0.3s ease;
    }
    .form-floating-group input:focus + label,
    .form-floating-group textarea:focus + label,
    .form-floating-group input:not(:placeholder-shown) + label,
    .form-floating-group textarea:not(:placeholder-shown) + label {
        top: -8px;
        left: 10px;
        font-size: 12px;
        color: #ffd700;
        background: rgba(255,255,255,0.1);
        padding: 0 5px;
        border-radius: 3px;
    }
    .form-floating-group input:focus,
    .form-floating-group textarea:focus {
        background: rgba(229, 148, 19, 0.25);
        box-shadow: 0 0 10px rgba(0,123,255,0.6);
        transform: scale(1.03);
    }

    /* Star Rating */
    .rating-stars {
        display: flex;
        justify-content: center;
        gap: 8px;
        font-size: 24px;
        cursor: pointer;
    }
    .rating-stars i {
        transition: transform 0.3s ease, color 0.3s ease;
        color: rgba(255,255,255,0.6);
    }
    .rating-stars i:hover {
        transform: scale(1.2);
        color: #ffd700;
        text-shadow: 0 0 10px #ffd700;
    }
    .rating-stars i.active {
        color: #ffd700;
        text-shadow: 0 0 10px #ffd700;
    }

    /* Gradient Button */
    .btn-gradient {
        height: 45px;
        font-size: 15px;
        border-radius: 12px;
        background: linear-gradient(45deg, #007bff, #00c6ff);
        border: none;
        font-weight: 600;
        color: #0ae2c9ff;
        padding: 10px 20px;
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        background: linear-gradient(45deg, #0056b3, #008cff);
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(-20px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>

<!-- REVIEW FORM -->
<div class="review-form mx-auto">
    <h5 class="mb-4 text-center">💬 Leave a Review</h5>
    <form method="POST">
        <div class="form-floating-group">
            <input type="text" name="name" placeholder="Your Name" required>
            <label>Your Name</label>
        </div>

        <div class="form-floating-group">
            <input type="email" name="email" placeholder="Your Email" required>
            <label>Your Email</label>
        </div>

        <div class="mb-3">
            <label class="form-label text-white">Rating</label>
            <div class="rating-stars text-center">
                <?php for($i=1;$i<=5;$i++): ?>
                    <i class="far fa-star" data-value="<?= $i ?>"></i>
                <?php endfor; ?>
            </div>
            <input type="hidden" name="rating" id="rating" required>
        </div>

        <div class="form-floating-group">
            <textarea name="comment" placeholder="Write your review..." required></textarea>
            <label>Comment</label>
        </div>

        <div class="text-center">
            <button type="submit" name="submit_review" class="btn-gradient w-100">Submit Review</button>
        </div>
    </form>
</div>

<script>
    // Star Rating JS
    const stars = document.querySelectorAll('.rating-stars i');
    const ratingInput = document.getElementById('rating');
    stars.forEach(star => {
        star.addEventListener('click', () => {
            const value = star.getAttribute('data-value');
            ratingInput.value = value;
            stars.forEach(s => s.classList.remove('active'));
            for (let i = 0; i < value; i++) {
                stars[i].classList.add('active');
            }
        });
    });
</script>
