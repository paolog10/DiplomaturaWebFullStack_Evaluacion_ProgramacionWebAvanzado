<?php
    
    include("datos_conexion.php");
    require("clases/PHPMailer/class.phpmailer.php");
    require("clases/PHPMailer/class.smtp.php");

    $usuarioU8 = $_POST['usuario'];
    $claveU8 = $_POST['clave'];
    $emailU8 = $_POST['email'];

    $consultarClave = mysqli_query($datos_bd, "SELECT clave FROM clientes WHERE usuario = '$usuarioU8'");

    $datoClave = mysqli_fetch_assoc($consultarClave); //array

    $verificarClave = password_verify($claveU8, $datoClave['clave']);
    
    if ($verificarClave) {
        header("Location: unidad8.php?ok_verificacion");

    } else {
        header("Location: unidad8.php?error_verificacion");
    }

    // if (isset($_POST["nombre"]) && isset($_POST["apellido"]) && isset($_POST["email"]) && isset($_POST["usuario"])  && isset($_POST["clave"]) ) {
    // $nombreU8 = $_POST["nombre"];
    // $apellidoU8 = $_POST['apellido'];
    // $emailU8 = $_POST['email'];
    // $usuarioU8 = $_POST['usuario'];
    // $claveU8 = $_POST['clave'];
    // //$tel = $_POST["tel"];
    // //$email = $_POST["email"];
    // //$comentario = $_POST["comentario"];
    // $comhtml = nl2br($comentario);

    // $recipient = "paologamarra10@gmail.com"; // mi dirección de correo
    // $smtpServer = "smtp.gmail.com"; 
    // $smtpUserName = "paologamarra10@gmail.com";
    // $smtpPassword = "conyraseña1";

    // $mailer = new PHPMailer();
    // $mailer->isSMTP();
    // $mailer->SMTPAuth = TRUE;
    // $mailer->Port = 587;
    // $mailer->isHTML(true);

    // $mailer->Host = $smtpServer;
    // $mailer->Username = $smtpUserName;
    // $mailer->Password = $smtpPassword;

    // $mailer->From = $smtpUserName; //debería ser la dirección que se usa para remitir, no la del que hace el comentario, para evitar ser clasificado como SPAM y/o suplantación de identidad.
    // $mailer->FromName = $nomyap;
    // $mailer->addAddress($recipient);

    // $mailer->Subject = ">>> Comentario de ". $nombreU8 ." en UNIDAD 8 <<<";

    // $mailer->Body = '
    //     <html> 
    //     <body> 
    //     <h1>Nuevo comentario en <b>Unidad 8</b></h1>
    //     <ul>
    //     <li>Nombre: '.$nombreU8. '.</li>
    //     <li>Apellido: ' . $apellidoU8 . '.</li>
    //     <li>E-Mail: '.$email.'</li>
    //     <li>Teléfono: '.$tel.'</li>
    //     <li>Comentario: '.$comhtml.'</li>
    //     </ul>
    //     </body> 
    //     </html>';

    // $mailer->AltBody = $comentario.'\n\n';

    // $mailer->SMTPOptions = array(
    //     'ssl' => array(
    //         'verify_peer' => false,
    //         'verify_peer_name' => false,
    //         'allow_self_signed' => true
    //     )
    // );

    // $sentState = $mailer->Send(); 

    // if($sentState){
    //     //echo "<h1>Envío exitoso.</h1>";
    //     header("Location: ../unidad8.php?mailok");
    // } else {
    //     //echo "<h1>Envío falló.</h1>";
    //     header("Location: ../unidad8.php?mailfail");
    // }

// } else {
//     die ("Por favor use el formulario para ingresar los datos requeridos.");
// }
?>