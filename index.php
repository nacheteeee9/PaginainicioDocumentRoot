<?php

$raiz = $_SERVER['DOCUMENT_ROOT'];
$ficheros = scandir($raiz);
$contador_directorios=0;
$contador_ficheros=0;
$icono ="";// (📄).(📁).
$color="";
$tipo="Directorio";//Fichero odirectorio
$html="";


foreach ($ficheros as $fichero) {
    if ($fichero[0] == ".") {
        continue;
    }
    if (is_dir("$raiz/$fichero")){
        $contador_directorios++;
        $icono="📁";
        $color="success";
    }else{
        $contador_ficheros++;
        $icono="📄";
        $color="warning";
    }

    $html.=<<<HTML
<div class="col-4">
    <div class="card h-100 border-$color">
        <div class="card-body text-center">

            <div class="display-4">$icono</div>

            <h5 class="card-title">$fichero</h5>

            <p class="card-text text-secondary">
                $tipo
            </p>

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
    <title>Explorador de ficheros</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

    <h1>Explorador de ficheros</h1>

    <p>Directorio: <?=$raiz?> </p>

    <div class="row g-3">

        <div class="col-6">
            <div class="card border-warning text-center">
                <div class="card-body">
                    <h2><?=$contador_directorios?></h2>
                    <p>Directorios</p>
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="card border-primary text-center">
                <div class="card-body">
                    <h2><?=$contador_ficheros?></h2>
                    <p>Ficheros</p>
                </div>
            </div>
        </div>

    </div>

    <hr>
    <div class="row g-3">
        <?=$html?>
    </div>
</div>
</body>
</html>