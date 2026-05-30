<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
$mysqli = new mysqli("localhost","2406988","3e704b","db2406988");
if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();

}

if ($_SERVER['REQUEST_METHOD']==='POST'){
	$lat = $_POST['lat'];
	$lon = $_POST['lon'];

}

$to_get = "SELECT * FROM weather_table WHERE latitude BETWEEN ($lat - 0.0050) AND ($lat + 0.0050) AND longitude BETWEEN ($lon - 0.0050) AND ($lon + 0.0050) AND time_added >= NOW() - INTERVAL 1 MINUTE ORDER BY time_added DESC LIMIT 1";//CHANGE INTERVAL IF NEEDED 1 OF 2


$got_this = $mysqli->query($to_get);

if ($got_this->num_rows>0){
	while ($row=$got_this->fetch_assoc()){

		header('Content-Type: application/json; charset=UTF-8');
		$json = json_encode($row);
		
		echo ($json);
		break;
	}
}else{
	include ('sender_g.php');
	$to_insert = "INSERT INTO weather_table (city_name, description, temperature, icon, latitude, longitude) VALUES ('" . $json['name'] . "', '" . $json['weather'][0]['description'] . "', '" . $json['main']['temp'] . "', '" . $json['weather'][0]['icon'] . "', '" . $json['coord']['lat'] . "', '" . $json['coord']['lon'] . "')";
	if ($mysqli->query($to_insert)) {
		$to_get = "SELECT * FROM weather_table WHERE latitude BETWEEN ($lat - 0.0050) AND ($lat + 0.0050) AND longitude BETWEEN ($lon - 0.0050) AND ($lon + 0.0050) AND time_added >= NOW() - INTERVAL 1 MINUTE ORDER BY time_added DESC LIMIT 1";//CHANGE INTERVAL IF NEEDED 2 OF 2
		$got_this=$mysqli->query($to_get);
		$row=$got_this->fetch_assoc();
		header('Content-Type: application/json; charset=UTF-8');

		$json=json_encode($row);
		echo ($json);

	} else {
		echo "Error: " . $mysqli->error . "<br>";
	}
	
	
}

$mysqli->close();
#echo("we got here finally<br>");
?>