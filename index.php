<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="UTF-8">
			<link rel="stylesheet" href="styles.css">
	</head>
	<body>
		<?php require __DIR__ . '/config.php'; ?>
	<h1>Movie Rating</h1>
	<form action="index.php" method="post">
	Title: <input type="text" name="title"><br>
	Rating:<select name="rating" id="rating">
  <option value=1 >1</option>
  <option value=2 >2</option>
  <option value=3>3</option>
  <option value=4>4</option>
  <option value=5>5</option>
</select>
	<button type="submit">Submit</button>
	</form>
	<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = htmlspecialchars($_POST['title']);
  $rating = htmlspecialchars($_POST['rating']);

  if($title != ''){
  	
  	try {
  		$sql = "INSERT INTO exam_movies(title, rating) VALUES ($title,$rating)";
  		$conn = $pdo->prepare($sql);
  		$conn->execute($sql);
  		echo "New record created successfully";
	} catch(PDOException $e) {
  		echo $sql . "<br>" . $e->getMessage();
	}
  	}
  	?>
  <div class="card">
  	<?php 
  	try {
  		$sql = "SELECT id, title, rating FROM exam_movies";
  		$results = $conn->query($sql);
  		foreach ($results as $result) {
  			echo $result;
  		// echo "<Section>Title: .$result['title']</Section>";
  		// echo "<Section>Rating: .$result['rating']</Section>";
  		}
		 } catch(PDOException $e) {
  		echo "Error: " . $e->getMessage();
		}
	?>
</div>
</body>
</html>