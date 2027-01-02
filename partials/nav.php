<?php $navLearner = currentLearner(); ?>
<nav class="container-fluid site-nav" aria-label="Main navigation">
  <div class="container-inner-header navbar navbar-expand-xl navbar-dark p-0 gap-3">
    <a class="navbar-brand logo p-0 me-0 me-xl-4 text-decoration-none" href="/home.php">
      <img src="./assets/img/logo.png" alt="">
      Dimentori
    </a>
    <button class="navbar-toggler border-0 p-0 order-2" type="button" data-bs-toggle="collapse" data-bs-target="#site-menu" aria-controls="site-menu" aria-expanded="false" aria-label="Toggle navigation">
      <svg width="28" height="30" viewBox="0 0 28 30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <path class="navbar-toggler-menu-icon" d="M1 7h26M1 15h26M1 23h26"/>
        <path class="navbar-toggler-close-icon" d="m4 5 20 20M24 5 4 25"/>
      </svg>
    </button>
    <?php if ($navLearner !== null): ?>
      <div class="d-flex align-items-center justify-content-end gap-2 col-12 col-sm-auto order-2 order-sm-1 order-xl-2 ms-auto ms-xl-0 site-account-links">
        <a class="btn btn-link-brown btn-lg px-2 px-sm-3" href="my_learning.php"<?= ($pageTitle ?? '') === 'My learning' ? ' aria-current="page"' : '' ?>>My learning</a>
        <a class="rounded-circle text-decoration-none site-notifications" href="notifications.php" aria-label="Notifications"<?= ($pageTitle ?? '') === 'Notifications' ? ' aria-current="page"' : '' ?>>
          <i class="fa-solid fa-bell" aria-hidden="true"></i>
        </a>
        <div class="dropdown site-profile">
          <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
            <img class="rounded-circle object-fit-cover" src="<?= accountEscape(profilePhotoUrl($navLearner)) ?>" width="40" height="40" alt="">
          </button>
          <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
            <li><span class="dropdown-header"><?= accountEscape($navLearner['name']) ?></span></li>
            <li><a class="dropdown-item" href="my_learning.php"<?= ($pageTitle ?? '') === 'My learning' ? ' aria-current="page"' : '' ?>>My learning</a></li>
            <li><a class="dropdown-item" href="my_courses.php"<?= ($pageTitle ?? '') === 'My courses' ? ' aria-current="page"' : '' ?>>My courses</a></li>
            <li><a class="dropdown-item" href="certificates.php"<?= ($pageTitle ?? '') === 'Certificates' ? ' aria-current="page"' : '' ?>>Certificates</a></li>
            <li><a class="dropdown-item" href="my_plan.php"<?= ($pageTitle ?? '') === 'My plan' ? ' aria-current="page"' : '' ?>>My plan</a></li>
            <li><a class="dropdown-item" href="purchase_history.php"<?= ($pageTitle ?? '') === 'Purchase history' ? ' aria-current="page"' : '' ?>>Purchase history</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="profile.php"<?= ($pageTitle ?? '') === 'Edit profile' ? ' aria-current="page"' : '' ?>>Edit profile</a></li>
            <li><a class="dropdown-item" href="account.php"<?= ($pageTitle ?? '') === 'Account settings' ? ' aria-current="page"' : '' ?>>Account settings</a></li>
            <li><a class="dropdown-item" href="notifications.php"<?= ($pageTitle ?? '') === 'Notifications' ? ' aria-current="page"' : '' ?>>Notifications</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="account_session.php" method="post">
                <input type="hidden" name="token" value="<?= accountEscape(accountToken()) ?>">
                <button class="dropdown-item" name="action" value="logout" type="submit">Log out</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    <?php endif; ?>
    <div class="collapse navbar-collapse gap-3 order-3 order-xl-1" id="site-menu">
      <ul class="navbar-nav gap-xl-3 flex-shrink-0">
        <li class="nav-item">
          <a class="nav-link" href="/courses.php"<?= ($pageTitle ?? '') === 'All courses' ? ' aria-current="page"' : '' ?>>All courses</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/subscribe.php"<?= ($pageTitle ?? '') === 'Subscribe' ? ' aria-current="page"' : '' ?>>Subscribe</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/blog.php"<?= ($pageTitle ?? '') === 'Blog' ? ' aria-current="page"' : '' ?>>Blog</a>
        </li>
      </ul>
      <form class="my-3 my-xl-0 ms-xl-auto position-relative site-search" role="search" action="search.php" method="get">
        <input class="form-control form-control-lg input-circle" type="search" placeholder="Search for topics" aria-label="Search for topics" name="q" value="<?= accountEscape($searchQuery ?? '') ?>">
        <button class="btn rounded-circle position-absolute top-50 end-0 translate-middle-y me-1 d-flex align-items-center justify-content-center p-0" type="submit" aria-label="Search">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="10" cy="10" r="7"/>
            <path d="m15 15 6 6"/>
          </svg>
        </button>
      </form>
      <?php if ($navLearner === null): ?>
        <div class="d-flex flex-wrap gap-2 site-account-links">
          <a class="btn btn-link-brown btn-lg" href="signup.php">Sign up</a>
          <a class="btn btn-brown btn-lg" href="login.php">Log in</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>
