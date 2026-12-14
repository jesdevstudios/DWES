<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha-Hora</title>
</head>
<body>
    <?php 
        echo date_default_timezone_get();
        echo "<br>";
        date_default_timezone_set("Europe/Madrid"); 
        echo "La fecha y hora actual ".date(' d-m-Y H:I:S');
       
        //CANARIAS
        date_default_timezone_set("Atlantic/Canary");
        echo "La fecha y hora actual ".date(' d-m-Y H:I:S');

        //tiempo UNIX (desde 1 enero 1970 00:00 horas GMT)
        //mktime (hour,minute,second,month,day,year)
        $dia=mktime(0,0,11,16,26);
        echo "Hay ".date("1",$dia). " dias desde el 1 enero de 1970";
        echo "<br>";

        //time()
        //devuelve la hora actual como una marca en tiempo unix
        echo "Ahora son ;".time();
        echo "<br>";

        //formato para el timestop
        $t = time();
        $tiempoactual = date(' d-m-Y H:i:s ', $t);
        echo $tiempoactual;
        echo "<br>";
        ?>
</body>  
</html>