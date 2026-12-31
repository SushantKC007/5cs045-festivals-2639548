<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $exam_cities = $_POST['city_name'];
    $exam_cities = $_POST['city_id'];
    $exam_festivals = $_POST['festival_id'];

    $sql = "INSERT INTO exam_cities( city_name, city_id) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$exam_cities, $exam_festivals]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Add city>

<form method="POST">
    name:
    <input type="text" name="exam_citiies"required><br><br>

    festivals:
    <input type="number" name="id" min="1" required><br><br>

    <input type="submit" value="Add festival">
</form>

<a href="index.php">Back</a>

</body>
</html>