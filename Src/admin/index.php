<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Immobiliare V.P.V</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Immobiliare V.P.V</p></h1>
            <?php scriviNavBarAdmin(); ?>    <!-- FUNZIONE PER NAVBAR -->

            <!-- INIZIO DASHBOARD: quanti record ci sono in ogni tabella -->
            <?php
                $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
            ?>
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="alert alert-success text-center" role="alert"><h3>Città</h3>
                    <?php
                        $sql = "SELECT COUNT(*) AS totale FROM CITTA";
                        $rs = $db->query($sql);
                        $row = $rs->fetch_assoc();
                        echo('<h1><p class="text-center text-primary fw-bold">'.$row['totale'].'</p></h1>');
                    ?>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="alert alert-success text-center" role="alert"><h3>Proprietari</h3>
                    <?php
                        $sql = "SELECT COUNT(*) AS totale FROM PROPRIETARI";
                        $rs = $db->query($sql);
                        $row = $rs->fetch_assoc();
                        echo('<h1><p class="text-center text-primary fw-bold">'.$row['totale'].'</p></h1>');
                    ?>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="alert alert-success text-center" role="alert"><h3>Immobili</h3>
                    <?php
                        $sql = "SELECT COUNT(*) AS totale FROM IMMOBILI";
                        $rs = $db->query($sql);
                        $row = $rs->fetch_assoc();
                        echo('<h1><p class="text-center text-primary fw-bold">'.$row['totale'].'</p></h1>');
                    ?>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="alert alert-success text-center" role="alert"><h3>Quote di Proprietà</h3>
                    <?php
                        $sql = "SELECT COUNT(*) AS totale FROM PROPRIETA";
                        $rs = $db->query($sql);
                        $row = $rs->fetch_assoc();
                        echo('<h1><p class="text-center text-primary fw-bold">'.$row['totale'].'</p></h1>');
                    ?>
                    </div>
                </div>
            </div>
            <?php
                $db->close();
            ?>
            <!-- FINE DASHBOARD -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>