<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";

// Create connection (without selecting DB yet)
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn’t exist
$sql = "CREATE DATABASE IF NOT EXISTS construction_db";
if ($conn->query($sql) === TRUE) {
  // echo "Database exists or created successfully.<br>";
} else {
  die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db("construction_db");

// Create table if it doesn’t exist
$sql = "CREATE TABLE IF NOT EXISTS utilities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  cost DECIMAL(10,2),
  type VARCHAR(50),
  supplier VARCHAR(100)
)";
if ($conn->query($sql) === TRUE) {
  // echo "Table exists or created successfully.<br>";
} else {
  die("Error creating table: " . $conn->error);
}

// Handle form submission
if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $cost = $_POST['cost'];
  $type = $_POST['type'];
  $supplier = $_POST['supplier'];

  // Insert into table
  $sql = "INSERT INTO utilities (name, cost, type, supplier)
          VALUES ('$name', '$cost', '$type', '$supplier')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Utility added successfully!');
            window.location.href = 'index.php';
          </script>";
  } else {
    echo "Error adding utility: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add New Utility</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      margin: 40px;
    }
    form {
      background: white;
      padding: 20px;
      border-radius: 8px;
      width: 350px;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    input[type=text], input[type=number] {
      width: 100%;
      padding: 8px;
      margin: 6px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    input[type=submit] {
      background: #007bff;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
      cursor: pointer;
    }
    input[type=submit]:hover {
      background: #0056b3;
    }
    a {
      text-decoration: none;
      color: #007bff;
    }
  </style>
</head>
<body>
  <h2>Add New Construction Utility</h2>
  <form method="POST">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Cost:</label>
    <input type="number" step="0.01" name="cost">

    <label>Type:</label>
    <input type="text" name="type">

    <label>Supplier:</label>
    <input type="text" name="supplier"><br><br>

    <input type="submit" name="submit" value="Add Utility">
    <a href="index.php">Cancel</a>
  </form>
</body>
</html>
