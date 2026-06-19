<?php

$target = "C:/xampp/htdocs/enam/uploads/" . basename($_FILES["image"]["name"]);
move_uploaded_file($_FILES["image"]["tmp_name"], $target);

$command = "python C:/xampp/htdocs/enam/ai_project/predict.py " . $target . " 2>&1";

$output = shell_exec($command);

echo "<h2>Detected Grade :</h2>";

echo "<pre>".$output."</pre>";

?>