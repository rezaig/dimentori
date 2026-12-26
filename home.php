<?php include "partials/header.php" ?>

<?php include "partials/nav.php" ?>

<?php $banner = require __DIR__ . '/data/home_banners.php'; ?>

<section class="container-fluid home-promotion" aria-labelledby="home-promotion-heading">
  <div class="container-inner">
    <div class="home-promotion-layout">
      <a class="home-banner" href="<?= htmlspecialchars($banner['href'], ENT_QUOTES, 'UTF-8') ?>">
        <img src="<?= htmlspecialchars($banner['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($banner['alt'], ENT_QUOTES, 'UTF-8') ?>">
      </a>
      <div class="home-promotion-copy">
        <h1 id="home-promotion-heading" class="h2 mb-2">Build in-demand skills</h1>
        <p class="mb-0">Get access to 26,000 courses from real-world experts with one subscription.</p>
      </div>
    </div>
  </div>
</section>

<nav class="container-fluid home-section home-categories" aria-label="Course categories">
  <div class="container-inner">
    <div class="row row-cols-1 row-cols-sm-3 g-3">
      <?php
      $categories = [
        'courses-heading' => ['Programming', 'fa-code'],
        'ai-agent-courses-heading' => ['AI Agent', 'fa-robot'],
        'google-ads-courses-heading' => ['Google Ads', 'fa-bullhorn'],
      ];
      foreach ($categories as $headingId => [$category, $icon]): ?>
        <div class="col">
          <a class="btn btn-outline-brown home-category-card w-100 h-100 p-3 d-flex align-items-center justify-content-between gap-2 fw-semibold" href="#<?= $headingId ?>">
            <span class="d-inline-flex align-items-center gap-2 fs-4 text-yellow">
              <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i>
              <?= $category ?>
            </span>
            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</nav>

<section class="container-fluid home-section home-courses" aria-labelledby="courses-heading">
  <div class="container-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 courses-heading-row">
      <h2 id="courses-heading" class="display-5 mb-0">Programming courses</h2>
      <a class="d-inline-flex align-items-center gap-2 fs-5 text-yellow text-decoration-none text-nowrap" href="courses.php">
        <span class="text-decoration-underline">Explore courses</span>
        <i class="fa-solid fa-caret-right" aria-hidden="true"></i>
      </a>
    </div>
    <?php $courseStripHeadingId = 'courses-heading'; include "partials/course_cards.php"; ?>
  </div>
</section>

<section class="container-fluid home-section home-courses" aria-labelledby="ai-agent-courses-heading">
  <div class="container-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 courses-heading-row">
      <h2 id="ai-agent-courses-heading" class="display-5 mb-0">AI Agent courses</h2>
      <a class="d-inline-flex align-items-center gap-2 fs-5 text-yellow text-decoration-none text-nowrap" href="courses.php">
        <span class="text-decoration-underline">Explore courses</span>
        <i class="fa-solid fa-caret-right" aria-hidden="true"></i>
      </a>
    </div>
    <?php $courseStripHeadingId = 'ai-agent-courses-heading'; include "partials/course_cards.php"; ?>
  </div>
</section>

<section class="container-fluid home-section home-courses" aria-labelledby="google-ads-courses-heading">
  <div class="container-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 courses-heading-row">
      <h2 id="google-ads-courses-heading" class="display-5 mb-0">Google Ads courses</h2>
      <a class="d-inline-flex align-items-center gap-2 fs-5 text-yellow text-decoration-none text-nowrap" href="courses.php">
        <span class="text-decoration-underline">Explore courses</span>
        <i class="fa-solid fa-caret-right" aria-hidden="true"></i>
      </a>
    </div>
    <?php $courseStripHeadingId = 'google-ads-courses-heading'; include "partials/course_cards.php"; ?>
  </div>
</section>

