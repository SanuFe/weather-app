<?php

$link ='https://api.openweathermap.org/data/2.5/weather?lat='.$lat.'&lon='.$lon.'&appid=df87c59e3d2acbca5cbb6c562189ad34&units=metric';
$response=file_get_contents($link);

if ($response===false){
	echo "error";
}else{
	$json=json_decode($response, true);

}
	
?>