<?php include "partials/header.php" ?>

<?php include "partials/nav.php" ?>

<div class="container-fluid">
  <div class="container-inner container-learn-title">
    <h5 class="display-5 mb-0">GoLang</h5>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum, minus, neque explicabo ea et sapiente dicta necessitatibus.</p>
  </div>
</div>

<div class="container-fluid container-light">
  <div class="container-inner">
    <div class="d-flex mb-4">
      <div class="dropdown me-2">
        <button class="btn btn-outline-brown rounded-pill btn-lg dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          Level: All Levels
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">All Levels</a></li>
          <li><a class="dropdown-item" href="#">Beginner</a></li>
          <li><a class="dropdown-item" href="#">Itermediate</a></li>
          <li><a class="dropdown-item" href="#">Advanced</a></li>
        </ul>
      </div>
      <div class="dropdown">
        <button class="btn btn-outline-brown rounded-pill btn-lg dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          Sort By: Latest
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">Latest</a></li>
          <li><a class="dropdown-item" href="#">Oldest</a></li>
        </ul>
      </div>
    </div>
    <div class="row">
      <?php for($i = 0; $i < 10; $i++): ?>
      <div class="col-4">
        <div class="card mb-4">
          <img src="assets/img/thumb-1.webp" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">JavaScript</h5>
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
          </div>
        </div>
      </div>
      <?php endfor; ?>
    </div>
    <ul class="pagination pagination-lg justify-content-center my-4">
      <li class="page-item disabled">
        <span class="page-link">Previous</span>
      </li>
      <li class="page-item"><a class="page-link" href="#">1</a></li>
      <li class="page-item active" aria-current="page">
        <span class="page-link">2</span>
      </li>
      <li class="page-item"><a class="page-link" href="#">3</a></li>
      <li class="page-item">
        <a class="page-link" href="#">Next</a>
      </li>
    </ul>
  </div>
</div>

<?php include "partials/footer.php" ?>