<section class="container-fluid home-section" aria-labelledby="reason-heading">
  <div class="container-inner">
    <header class="reason-learn-header">
      <h2 id="reason-heading" class="display-5 mb-0">Why learn with us?</h2>
    </header>

    <ul class="reason-learn-grid list-unstyled mb-0">
      <li class="reason-learn-feature">
        <span class="reason-learn-icon text-yellow" aria-hidden="true"><i class="fa-solid fa-clock"></i></span>
        <h3>Learn at your own pace</h3>
        <p>Open lessons in your browser and revisit examples whenever you need a refresher.</p>
      </li>
      <li class="reason-learn-feature">
        <span class="reason-learn-icon text-yellow" aria-hidden="true"><i class="fa-solid fa-list-check"></i></span>
        <h3>Follow a clear curriculum</h3>
        <p>Work through topics in order, from variables and data types to branching logic.</p>
      </li>
      <li class="reason-learn-feature">
        <span class="reason-learn-icon text-yellow" aria-hidden="true"><i class="fa-solid fa-laptop-code"></i></span>
        <h3>Practice by writing code</h3>
        <p>Run short exercises, change the inputs, and compare the output with what you expected.</p>
      </li>
      <li class="reason-learn-feature">
        <span class="reason-learn-icon text-yellow" aria-hidden="true"><i class="fa-solid fa-circle-play"></i></span>
        <h3>Watch focused video lessons</h3>
        <p>See each concept explained with a code example you can pause and try yourself.</p>
      </li>
      <li class="reason-learn-feature">
        <span class="reason-learn-icon text-yellow" aria-hidden="true"><i class="fa-solid fa-circle-question"></i></span>
        <h3>Check your understanding</h3>
        <p>Answer quick quizzes and get feedback before moving on to the next topic.</p>
      </li>
      <li class="reason-learn-feature">
        <span class="reason-learn-icon text-yellow" aria-hidden="true"><i class="fa-solid fa-certificate"></i></span>
        <h3>Certificate of completion</h3>
        <p>Coming soon.</p>
      </li>
    </ul>
  </div>
</section>

