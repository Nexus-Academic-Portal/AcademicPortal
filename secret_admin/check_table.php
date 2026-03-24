<?php
include '../db.php';

// Check table structure
$query = "DESCRIBE events";
$result = $conn->query($query);

echo "<h3>Events Table Structure:</h3>";
echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check actual data
echo "<h3>Sample Event Data:</h3>";
$query2 = "SELECT id, title, description FROM events LIMIT 3";
$result2 = $conn->query($query2);

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Title</th><th>Description</th><th>Description Length</th></tr>";

while ($row = $result2->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['title'] . "</td>";
    echo "<td>" . htmlspecialchars($row['description']) . "</td>";
    echo "<td>" . strlen($row['description']) . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>