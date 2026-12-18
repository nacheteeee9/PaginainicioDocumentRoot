<?php


$raiz = $_SERVER['DOCUMENT_ROOT'];
$icono = ""; //(📄)(📁)(🖥️).
$color = ""; //success para dir, warning para fichero
$tipo = ""; //o Fichero o Directorio
$html = ""; //contedrá las tarjetas a visualizar

$ficheros = scandir($raiz);//el array


foreach ($ficheros as $fichero) {
    //Descarto ficheros que empiecen por punto.
    if ($fichero[0] == ".") {
        continue;
    }
    // si es dir con index is_dir()&& file_exits (index.php)
    // si es dir sin index is_dir()&& !file_exits (index.php)
    //Si es fichero con ext php is_file
    $link = "";
    $ref="";
    $dirBase = "$raiz/$fichero";

    switch (true) {
        case (is_dir("$dirBase") &&
                file_exists("$dirBase/index.php")):
            $color = "success";
            $icon = "🖥️";
            $tipo = "Aplicación de php";
            $link = "$dirBase/index.php";
            break;
        case (is_dir("$dirBase") &&
                !file_exists("$dirBase/index.php")):
            $color = "warning";
            $icon = "📁";
            $tipo = "Directorio";
            break;
        case file_exists("$dirBase") &&
                pathinfo($dirBase)["extension"] == "php":
            $color = "primary";
            $icon = "<img src='img/php.svg' alt='php'/>";
            $tipo = "Fichero PHP";
            $link = "/$fichero";
            break;
        default:
            continue 2;
    }

    if ($link != "")
        $ref = <<<HTML
                <a href="$link"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-$color mt-auto">
                    Ejecutar
                </a>"
HTML;

    $html .= <<<HTML
   <div class="col-4">
    <div class="card h-100 border-$color">
        <div class="card-body text-center d-flex flex-column">
            <div class="display-4">$icon</div>
            <h5 class="card-title">$fichero </h5>
            <p class="card-text text-secondary">
                $tipo
            </p>
                $ref
        </div>
    </div>
</div>
HTML;


}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Explorador de aplicaciones PHP</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

    <h1>Explorador de aplicaciones PHP</h1>

    <p>Directorio: /var/www/html</p>

    <hr>
    <div class="row g-3">
        <?= $html   ?>

    </div>
</div>
</body>
</html>
Enviar un mensaje a moduloservidor