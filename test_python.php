<?php

$output = shell_exec("python C:/xampp/htdocs/enam/ai_project/predict.py C:/xampp/htdocs/enam/uploads/rice.jpg 2>&1");

echo "<pre>$output</pre>";

?>