<?php
/*Una "cookie" (galleta) es un pequeño fragmento de testo
que el servidor envia al navegador y este lo almacena
El navegador envia la cookie, de nuevo, al servidor,
con cada solicitud HTTP.
Por este motivo, se puede recuperar informacion posteriormente.
Las cookies son ideales para almacenar la información que se puede recuperar posteriormente:
    -Nombre de Usuario
    -Estado de inicio de sesión
    -Contenido del carrito de la compra
    -Preferencias de idioma
    -Seguimiento de la actividad del usuario
*/

//1. CREAR LA COOKIE
/*
    Funcion setcookie()
    setcookie(name, value, expire, path, domain, secure, httponly)
    Parametros:
        -Name (obligatorio): Es el nombre la cookie
        -Value (opcional): Valor de la cookie
        -Expire (opcional): Cuando caduca la cookie
        -Path (opcional):Ruta del servidor donde se encuentra la cookie
        -Domain (opcional): Dominio de la cookie
        -Secure (opcional): Si la cookie solo se puede transferir a traves de una conexión HTTPS segura
        -HTTPOnly (opcional): Si es true indica que solo puede acceder a ella a traves de HTTP

    
    NOTA:
    A la función setcookie() hay que llamarla antyes de que se envie cualquier
    resultado, ya que las cookies forman parte de esa cabecera HTTP.

*/


//2. RECUPERAR "COOKIE".
/*
La variable superglobal $_COOKIE nos permite recuperar el valor de una cookie.
*/

$cookiename = "username";
$cookievalue = "Pepe";

//1.Crear galleta
setcookie($cookiename, $cookievalue);

?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>
 </head>
 <body>
    <?php
    if (isset($_COOKIE[$cookiename])){
        echo "Cookies: ". $cookiename . "en el cliente <br>";
        echo "Valor: ". htmlspecialchars($_COOKIE[$cookiename]);
    }else{
        echo "Cookies: ". $cookiename . " no está en el cliente <br>";
    }
    
    ?>
 </body>
 </html>