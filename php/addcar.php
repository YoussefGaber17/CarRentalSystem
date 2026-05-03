<?php 
require "connect.php"; // Ensure this file sets up the $conn object correctly.

$output = "";

if (isset($_POST['submitcar'])) {	
    // Retrieve and sanitize user inputs
    $plate = htmlspecialchars(trim($_POST['plateno']));
    $modelc = htmlspecialchars(trim($_POST['model']));
    $yearr = htmlspecialchars(trim($_POST['year']));
    $colorr = htmlspecialchars(trim($_POST['color']));
    $transm = htmlspecialchars(trim($_POST['trans']));
    $stat = htmlspecialchars(trim($_POST['purpose']));
    $office = htmlspecialchars(trim($_POST['officeid']));
    $price = htmlspecialchars(trim($_POST['priceperday']));
    $image = htmlspecialchars(trim($_POST['imagel']));

    try {
        // Prepare the SQL statement
        $insert = $conn->prepare("
            INSERT INTO `car`(`plate_no`, `model`, `year`, `color`, `transmission`, `status`, `office_id`, `priceperday`, `image`)
            VALUES (:plateno, :model, :year, :color, :trans, :purpose, :officeid, :priceperday, :imagel)
        ");

        // Execute the query with bound parameters
        $insert->execute([
            ':plateno' => $plate,
            ':model' => $modelc,
            ':year' => $yearr,
            ':color' => $colorr,
            ':trans' => $transm,
            ':purpose' => $stat,
            ':officeid' => $office,
            ':priceperday' => $price,
            ':imagel' => $image
        ]);

        // Redirect on success
        header('Location: addcar.php?success=1');
    } catch (PDOException $e) {
        // Catch and display SQL errors
        $output = "Error: " . $e->getMessage();
    }
}
?>

?>

<html>

<head>
<meta charset="UTF-8">
<title>
  Add car
</title>
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link rel="stylesheet" href="../css/styleaddcar.css">
<!-- <script defer src="register.js" > </script> -->

</head>

<body>
<div class="headers">
   
   <a href="../html/Adminlandpage.html" class ="sign" style="background: #000;
            color: #FFF;
            padding: 10px;
            margin-top: 70px;
            margin-left: 5px;
            border-radius: 3rem;">Admin Page</a>
 </div>
<section class="get-in-touch">
   <h1 class="title">ADD CAR</p></h1>
   <form class="contact-form row" action="addcar.php" method="post">
      <div class="form-field col-lg-6 ">
         <input name="plateno" id="plate_no" class="input-text js-input" type="text" required>
         <label class="label" for="plate_no">plate_no</label>
      </div>
   <div class="form-field col-lg-6">
         <input name="model" id="Model" class="input-text js-input" type="text" required>
         <label class="label" for="Model">Model</label>
      </div>
      <div class="form-field col-lg-6">
         <input  name="year" id="Year" class="input-text js-input" type="text" required>
         <label class="label" for="Year">Year</label>
      </div>
      <div class="form-field col-lg-6">
         <input name="color" id="Color" class="input-text js-input" type="text" required>
         <label class="label" for="Color">Color</label>
      </div>
      <div class="form-field col-lg-6">
         <input name="trans" id="Transmission" class="input-text js-input" type="text" required>
         <label class="label" for="Transmission">Transmission</label>
      </div>
      <div class="form-field col-lg-6">
         <input name="officeid" id="office_id" class="input-text js-input" type="text" required>
         <label class="label" for="office_id">office_id</label>
      </div>
      <div class="form-field col-lg-6">
         <input name="priceperday" id="Price_id" class="input-text js-input" type="text" required>
         <label class="label" for="Price per day">Price_id</label>
      </div>
      <div class="form-field col-lg-6">
         <input name="imagel" id="image_link" class="input-text js-input" type="text" required>
         <label class="label" for="image_link">image_link</label>
      </div>
      <div class="form-field col-lg-6">
      <select type="text" name="purpose" id="purpose" class="form-control"  required >
  <option></option>
  <option value="ACTIVE">Active</option>
  <option value="OUT_OF_SERVICE">out of service</option>
  
</select>
      </div>
   
  
      <div class="form-field col-lg-6">
         <input class="submit-btn" type="submit" name="submitcar"  value="Add car">
      </div>
   </form>
</section>
</body>
</html>
