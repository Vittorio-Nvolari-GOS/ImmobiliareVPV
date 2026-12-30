<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Immobiliare V.P.V</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Immobiliare V.P.V</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBar(); ?>
            <!-- FINE NAVBAR -->

            <!-- INIZIO CONTATTI (dati di esempio, da sostituire) -->
            <div class="alert alert-primary"><h1>Contatti</h1></div>
            <p><i class="bi bi-geo-alt-fill"></i> Via di Esempio 1, Ostiglia (Mantova)</p>
            <p><i class="bi bi-telephone-fill"></i> 000 0000000</p>
            <p><i class="bi bi-envelope-fill"></i> info@example.com</p>
            <p><i class="bi bi-clock-fill"></i> Dal lunedì al venerdì, 9:00-12:30 e 15:00-18:30</p>
            <!-- FINE CONTATTI -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>