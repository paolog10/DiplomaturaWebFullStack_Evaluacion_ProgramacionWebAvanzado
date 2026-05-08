<?php
    if($_POST){
        //declaro las variables
        $diaU2=$_POST['dia'];
        $mesU2=$_POST['mes'];
        $anioU2=$_POST['año'];

        date_default_timezone_set("America/Argentina/Cordoba");
        //**Usar (-) en vez de / para las fechas, hay errores si se usa // **//

        $fechaActual = date("d-m-Y", time()); //time(): dia actual
        //$fechaActual = strtotime(time());
        $fechaIngresada = date_create_from_format("d-m-Y","$diaU2-$mesU2-$anioU2")->format("d-m-Y"); 
        //$fechaIngresada = $diaU2."-".$mesU2."-".$anioU2;
        $diferenciaFechas = strtotime($fechaIngresada) - strtotime($fechaActual);
        $segXDia = 86400;
        
        if ($diferenciaFechas > 0) {
            //$diferenciaFechas = getdate($diferenciaFechas);
            $diferenciaFechas=intval($diferenciaFechas/$segXDia);

            echo "<h3>- Fecha actual de hoy: ".$fechaActual."</h3>";
            echo "<h3>- Fecha ingresada por el usuario: ".$fechaIngresada."</h3>";
            //echo "<h5>Dias restantes desde hoy a la fecha ingresada: ".$diferenciaFechas['mday']."</h5>";

            //Es más facil así que con el array getdate. muestro los días sin importar si me paso de año
            echo "<h4>- Dias restantes al evento, desde hoy a la fecha ingresada: ".$diferenciaFechas."</h4>";
            //echo "<h5>meses restantes desde hoy a la fecha ingresada: ".$diferenciaFechas['mon']."</h5>";
            //echo "<h5>Años restantes desde hoy a la fecha ingresada: ".$diferenciaFechas['year']."</h5>";
                
            //Si quiero saber de la fecha actual a la ingresada con uno o mas de un año de diferencia
            //echo "<h5>Dias del año restantes desde hoy a la fecha ingresada: ".$diferenciaFechas['yday']."</h5>";
    
        }
        else{
            echo "<h3>//**El evento culminó. La fecha ingresada es anterior o igual a la fecha actual de hoy**//</h3>";
        }

    }
    
?>