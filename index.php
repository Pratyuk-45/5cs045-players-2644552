<?php
require __DIR__ . '/connect.php';
$stmt=$pdo->query('SELECT exam_Players.player_name, exam_Players.age, exam_cities.city_id FROM exam_Players INNER JOIN exam_cities ON exam_Players.city_id = exam_cities.city_id');
$city=$stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<h1>Players</h1>
<a href="add.php">Add Here</a>
<?php foreach ($city as $cities): ?>
	<p>Player Name:<?=htmlspecialchars($cities['player_name']) ?></p>
	<p>Age:<?=htmlspecialchars($cities['age']) ?></p>
	<p>Cities ID:<?=htmlspecialchars($cities['city_id']) ?></p>
<?php endforeach; ?>
</body>
</html>