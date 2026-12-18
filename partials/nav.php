<nav class="container-fluid" aria-label="Main navigation">
  <div class="container-inner-header navbar navbar-expand-xl navbar-dark p-0 gap-3">
    <a class="navbar-brand logo p-0 me-0 me-xl-4 text-decoration-none" href="/home.php">
      <img src="./assets/img/logo.png" alt="">
      Dimentori
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#site-menu" aria-controls="site-menu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse gap-3" id="site-menu">
      <ul class="navbar-nav gap-xl-3">
        <li class="nav-item">
          <a class="nav-link" href="/courses.php"<?= ($pageTitle ?? '') === 'All courses' ? ' aria-current="page"' : '' ?>>Courses</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Subscribe</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Blog</a>
        </li>
      </ul>
      <form class="my-3 my-xl-0 ms-xl-auto" role="search">
        <input class="form-control form-control-lg input-circle" type="search" placeholder="Search for topics" aria-label="Search">
      </form>
      <div class="d-flex flex-wrap gap-2 site-account-links">
        <a class="btn btn-link-brown btn-lg" href="signup.php">Sign Up</a>
        <a class="btn btn-brown btn-lg" href="login.php">Login</a>
      </div>
    </div>
  </div>
</nav>
