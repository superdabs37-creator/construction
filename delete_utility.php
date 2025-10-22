<?php
include 'db.php';

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Get utility details for confirmation
    $result = $conn->query("SELECT * FROM utilities WHERE id = $id");
    if ($result->num_rows == 0) {
        echo "<h3>Utility not found.</h3>";
        exit;
    }
    $row = $result->fetch_assoc();

    // If deletion is confirmed
    if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
        $sql = "DELETE FROM utilities WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            echo "<script>
                    alert('Utility deleted successfully!');
                    window.location.href = 'index.php';
                  </script>";
        } else {
            echo "Error deleting record: " . $conn->error;
        }
        exit;
    }
} else {
    echo "No ID specified.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Utility</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f4f6f8;
      margin: 40px;
      color: #333;
      text-align: center;
    }
    .container {
      background: white;
      padding: 25px;
      border-radius: 8px;
      display: inline-block;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    h2 {
      color: #d9534f;
    }
    p {
      font-size: 16px;
    }
    a {
      text-decoration: none;
      color: white;
      padding: 10px 18px;
      border-radius: 5px;
      margin: 10px;
      display: inline-block;
    }
    .yes {
      background: #d9534f;
    }
    .no {
      background: #007bff;
    }
    a:hover {
      opacity: 0.85;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Confirm Deletion</h2>
    <p>Are you sure you want to delete this utility?</p>

    <p><strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
       Type: <?php echo htmlspecialchars($row['type']); ?><br>
       Cost: ₱<?php echo htmlspecialchars($row['cost']); ?><br>
       Supplier: <?php echo htmlspecialchars($row['supplier']); ?></p>

    <a class="yes" href="delete_utility.php?id=<?php echo $id; ?>&confirm=yes">✅ Yes, Delete</a>
    <a class="no" href="index.php">❌ No, Cancel</a>
  </div>

</body>
</html>
