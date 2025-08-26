<?php
include('../config/db.php');
$result = $conn->query("SELECT * FROM students");
echo "<a href='add.php'>Add New</a><br><br>";
echo "<table border='1'><tr><th>Name</th><th>Age</th><th>Gender</th><th>Course</th><th>Actions</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['full_name']}</td>
        <td>{$row['age']}</td>
        <td>{$row['gender']}</td>
        <td>{$row['course']}</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
echo "</table>";
?>