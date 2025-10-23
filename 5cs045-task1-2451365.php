<?php
// 5cs045-task1-2451365.php

// Step 1: Set up database connection details
$servername = "localhost";   // Usually localhost on mi-linux
$username = "2451365";  // Replace with your mi-linux MySQL username
$password = "Ariankh1777@";  // Replace with your MySQL password
$dbname = "db2451365"; // Replace with your database name

// Step 2: Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Step 3: Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Step 4: Run SQL query to select all movies
$sql = "SELECT movie_name, genre, price, date_of_release FROM movies";
$result = $conn->query($sql);

// Step 5: Display results in an HTML table
echo "<!DOCTYPE html>
<html>
<head>
<title>Movies List - 2451365</title>
<style>
  body { font-family: Arial, sans-serif; margin: 20px; }
  table { border-collapse: collapse; width: 70%; }
  th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
  th { background-color: #f2f2f2; }
  tr:hover { background-color: #f9f9f9; }
</style>
</head>
<body>
<h2>Movies Table (Task 1 - 5cs045)</h2>
<table>
<tr>
  <th>Movie name</th>
  <th>Genre</th>
  <th>Price</th>
  <th>Date of release</th>
</tr>";

// Step 6: Output each row of data
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr>
      <td>" . htmlspecialchars($row["movie_name"]) . "</td>
      <td>" . htmlspecialchars($row["genre"]) . "</td>
      <td>£" . number_format($row["price"], 2) . "</td>
      <td>" . htmlspecialchars($row["date_of_release"]) . "</td>
    </tr>";
  }
} else {
  echo "<tr><td colspan='4'>No movies found</td></tr>";
}

echo "</table>
</body>
</html>";

// Step 7: Close connection
$conn->close();
?>
