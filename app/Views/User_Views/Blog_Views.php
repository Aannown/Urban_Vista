 <div class="container" style="text-align: justify;">
    <div class="row g-4 align-items-start" >

      <!-- LEFT: Blog Posts (4 cards) -->
      <div class="col-12 col-lg-8">
        <h2 class="mb-4">Latest Blog Posts</h2>
        <div class="row row-cols-1 row-cols-md-2 g-4">
          <!-- Blog Card 1 -->
          <div class="col">
            <div class="card h-100 shadow-sm blog-card">
              <img src="<?=base_url('assets/images/blog/blog1.jpg')?>" class="card-img-top" alt="Blog Image 1">
              <div class="card-body">
                <h5 class="card-title">5 Tips for First-Time Home Buyers</h5>
                <p class="card-text">Buying your first home? Here are some essential tips to help you navigate the process with confidence.</p>
              </div>
            </div>
          </div>
          <!-- Blog Card 2 -->
          <div class="col">
  <div class="card h-100 shadow-sm blog-card">
    <img src="<?=base_url('assets/images/blog/blog2.jpg')?>" class="card-img-top" alt="Blog Image 2">
    <div class="card-body d-flex flex-column">
      <h5 class="card-title">How to Choose the Right Condo</h5>
      <p class="card-text flex-grow-1">
        Discover the top factors to consider when selecting a condo that suits your lifestyle and budget.
      </p>
      <div class="mt-auto">
        <p class="mb-2 text-primary fw-semibold">
          Ready to test your knowledge on condos?
        </p>
        <a href="<?= base_url('Triovista/index/quiz') ?>" class="btn btn-primary btn-sm fw-bold">
          Try the Quiz Now!
        </a>
      </div>
    </div>
  </div>
</div>
          <!-- Blog Card 3 -->
          <div class="col">
            <div class="card h-100 shadow-sm blog-card">
              <img src="<?=base_url('assets/images/blog/blog3.jpg')?>" class="card-img-top" alt="Blog Image 3">
              <div class="card-body">
                <h5 class="card-title">Top Real Estate Trends in 2025</h5>
                <p class="card-text">Get updated with the latest market trends and how they might impact your buying or selling decisions this year.</p>
              </div>
            </div>
          </div>
          <!-- Blog Card 4 -->
          <div class="col">
            <div class="card h-100 shadow-sm blog-card">
              <img src="<?=base_url('assets/images/blog/blog4.jpg')?>" class="card-img-top" alt="Blog Image 4">
              <div class="card-body">
                <h5 class="card-title">Understanding Mortgage Rates</h5>
                <p class="card-text">Learn how mortgage rates work and what you should know before locking in your home loan.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Reviews Carousel -->
      <div class="col-12 col-lg-4" style="text-align: justify;">
        <h3 class="mb-4 text-center">What Our Customers Say</h3>
       <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000" style="padding:0 40px; max-width: 320px; margin:auto;">
        <div class="carousel-inner position-relative" style="height: 320px; overflow: hidden;">
          <div class="carousel-item active">
            <div class="review-card">
              <strong>Luis, 33</strong> <span class="text-muted">- March 12, 2025</span>
              <p>"Helpful checklist. It really guided me step-by-step on what to prepare."</p>
              <small class="text-secondary">Location: Manila, Philippines</small>
              <div class="text-icon fs-4 mt-2">★★★★☆</div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="review-card">
              <strong>Jessa, 27</strong> <span class="text-muted">- April 4, 2025</span>
              <p>"Great for first timers. Made the process stress-free and clear."</p>
              <small class="text-secondary">Location: Cebu City, Philippines</small>
              <div class="text-icon fs-4 mt-2">★★★★★</div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="review-card">
              <strong>Marco, 25</strong> <span class="text-muted">- May 1, 2025</span>
              <p>"Smart space tips helped me maximize my small condo space efficiently."</p>
              <small class="text-secondary">Location: Davao City, Philippines</small>
              <div class="text-icon fs-4 mt-2">★★★★☆</div>
            </div>
          </div>
        </div>

         <div class="carousel-item">
            <div class="review-card">
              <strong>Marco, 25</strong> <span class="text-muted">- May 1, 2025</span>
              <p>"Smart space tips helped me maximize my small condo space efficiently."</p>
              <small class="text-secondary">Location: Davao City, Philippines</small>
              <div class="text-icon fs-4 mt-2">★★★★☆</div>
            </div>
          </div>
        </div>

        

        <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>

      </div>

    </div>
  </div>