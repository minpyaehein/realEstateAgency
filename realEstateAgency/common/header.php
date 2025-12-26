<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- bootstrap link  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      *{
        margin: 0px;
        padding: 0px;
        box-sizing: border-box;
      }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-lg" style="height: 70px;">
  <div class="container">
    <a class="navbar-brand w-25 me-5" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse w-50" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-flex justify-content-center">
        <li class="nav-item">
          <a class="nav-link text-success fw-bold mx-2" aria-current="page" href="homepage.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-success fw-bold mx-2" aria-current="page" href="about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-success fw-bold mx-2" aria-current="page" href="services.php">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-success fw-bold mx-2" aria-current="page" href="blog.php">Blog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-success fw-bold mx-2" aria-current="page" href="contact.php">Contact</a>
        </li>
      </ul>
      <div class="w-25 d-flex justify-content-end">
      <!-- <a href="" class="btn btn-success">Sign in</a> -->

      <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#login">
      Sign in
    </button>

    <!-- Modal -->
    <div class="modal fade" id="login" tabindex="-1" aria-labelledby="loginform" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginform">Login Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="myInput" class="form-control my-3" placeholder="User Name.....">
                    <input type="password" class="form-control my-3" placeholder="User Password.....">
                </div>
                <div class="modal-footer">
                    <a href="" type="button" class="btn btn-success">Login</a>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#signup">Signup</button>
                </div>
            </div>
        </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="signup" tabindex="-1" aria-labelledby="signupform" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signupform">Signup Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="myInput" class="form-control my-3" placeholder="User Name.....">
                    <input type="password" class="form-control my-3" placeholder="User Password.....">
                </div>
                <div class="modal-footer">
                    <a href="" type="button" class="btn btn-success">Submit</a>
                </div>
            </div>
        </div>
        </div>

      </div>
    </div>
  </div>
</nav>
</body>
</html>