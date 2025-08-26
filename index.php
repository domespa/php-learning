<?php

// IMPORTIAMO IL DB
require_once "db.php";
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parco Auto</title>
</head>
<body>

    <h1>Il nostro parco auto</h1>

    <?php

        foreach($cars as $car) {
            echo $car->getCarInfo();
        }


    ?>
    
</body>
</html>