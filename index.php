<?php

// Declaro un array con los 6 lenguajes
$lenguajes = [
        "PHP" => [
                "year" => 1995,
                "descripcion" => "Desarrollo web en el servidor",
                "imagen" => "img/php.svg",
                "web" => "https://www.php.net"
        ],
        "Java" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones multiplataforma",
                "imagen" => "img/java.svg",
                "web" => "https://www.java.com"
        ],
        "Python" => [
                "year" => 1991,
                "descripcion" => "Inteligencia artificial y automatización",
                "imagen" => "img/python.svg",
                "web" => "https://www.python.org"
        ],
        "JavaScript" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones web interactivas",
                "imagen" => "img/javascript.svg",
                "web" => "https://developer.mozilla.org/es/docs/Web/JavaScript"
        ],
        "C" => [
                "year" => 1972,
                "descripcion" => "Programación de sistemas",
                "imagen" => "img/c.svg",
                "web" => "https://www.open-std.org/jtc1/sc22/wg14/"
        ],
        "Kotlin" => [
                "year" => 2011,
                "descripcion" => "Aplicaciones Android y multiplataforma",
                "imagen" => "img/kotlin.svg",
                "web" => "https://kotlinlang.org"
        ]
];

$html = "";

foreach ($lenguajes as $lenguaje => $datosLenguaje) {

    $html .= <<<HTML

    <div class="col-4">
        <div class="card h-100">

            <img src="{$datosLenguaje["imagen"]}"
                 alt="Logo de {$lenguaje}"
                 class="card-img-top w-25 mx-auto mt-3">

            <div class="card-body text-center d-flex flex-column">

                <h3 class="card-title">$lenguaje</h3>

                <p class="card-text text-secondary">
                    Año de aparición: {$datosLenguaje["year"]}
                </p>

                <p class="card-text">
                    {$datosLenguaje["descripcion"]}
                </p>

                <a href="{$datosLenguaje["web"]}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-primary mt-auto">
                    Página oficial
                </a>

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
    <title>Catálogo de lenguajes</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h1>Catálogo de lenguajes de programación</h1>

    <p>Tenemos 6 lenguajes en nuestro catálogo.</p>

    <hr>

    <div class="row g-3">

        <?= $html ?>

    </div>

</div>

</body>
</html>