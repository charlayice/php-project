<?php
include('../config/db.php');
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $stmt = $conn->prepare("UPDATE students SET full_name=?, age=?, gender=?, course=? WHERE id=?");
    $stmt->bind_param("sissi", $name, $age, $gender, $course, $id);
    $stmt->execute();
    header("Location: view.php");
}
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>
<form method="POST">
    <input type="text" name="name" value="<?= $row['full_name'] ?>" required>
    <input type="number" name="age" value="<?= $row['age'] ?>" required>
    <select name="gender">
        <option <?= $row['gender']=='Male'?'selected':'' ?>>Male</option>
        <option <?= $row['gender']=='Female'?'selected':'' ?>>Female</option>
        <option <?= $row['gender']=='Other'?'selected':'' ?>>Other</option>
    </select>
    <input type="text" name="course" value="<?= $row['course'] ?>" required>
    <button type="submit">Update Student</button>
</form>