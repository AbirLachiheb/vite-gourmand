<?php

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= $title ?? 'Vite & Gourmand'; ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    <?php require_once 'navbar.php'; ?>

    <!-- BOUTON RETOUR -->

    <?php
    $uri = $_SERVER['REQUEST_URI'];

    if (
        $uri !== '/vite-gourmand/public/' &&
        $uri !== '/vite-gourmand/public'
    ):
    ?>

        <div class="container mt-4">

            <a
                href="javascript:history.back()"
                class="btn btn-outline-dark btn-sm"
            >

                ← Retour

            </a>

        </div>

    <?php endif; ?>

    <!-- CONTENU -->

    <main class="container mt-4 flex-grow-1">

        <?= $content; ?>

    </main>

    <!-- FOOTER -->

    <?php require_once 'footer.php'; ?>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>

</body>

</html>