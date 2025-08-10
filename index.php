<?php
$email1 = filter_input(INPUT_POST, 'email1');
$password1 = filter_input(INPUT_POST, 'password1');

$send=$email1;


session_start();
if(isset($_SESSION['color'])){
  header('location:Dashboard/index.php');
}


if ((!empty($email1)) && (!empty($password1)))
{
    $host = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "universities_api";
    // Create connection
    $conn = new mysqli ($host, $dbusername, $dbpassword, $dbname);
        if (mysqli_connect_error())
        {
          die('Connect Error ('. mysqli_connect_errno() .') '
         . mysqli_connect_error());
        }
        else
        {




          $sql = "SELECT id FROM accounts WHERE email = '$email1' and password = '$password1'";
          $result = mysqli_query($conn,$sql);
          $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
          
          $count = mysqli_num_rows($result);
          
        
          if($count == 1) 
          
          {
         

			      session_start();

             $_SESSION['email'] = "$send";
             $_SESSION["color"]= "blue";

            if(isset($_SESSION['color'])){
              header('location:Dashboard/index.php');
              }




         
            }else 
            {
               $error = "";
               ?>
  
  
  
  






















  <!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="fonts/icomoon/style.css">

    <link rel="stylesheet" href="css/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <!-- Style -->
    <link rel="stylesheet" href="css/style.css">

    <title>Login</title>
  </head>
  <body>
  

  
  <div class="content">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="images/undraw_remotely_2j6y.svg" alt="Image" class="img-fluid">
        </div>
        <div class="col-md-6 contents">
          <div class="row justify-content-center">
            <div class="col-md-8">
              <div class="mb-4">
              <h3 style="text-align: center;">Connecting Universities Login</h3>
            </div>




            <div class="wrap-login100 p-l-55 p-r-55 p-t-65 p-b-54">
				
				<div class="text-center">
				<div class="alert text-white bg-danger d-flex align-items-center" role="alert">
				<div class="alert-icon me-2">
				<i class="ti-alert"></i>
				</div>
				<div class="alert-text" style="text-align: center;"> <b>WRONG CREDENTIALS </b><br> Try Using Correct Email & Password</div>
				</div>

          	</div>






            <form action="index.php" method="post">
              <div class="form-group first">
                <label for="email1">Email</label>
                <input type="email" class="form-control" id="email1" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Like xyz@gmail.com (Small Letters)" name="email1" >

              </div>
              <div class="form-group last mb-4">
                <label for="password1">Password</label>
                <input type="password" class="form-control" id="password1" pattern="[A-Za-z0-9@!_.]{8,30}" title="Don't use Space & Special Characters excpet ( @ ! _ .) & Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" name="password1">
                
              </div>
      

              <input type="submit" value="Log In" class="btn btn-block btn-primary">

              
  
            </form>
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </div>

  
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>




<?php




          }


        $conn->close();

            }
        
}


else
{


?>

















<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="fonts/icomoon/style.css">

    <link rel="stylesheet" href="css/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <!-- Style -->
    <link rel="stylesheet" href="css/style.css">

    <title>Login</title>
  </head>
  <body>
  

  
  <div class="content">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="images/undraw_remotely_2j6y.svg" alt="Image" class="img-fluid">
        </div>
        <div class="col-md-6 contents">
          <div class="row justify-content-center">
            <div class="col-md-8">
              <div class="mb-4">
              <h3 style="text-align: center;">Connecting Universities Login</h3>
            </div>





            <form action="index.php" method="post">
              <div class="form-group first">
                <label for="email1">Email</label>
                <input type="email" class="form-control" id="email1" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Like xyz@gmail.com (Small Letters)" name="email1">

              </div>
              <div class="form-group last mb-4">
                <label for="password1">Password</label>
                <input type="password" class="form-control" id="password1" pattern="[A-Za-z0-9@!_.]{8,30}" title="Don't use Space & Special Characters excpet ( @ ! _ .) & Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" name="password1" >
                
              </div>
      

              <input type="submit" value="Log In" class="btn btn-block btn-primary">

              
  
            </form>
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </div>

  
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>



































<?php
    die();
}
?>

