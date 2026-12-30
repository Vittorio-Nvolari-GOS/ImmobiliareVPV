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
            <?php scriviNavBar(); ?>    <!-- FUNZIONE PER NAVBAR -->

            <!-- INIZIO BENVENUTO -->
            <div class="alert alert-primary">
                <h2>Trova l'immobile giusto per te</h2>
                <p>Appartamenti, ville e uffici: per ognuno vedi indirizzo, caratteristiche e proprietari.</p>
                <a class="btn btn-primary" href="immobili.php?scelta=listaImmobili" role="button">Vedi gli immobili</a>
            </div>
            <!-- FINE BENVENUTO -->

            <!-- INIZIO ULTIMI IMMOBILI -->
            <h2>Ultimi immobili inseriti</h2>
            <div class="row">
            <?php
                $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                // gli ultimi inseriti hanno l'ID più alto e tiene gli ultimi 3
                $sql = "SELECT i.IDimmobile, i.tipologia, i.indirizzo, i.metratura, c.nome AS nomeCitta
                        FROM IMMOBILI AS i, CITTA AS c
                        WHERE i.IDcitta = c.IDcitta
                        ORDER BY i.IDimmobile DESC
                        LIMIT 3";
                $rs = $db->query($sql);
                if($rs->num_rows == 0) echo('<div class="col"><div class="alert alert-warning" role="alert"><h4>Nessun immobile presente!</h4></div></div>');
                while($record = $rs->fetch_assoc()){
                    echo('<div class="col-12 col-md-4">
                        <div class="alert alert-success text-center" role="alert">
                            <h3>'.htmlspecialchars($record['tipologia']).'</h3>
                            <p>'.htmlspecialchars($record['indirizzo']).'<br>'.htmlspecialchars($record['nomeCitta']).'<br>'.$record['metratura'].' m²</p>
                            <a class="btn btn-outline-success" href="immobili.php?scelta=dettaglioImmobile&idImmobile='.$record['IDimmobile'].'" role="button">Vedi dettagli</a>
                        </div>
                    </div>');
                }
                $db->close();
            ?>
            </div>
            <!-- FINE ULTIMI IMMOBILI -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>