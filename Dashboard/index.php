
<?php

  session_start(); 

    
  if(!isset($_SESSION['color'])){
    header('location:../index.php');
  }

  

$email1= $_SESSION['email'];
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








        

      $query = "SELECT * FROM accounts WHERE email = '$email1'";
      $run_query = mysqli_query($conn, $query);
      
        $row = mysqli_fetch_assoc($run_query);
   



  





    }




  
   

?>






















<!doctype html>
<html lang="en">
  <head>
    <title>All Universities</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/css'>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="css/style.css">
    <script>
      function loadXMLDoc() {
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function () {
          // Request finished and response
          // is ready and Status is "OK"
          if (this.readyState == 4 && this.status == 200) {
            empDetails(this);
          }
        };

        // employee.xml is the external xml file
        xmlhttp.open("GET", "catalogue-v1.xml", true);
        xmlhttp.send();
      }

      function empDetails(xml) {
        var i;
        var xmlDoc = xml.responseXML;
        var table =
          `<tr><th>ewp:admin-email</th>
            <th>ewp:admin-provider</th>
          </tr>`;
        var x = xmlDoc.getElementsByTagName("host");

        // Start to fetch the data by using TagName
        for (i = 0; i < x.length; i++) {
          table += "<tbody><tr><td>" +
            x[i].getElementsByTagName("ewp:admin-email")[0]
              .childNodes[0].nodeValue + "</td><td>" +

            x[i].getElementsByTagName("ewp:admin-provider")[0]
              .childNodes[0].nodeValue + "</td></tr></tbody>";
        }

        // Print the xml data in table form
        document.getElementById("id").innerHTML = table;
      }
    </script>
  </head>
  <body onload="javascript:loadXMLDoc()">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">Universities</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
              <a class="nav-link" href="index.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="exchange.php">Exchange Program</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Contact</a>
            </li>
			<li class="nav-item">
				<a class="nav-link" href="logout.php">Logout</a>
			  </li>
          </ul>
        </div>
      </div>
    </nav>

    <section class="ftco-section">
      <div class="container">
        <br><br>
        <div class="row justify-content-center">
          <div class="col-md-6 text-center mb-5">
            <h2 class="heading-section">Universities Data</h2>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="">
              <table class="table table-bordered table-dark table-hover" id="id">
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>
