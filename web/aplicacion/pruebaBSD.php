<?php 
include_once(dirname(__FILE__) . "../../cabecera.php");
mysqli_report(MYSQLI_REPORT_OFF);


//controlador
$barra=[
    [
    "TEXTO"=> "inicio",
    "ENLACE"=>"/index.php",
    ],
    [
        "TEXTO"=> "cadenas",
        "ENLACE"=> "C:/Web/Practicas-Primeros/web/aplicacion/plantilla/cadenas.php"
    ],

];

//DATOS BASICOS

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");
$servidor="localhost:3307";
$basedatos="practicas-primero";

$bd=mysqli_connect($servidor,$usuario,$contrasenia,$basedatos);

if($bd->connect_errno)
    {
        paginaerror("No se ha podido conectar");
        exit;
    }
$bd->set_charset("utf8"); 

$consulta=mysqli_query($bd,"SELECT* from personas");

$fila=mysqli_fetch_assoc($consulta);

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION",$barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{}

//vista
function cuerpo()
{
?>
  
    
    <h1>Base de Datos</h1>

    <?php 
        // esto es un comentario

    ?>
<?php
}
