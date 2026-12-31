<?php
require __DIR__ . '/connect.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
	$player_Name=$_POST['player_Name'];
	$age=$_POST['age'];
	$city_name=$_POST['city_name'];

$stmt=$pdo->prepare('INSERT INTO exam_Players(player_Name, age, city_name) VALUES(:player_Name, :age, :city_name)');
$stmt->bindParam(':player_Name',$player_Name);
$stmt->bindParam(':age',$age);
$stmt->bindParam(':city_name',$city_name);
$stmt->execute();
header('Location: index.php');
exit();
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<h1>Add Here</h1>
<form method="POST">
	<label for="player">Player Name</label>
	<input type="text" class="player" name="player_Name">
	<label for="age">Age</label>
	<input type="number" class="age" name="age">
	<lable for="city">City</lable>
	<select  name ="city_name"id="city">
		<?php foreach ($cities as $city): ?>
		<option value="<?=htmlspecialchars($city['city_name'])?>">
<?=htmlspecialchars($city['city_id'])?>
		</option>
	<?php endforeach; ?>
	</select>
	<button type="submit">Submit</button>

</form>
</body>
</html>