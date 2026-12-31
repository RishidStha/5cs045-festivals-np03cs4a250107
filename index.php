<?php
require __DIR__. '/connect.php';

try{
	$sql = 'SELECT festival_name, days, city_name FROM exam_festivals 
	JOIN exam_cities ON exam_festivals.city_id = exam_cities.city_id';
	$stmt = $pdo->query($sql);
	$festivals = $stmt->fetchALL();
} catch(PDOException $e){
	error_log($e->getMessage());
}


if($_SERVER['REQUEST_METHOD'] === 'POST'){
	$festival_name = trim($_POST['festival_name'] ?? '');
	$days = trim($_POST['days'] ?? '');
	$city_id = trim($_POST['city_id'] ?? '');

	if($festival_name != '' && $days != '' && $city_id != ''){
	try{
		$sql = 'INSERT INTO exam_festivals(festival_name, days, city_id) VALUES(?, ?, ?)';
		$stmt = $pdo->prepare($sql);
		$stmt->execute([$festival_name, $days, $city_id]);

		header('Location: index.php');
		exit();
	} catch(PDOException $e){
		error_log($e->getMessage());
		die($e);
	}
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Exam: FullStack</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Festivals</h1>

	<form action="" method="post">
		festival_name: <input type="text" name="festival_name" required><br>
		days: <input type="number" name="days" required><br>
		city_id: <input type="number" name="city_id" required><br>
		<button type="submit">Add Festival</button>
	</form>


	<table border="2">
		<tr>
			<th>Festival Name</th>
			<th>Days</th>
			<th>City Name</th>
		</tr>		
		<?php foreach($festivals as $fest): ?>
			<tr>
				<td> <?= htmlspecialchars($fest['festival_name'])?> </td>
				<td> <?= htmlspecialchars($fest['days'])?> </td>
				<td> <?= htmlspecialchars($fest['city_name'])?> </td>
			</tr>
		<?php endforeach; ?>
	</table>

</body>
</html>