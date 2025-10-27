<?php
// Database connection details
$servername = "localhost";  // Typically "localhost" on mi-linux
$username = "2439556"; // Replace with your mi-linux username
$password = "Ilovemydad13@"; // Replace with your mi-linux password
$dbname = "db2439556";      // Your existing database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch data from the 'movies' table
$sql = "SELECT Movie_name, Genre, Price, Date_of_release FROM movies";
$result = $conn->query($sql);

// Display data in an HTML table
echo "<h2>Movie List</h2>";
echo "<table border='1' cellpadding='10'>
        <tr><th>Movie Name</th><th>Genre</th><th>Price</th><th>Date of Release</th></tr>";

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['Movie_name']}</td>
                <td>{$row['Genre']}</td>
                <td>£{$row['Price']}</td>
                <td>{$row['Date_of_release']}</td>
              </tr>";
    }
} else {
    // No data found message
    echo "<tr><td colspan='4'>No results found</td></tr>";
}

echo "</table>";

// Close the connection to the database
$conn->close();
?>
