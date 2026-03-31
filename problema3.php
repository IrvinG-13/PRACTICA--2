<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema3</title>
</head>
<body>



    <?php
        $xml = simplexml_load_file("NOMBREXML.xml");
        foreach( $xml->color as $color){
            echo "El nombre" . $color->nombre . "tiene el codigo hexa" . $color->codigoHexadecimal;
        }
    
    ?>
</body>
</html>