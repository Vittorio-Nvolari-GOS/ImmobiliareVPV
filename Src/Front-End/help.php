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

            <!-- INIZIO HELP -->
            <div class="alert alert-primary"><h1>Help</h1></div>
            <h3>Come cerco un immobile?</h3>
            <p>Apri <a href="immobili.php?scelta=listaImmobili">Immobili</a>, scegli tipologia, città o metri quadri minimi e premi "Cerca". Puoi usare anche un solo filtro. Con "Azzera" rivedi tutti gli immobili.</p>
            <h3>Come vedo i dettagli di un immobile?</h3>
            <p>Nella lista premi il bottone con la lente: trovi le caratteristiche, i proprietari con la loro quota e il link a Google Maps.</p>
            <h3>Come vedo gli immobili di un proprietario?</h3>
            <p>Apri <a href="proprietari.php?scelta=listaProprietari">Proprietari</a>: accanto a ogni nome ci sono i suoi immobili.</p>
            <!-- FINE HELP -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>