<section class="container-fluid home-section" aria-labelledby="testimonials-heading">
  <div class="container-inner testimonials">
    <h2 id="testimonials-heading" class="display-5 text-center home-section-title">What our subscribers are saying?</h2>
    <div class="row row-cols-1 row-cols-lg-3 g-3">
      <div class="col d-flex flex-column gap-3">
        <div class="card">
          <div class="card-body">
            <p class="testimonial mb-2">"Lorem ipsum dolor sit amet consectetur, adipisicing elit. Accusantium amet, harum dicta impedit in exercitationem, animi tenetur ad modi inventore, architecto vitae voluptas similique voluptate deleniti. Repellendus laborum quidem tenetur."</p>
            <p class="mb-4">
              <span class="course-stars" aria-hidden="true">★★★★★</span>
              <span class="visually-hidden">5 out of 5 stars</span>
            </p>
            <div class="d-flex justify-content-start align-items-center">
              <img src="./assets/img/user.jpg" class="testi-user-photo rounded-circle" alt="">
              <div>
                <h5 class="mb-0 testi-user-name">Javier Kelley</h5>
                <span>Voluptate deleniti</span>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <p class="testimonial mb-2">"Amet consectetur adipisicing elit. Eligendi, ipsum quod nulla ex explicabo eveniet in! Ipsum voluptatum earum distinctio dolorem delectus suscipit, nemo quis, nobis molestiae iste maiores repellat"</p>
            <p class="mb-4">
              <span class="course-stars" aria-hidden="true">★★★★☆</span>
              <span class="visually-hidden">4 out of 5 stars</span>
            </p>
            <div class="d-flex justify-content-start align-items-center">
              <img src="./assets/img/user.jpg" class="testi-user-photo rounded-circle" alt="">
              <div>
                <h5 class="mb-0 testi-user-name">Harvey Davidson</h5>
                <span>Voluptate deleniti</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col d-flex flex-column gap-3">
        <div class="card">
          <div class="card-body">
            <p class="testimonial mb-2">"Lorem ipsum, dolor sit amet consectetur adipisicing elit. Aliquam iusto maiores dolore ullam modi illum obcaecati eligendi consectetur."</p>
            <p class="mb-4">
              <span class="course-stars" aria-hidden="true">★★★★★</span>
              <span class="visually-hidden">5 out of 5 stars</span>
            </p>
            <div class="d-flex justify-content-start align-items-center">
              <img src="./assets/img/user.jpg" class="testi-user-photo rounded-circle" alt="">
              <div>
                <h5 class="mb-0 testi-user-name">Edward Collin</h5>
                <span>Voluptate deleniti</span>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <p class="testimonial mb-2">"Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nulla tenetur nemo ullam quisquam magni enim aperiam dolor, vero voluptatibus omnis, hic libero ea similique ut totam illo quo. Repudiandae, voluptatibus. Totam minus, saepe mollitia dicta asperiores voluptatibus, autem eum inventore officia repellat nam fuga aliquam vero? Animi sed sunt odio expedita molestiae."</p>
            <p class="mb-4">
              <span class="course-stars" aria-hidden="true">★★★★★</span>
              <span class="visually-hidden">5 out of 5 stars</span>
            </p>
            <div class="d-flex justify-content-start align-items-center">
              <img src="./assets/img/user.jpg" class="testi-user-photo rounded-circle" alt="">
              <div>
                <h5 class="mb-0 testi-user-name">Linda Wells</h5>
                <span>Voluptate deleniti</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col d-flex flex-column gap-3">
        <div class="card">
          <div class="card-body">
            <p class="testimonial mb-2">"Repudiandae recusandae dolorem quibusdam debitis quas suscipit praesentium in nesciunt commodi. Provident enim doloremque sit natus. Itaque sapiente vitae quidem esse quas?"</p>
            <p class="mb-4">
              <span class="course-stars" aria-hidden="true">★★★★☆</span>
              <span class="visually-hidden">4 out of 5 stars</span>
            </p>
            <div class="d-flex justify-content-start align-items-center">
              <img src="./assets/img/user.jpg" class="testi-user-photo rounded-circle" alt="">
              <div>
                <h5 class="mb-0 testi-user-name">Devon Gilbert</h5>
                <span>Voluptate deleniti</span>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <p class="testimonial mb-2">"Quis, explicabo voluptatibus! Doloremque doloribus, maiores, iure similique vel expedita excepturi dolor cupiditate inventore, assumenda exercitationem. Placeat, excepturi"</p>
            <p class="mb-4">
              <span class="course-stars" aria-hidden="true">★★★★★</span>
              <span class="visually-hidden">5 out of 5 stars</span>
            </p>
            <div class="d-flex justify-content-start align-items-center">
              <img src="./assets/img/user.jpg" class="testi-user-photo rounded-circle" alt="">
              <div>
                <h5 class="mb-0 testi-user-name">Marc Bowman</h5>
                <span>Voluptate deleniti</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container-fluid home-section" aria-labelledby="faq-heading">
  <div class="container-inner">
    <h2 id="faq-heading" class="display-5 text-center home-section-title">Frequently Asked Questions</h2>
    <div class="faq-list d-grid gap-3 mx-auto">
      <details class="card faq-card">
        <summary>Where should I start if I’m new to coding?</summary>
        <p>Pick a course marked Beginner. JavaScript Fundamentals covers variables and control flow, while Getting Started with Go walks you through writing your first Go program.</p>
      </details>
      <details class="card faq-card">
        <summary>How do I know what a course covers?</summary>
        <p>Each course card shows its lesson count, difficulty, and a description of the topics covered.</p>
      </details>
      <details class="card faq-card">
        <summary>Which programming languages can I learn?</summary>
        <p>The current catalog includes JavaScript and Go. Select Explore courses to see the available topics.</p>
      </details>
      <details class="card faq-card">
        <summary>What do I need to follow the lessons?</summary>
        <p>A browser and a code editor are enough to start with JavaScript. For Go exercises, you’ll also need to install Go on your computer.</p>
      </details>
      <details class="card faq-card">
        <summary>When should I try an Intermediate course?</summary>
        <p>Try one once you’re comfortable with basic syntax and can write a small program on your own. Pick a topic you’d like to practice, such as JavaScript arrays or Go error handling.</p>
      </details>
    </div>
  </div>
</section>

<section class="container-fluid home-section" aria-labelledby="signup-heading">
  <div class="container-inner retract">
    <h2 id="signup-heading" class="display-5 text-center mb-4">Wants becoming pro developer?</h2>
    <p class="text-center mb-4">Get important Vue knowledge and occasional special offers delivered to your inbox.</p>
    <p class="text-center">
      <a class="btn btn-brown btn-lg" href="signup.php">Create a free account</a>
    </p>
  </div>
</section>

<div class="container-fluid">
  <div class="container-inner">
    &nbsp;
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  new Swiper(".mySwiper1", {
    slidesPerView: 5,
    spaceBetween: 30,
    navigation: {
      nextEl: ".swiper-nav-next1",
      prevEl: ".swiper-nav-prev1",
    },
  });
  new Swiper(".mySwiper2", {
    slidesPerView: 4,
    spaceBetween: 30,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-nav-next2",
      prevEl: ".swiper-nav-prev2",
    },
  });
  new Swiper(".mySwiper3", {
    slidesPerView: 4,
    spaceBetween: 30,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-nav-next3",
      prevEl: ".swiper-nav-prev3",
    },
  });
</script>

<?php include "partials/footer.php" ?>
