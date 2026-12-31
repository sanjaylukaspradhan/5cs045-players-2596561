require "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO 'exam_cities'(city_id,city_name) VALUES ('1', 'Kathmandu')");
    $stmt->execute([$_POST["city_id"], $_POST["city_name"]]);
    header("Location: index.php");
    exit;
}

$exam_citiesrequire "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO exam_cities (city_id,city_name) VALUES ('1', 'Kathmandu')");
    $stmt->execute([$_POST["name"], $_POST["Age"]]);
    header("Location: index.php");
    exit;
}

$exam_cities
<!DOCTYPE html>
<html>
	<head>
		<title>Players</title>
		<link rel='stylesheet' href="style.css">
	</head>
	<body>
		<h1>Players</h1>

		<a href="index.php"></a>
		<a href="add.php"></a>

		<form action="index.php" method="POST">
			<label>Players_name</label>
			<input type="text" name="name" required>
			<br></br>

			<label>Age</label>
			<input type="number" name="Age" required>

			<br></br>

			<label>city_id</label>
			<input type="text" name="city" required>
			<br></br>

			<button type="Submitted">Add players</button>

		</form>

	</body>
</html>





