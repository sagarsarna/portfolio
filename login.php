

<?php
$login=false;
$showError=false;

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    include('connection.php');
    
    $email=$_POST["email"];
    $password=$_POST["password"];
    
    $sql = "SELECT email,username,address,phone,city,password FROM register WHERE email='$email' AND password='$password'";
    $result=mysqli_query($db_connect,$sql);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC); 
    $count=mysqli_num_rows($result);
    if($count==1){
        $login=true;
        session_start();
        $_SESSION['loggedin'] = true;

        $_SESSION['email'] = $row["email"];
        $_SESSION['username'] = $row["username"];
        $_SESSION['address'] = $row["address"];
        $_SESSION['phone'] = $row["phone"];
        $_SESSION['city'] = $row["city"];
        header("location: profilee.php");
    }
    else{
        $showError = " Invalid Credentials";
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css"
        integrity="sha384-nU14brUcp6StFntEOOEBvcJm4huWjB0OcIeQ3fltAfSmuZFrkAif0T+UtNGlKKQv" crossorigin="anonymous">

    <!-- font cdn -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Document</title>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark   p-1 navbar-dark">
    <div class="container-fluid">
      <nav class="navbar bg-dark navbar-dark">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">
            <img src="logo.jpeg" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
            Codesmasher
          </a>
        </div>
      </nav>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto ">
          <li class="nav-item ">
            <a class="nav-link active" aria-current="page" href="index.html">
              <i class="bi bi-house-door-fill"></i>
              Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link " href="about.html">
              <i class="bi bi-file-person-fill"></i>
              AboutUs</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.html">
              <i class="bi bi-person-lines-fill"></i>
              Contact</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="blog.html">
              <i class="bi bi-person-lines-fill"></i>
              Blog</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-file-code"></i>
              code
            </a>
            <ul class="dropdown-menu">
              <ul class="dropdown-menu d-block position-static mx-0 border-0 shadow w-220px" data-bs-theme="dark">
                <li>
                  <a class="dropdown-item d-flex gap-2 align-items-center" href="code.html">
                    <i class="bi bi-file-earmark-code"></i>
                    Code
                  </a>
                </li>
                <li>
                  <a class="dropdown-item d-flex gap-2 align-items-center" href="example.html">
                    <i class="bi bi-card-text"></i>
                    Example
                  </a>
                </li>
                <li>
                  <a class="dropdown-item d-flex gap-2 align-items-center" href="faq.html">
                    <i class="bi bi-question-circle"></i>
                    FAQ
                  </a>
                </li>

                <li>
                  <hr class="dropdown-divider">
                </li>
                <li>
                  <a class="dropdown-item d-flex gap-2 align-items-center" href="pricing.html">
                    <i class="bi bi-award-fill"></i>
                    prenium +
                  </a>
                </li>
              </ul>
            </ul>
          </li>


          <form class="d-flex" role="search">
            <input class="form-control mx-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success " type="submit">Search</button>
          </form>


      </div>
    </div>
  </nav>

  <?php
   if($login){
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success</strong> You are logged in
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
        }
   if($showError){
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error</strong>'.$showError.'
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
        }
    ?>


<div class="container w-50 my-5 bg- p-4 border rounded">
      <h1 class="text-center  mb-4" >Login in codesmasher’s account</h1>
        <form action="login.php" method="post" class="row g-3">
            
            <div class="col-md-12">
              <label for="email" class="form-label">Email</label>
              <input required name="email" type="email" class="form-control" id="email">
            </div>
            <div class="col-md-12">
              <label for="password" class="form-label">Password</label>
              <input required name="password" type="password" class="form-control" id="password">
            </div>
          
            <div class="col-3 col-md-3 mt-4">
              <button type="submit" class="btn btn-primary"><a class="nav-link"></a>Submit</button>
            </div>
            <div class="col-3 col-md-3 mt-4">
              <button type="" class="btn btn-primary"><a class="nav-link" href="index.html">Close</a></button>
            </div>
          </form>
    </h1>
    </div>
     <!-- <div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Get a Codesmasher account</h1>
          <button type="button" class="btn-close mx-3" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="regsister.php" method="post">
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
              <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
            </div>
            <div class="mb-3">
              <label for="Password" class="form-label">Password</label>
              <input type="password" class="form-control" id="Password" name="password">
            </div>

            <div class="mb-3">
              <label for="cPassword" class="form-label">Confirm Password</label>
              <input type="password" class="form-control" id="cPassword" name="cpassword">
            </div>
            <div class="mb-3 form-check">
              <input type="checkbox" class="form-check-input" id="exampleCheck1">
              <label class="form-check-label" for="exampleCheck1">Check me out</label>
            </div>
          <input type="submit" class="btn btn-primary" value="Create Account">
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div> -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
            crossorigin="anonymous"></script>
</body>
</html>
