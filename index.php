<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Construction Utilities</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      margin: 40px;
    }
    h2 {
      color: #333;
    }
    table {
      border-collapse: collapse;
      width: 80%;
      background: white;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }
    th {
      background: #007bff;
      color: white;
    }
    a {
      color: #007bff;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
    .top-links {
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <h2>Construction Utility List</h2>

  <div class="top-links">
    <a href="add_utility.php">➕ Add New Utility</a> | 
    <a href="analytics.php">📊 View Analytics</a>
 <a href="delete_utility.php"> Delete_utility</a> 
</div>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Cost</th>
      <th>Type</th>
      <th>Supplier</th>
      <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM utilities");
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
          <td>{$row['id']}</td>
          <td>{$row['name']}</td>
          <td>{$row['cost']}</td>
          <td>{$row['type']}</td>
          <td>{$row['supplier']}</td>
          <td>
            <a href='edit_utility.php?id={$row['id']}'>✏️ Edit</a> |
            <a href='delete_utility.php?id={$row['id']}'>🗑️ Delete</a>
          </td>
        </tr>";
      }
    } else {
      echo "<tr><td colspan='6'>No utilities found.</td></tr>";
    }
    ?>
  </table>
</body>
</html>
