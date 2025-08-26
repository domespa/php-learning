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
    <link rel="stylesheet" href="css/index.css">
</head>
    <body>

        <h1>Il nostro parco auto</h1>

        <div class="container">

            <?php

                foreach($cars as $car) {
                    // Aggiungiamo una classe CSS basata sulla marca
                    $brandClass = strtolower($car->brand->name) . '-card';

                    echo "<div class='card-wrapper {$brandClass}-wrapper'>";
                    
                    // Modifichiamo temporaneamente la card per aggiungere la classe
                    $carInfo = $car->getCarInfo();
                    $carInfo = str_replace("class='car-card'", "class='car-card {$brandClass}'", $carInfo);
                    
                    echo $carInfo;
                    
                    echo "</div>"; 
                }
            ?>
            
        </div>
        
    </body>
</html>