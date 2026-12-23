<?php 
require __DIR__ ."/connect.php";

try {
  $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("Could not connect. " . $e->getMessage());
}

if(isset($_POST['submit'])){
	$petName=$_POST['petName'];
	$species=$_POST['species'];
	try {
  $sql = "INSERT INTO exam_pets (petName, species)
  VALUES (?,?)";
  $stmt=$conn->prepare($sql);
  $stmt->execute([
  	$petName,
  	$species
  ]);
  echo "New record created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}
}


$conn = null;


 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title>Mock Exam</title>
 </head>
 <body>
 <h1>Pet Details</h1>

 <form method="post">
  <label>petName:</label>
  <input type="text" name="petName" placeholder="Enter petName">
  <br><br>
<label>Choose a species:</label>
<select name="species" >
  <option value="Dog">Dog</option>
  <option value="Cat">Cat</option>
  <option value="Cow">Cow</option>
</select>
<br><br>
<input type="submit" name="submit">
</form>
<br><br>
<a href="index.php"><button>Back</button></a>
 </body>
 </html>