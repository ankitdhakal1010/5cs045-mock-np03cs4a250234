<?php 
require __DIR__ ."/connect.php";

try {
  $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
  die("Could not connect. " . $e->getMessage());
}

try {
  $sql = "SELECT petID, petName, species FROM exam_pets";
  // Execute the SQL query
  $result = $conn->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>petID</th><th>petName</th><th>species</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['petID'] . "</td>";
      echo "<td>" . $row['petName'] . "</td>";
      echo "<td>" . $row['species'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$conn = null;



 ?>
 <!DOCTYPE html>
 <html>
 <head>

 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title></title>
 	<link rel="stylesheet" type="text/css" href="style.css">
 </head>
 <body>
 	<div id="card">
 	<h3><u>Inserting New Pets</u></h3>
 	<a href="add.php"><button>Add Pet</button></a>
 	</div>
 
 </body>
 </html>

 