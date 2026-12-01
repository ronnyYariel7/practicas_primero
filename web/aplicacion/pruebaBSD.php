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
$servidor=getenv("MYSQL_SERVIDOR");
$basedatos=getenv("MYSQL_DATABASE");

$bd=mysqli_connect($servidor,$usuario,$contrasenia,$basedatos);

if($bd->connect_errno)
    {
        paginaerror("No se ha podido conectar");
        exit;
    }
$bd->set_charset("utf8"); 

$consulta=mysqli_query($bd,"SELECT* from personas");

$fila=[];

while($fila=mysqli_fetch_assoc($consulta))
    {
        $fila["enlace"]="<a href=\abrir.php?id={$fila["id_persona"]}\>". 
        "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\">". 
        "</a>";

        $fila[]=$fila;
    
    }

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION",$barra);
cuerpo($fila);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{}

//vista
function cuerpo(array $f)
{
?>
  
  <br><br>
  <table>
        <thead>
            <tr>
                <th>nombre</th>
                <th>operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($f as $fila){
                echo "<tr>";
                echo "<td>{$fila["nombre"]}</td>";
                echo "<td>{$fila["enlace"]}</td>";
                echo "</tr>".PHP_EOL;
            }
            ?>
        </tbody>
  </table>
    
    <h1>Base de Datos</h1>

    <?php 
        // esto es un comentario

    ?>
<?php
}
