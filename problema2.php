<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema2</title>
</head>
<body>
    <?php
        $equipo = array("portero" => "Cechc", "defensa" => "Terry", "mediocampo" => "Lampard", "delantero" => "Torres");
        foreach($equipo as $posicion => $jugador){
            echo "El". $posicion . "es" . $jugador;
        }
    ?>
</body>
</html>