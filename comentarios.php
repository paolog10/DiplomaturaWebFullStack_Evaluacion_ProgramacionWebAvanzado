<?php
    if ($_POST) {

        date_default_timezone_set("America/Argentina/Cordoba");
        
        $nombreApellido=$_POST['nombreApellido'];
        $email=$_POST['mail'];
        $txt=$_POST['textarea'];
        $dia=date("d-m-Y");
        $hora=getdate(time());

        //$archivo=fopen('comentarios.txt', 'a+'); //si lo cambio a r+ me borra lo anterior
        $texto="<ul><li><strong>Nombre y apellido: </strong>".$nombreApellido."</br><strong> Email: </strong>".$email."</br><strong> Comentario: </strong>".$txt."</br><strong> Día: </strong>".$dia."<strong>- Horario: </strong>".$hora['hours'].":".$hora['minutes']."</li></ul>";
        //fwrite($archivo, $texto);
        //fclose($archivo);
        
        //echo "<h4>Comentarios</h4>";
        //echo $texto;
        //fclose($archivo);
        
        // //generamos la estructura para leer todos los comentarios
        // $nombre='comentarios.txt';
        // $f = fopen($nombre,"r") or die("Error al abrir el archivo: $nombre");
        // while (!feof($f)) { //mientras no se termine el fichero, procese
        //     echo fgetc($f);
        // }
        // fclose($f);
        
        $f = fopen("comentarios.txt", "c");  //cambio el metodo de "a+" a "c" porque busco todos los comentarios, si es que así existen y sólo para lectura.
        $anterior = file_get_contents("comentarios.txt"); //método para obtener el .txt en una cadena de string.
        $texto_final = $texto.$anterior; //ordeno la cadena.
        fputs($f, $texto_final);
        echo($texto_final);
        fclose($f);

    }

?>