<?php
require 'connect.php';
require 'config.php';
// Add city
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $exam_cities = trim($_POST['city_name']);
    $exam_citiess = $_POST['city_id'];
    $exam_festivals = $_POST['festival_id'];

    if ($exam_cities != "" && filter_var($city_id, FILTER_VALIDATE_INT) !== false && $city_id > 0) {
        $sql = "INSERT INTO exam_cities(city_name, city_id,) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$exam_cities, $exam_festivals]);

        header("Location: index.php");
        exit();
    }
}

// 
$stmt = $pdo->query("SELECT * FROM exam_cities");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<html>
<head>
    <title>exam cities</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>exam cities with festivals</h1>

<h2>Add cities</h2>

<form method="POST">
    <label>Name:</label>
    <input type="text" name="City" required>

    <label>id:</label>
    <input type="number" name="id" min="1" required>

    <input type="submit" value="Add Book">
</form>

<h2>festivals</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Days</th>
        
    </tr>

    <?php foreach ($exam_cities as $city): ?>
    <tr>
        <td><?= htmlspecialchars($exam_cities['city_id']) ?></td>
        <td><?= htmlspecialchars($exam_cities['city_name']) ?></td>
        <td><?= htmlspecialchars($exam_festivals['city_festival']) ?></td>
       
        <td>
            <a href="add.php?id=<?= urlencode($wxam['bookid']) ?>">add</a>

            <form method="POST" action="add.php" style="display:inline;">
                <input type="hidden" name="id"
                       value="<?= htmlspecialchars($exam_cities['cityid']) ?>">
                <button type="submit"
                        onclick="return confirm('Delete this city?')">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php if (empty($exam_cities)): ?>
    <p>No city found.</p>
<?php endif; ?>

</body>
</html>