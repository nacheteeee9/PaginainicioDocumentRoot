
<?php

// Declaro un array con los 6 lenguajes
$lenguajes = [
        "PHP" => 1995,
        "Java" => 1995,
        "Python" => 1991,
        "JavaScript" => 1995,
        "C" => 1972,
        "Kotlin" => 2011
];

// Número de lenguajes
$numeroLenguajes = count($lenguajes);

// Variable donde guardaremos las tarjetas HTML
$html_tarjetas_lenguaje = "";

// Año actual
$year_actual = (int) date("Y");

// Recorremos el array
foreach ($lenguajes as $lenguaje => $year) {

    // Calculamos cuántos años han pasado
    $diff = $year_actual - $year;

    // Creamos una tarjeta
    $html_tarjetas_lenguaje .= <<<HTML
    <div class="col-4">
        <div class="card h-100">
            <div class="card-body text-center">

                <div class="display-6 text-primary">
                    &lt;/&gt;
                </div>

                <h3 class="card-title">
                    $lenguaje
                </h3>

                <p class="card-text text-secondary">
                    Año de aparición
                </p>

                <p class="fs-4 fw-bold">
                    $year
                </p>

                <p class="card-text text-secondary">
                    Hace $diff años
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

    <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
    >

    <title>Historia de los lenguajes</title>

    <!-- Bootstrap -->
    <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    >
</head>

<body class="bg-light">

<!-- Presentación de resultados -->

<div class="container mt-4">

    <h1>Historia de los lenguajes</h1>

    <p>
        Tenemos <?= $numeroLenguajes ?> lenguajes en nuestro catálogo.
    </p>

    <hr>

    <!--
        ROW:
        Aquí ponemos todas las tarjetas.

        COL-4:
        Cada tarjeta ocupa 4 de las 12 columnas de Bootstrap,
        por lo que caben 3 tarjetas por fila.
    -->

    <div class="row g-3">

        <?= $html_tarjetas_lenguaje ?>

    </div>

</div>

</body>

</html>
