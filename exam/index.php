<?php

require "connect.php";

if ($_SERVER['REQUEST_METHOD'] == "POST")

$sql = "INSERT INTO `exam_festivals`(`festival_id`, `festival_name`, `days`, `city_id`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]')";


$sql = "SELECT * FROM `exam_festivals`";

$sql = "SELECT city_id
FROM exam_festivals
INNER JOIN exam_cities
ON exam_cities.city_id = exam_festivals.festival_name
exam_cities.city_id = exam_festivals.days
exam_cities.city_id = exam_festivals.city_name";

?>


<h1> Festivals </h1>
<a href="style.css"></a>
<body style="background-color:white;">


	<input type="text" name="festival">
	<input type="number" name="days">
	<input type="number" name="ID">

<button> Submit </button>
</form>

<?

foreach ($festivals as $festival)
?>
<div class="card">
		 	<p>
		 		festival name:
		 		<?= htmlspecialchars($festival["festival_name"]) ?>
		 	</p>
		 	<p>
		 		days:
		 		<?= htmlspecialchars($festival["days"]) ?>
		 	</p>
		 	<p>
		 		City name:
		 		<?= htmlspecialchars($festival["city_name"]) ?>
		 	</p>