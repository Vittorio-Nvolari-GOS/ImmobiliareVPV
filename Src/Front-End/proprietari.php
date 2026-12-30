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

            <!-- INIZIO PAGINA DINAMICA
                - Telefono e codice fiscale sono dati personali: nel front-end non vengono mostrati
            -->
            <div class="alert alert-primary"><h1>Proprietari</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaProprietari":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT IDproprietario, nome, cognome FROM PROPRIETARI ORDER BY cognome";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Proprietari presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">Proprietario</th>
                                    <th scope="col">Immobili</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.htmlspecialchars($record['cognome']).' '.htmlspecialchars($record['nome']).'</th>
                                        <td>');
                                    // per ogni proprietario cerco i suoi immobili
                                    $sql = "SELECT i.IDimmobile, i.tipologia, i.indirizzo, c.nome AS nomeCitta, pr.percentuale
                                            FROM PROPRIETA AS pr, IMMOBILI AS i, CITTA AS c
                                            WHERE pr.IDimmobile = i.IDimmobile
                                                AND i.IDcitta = c.IDcitta
                                                AND pr.IDproprietario = ".$record['IDproprietario'];
                                    $rsImmobili = $db->query($sql);
                                    if($rsImmobili->num_rows == 0) echo('Nessun immobile');
                                    while($immobile = $rsImmobili->fetch_assoc()){
                                        echo('<a href="immobili.php?scelta=dettaglioImmobile&idImmobile='.$immobile['IDimmobile'].'">'.htmlspecialchars($immobile['tipologia']).'</a>,
                                            '.htmlspecialchars($immobile['indirizzo']).', '.htmlspecialchars($immobile['nomeCitta']).': '.$immobile['percentuale'].'%<br>');
                                    }
                                    echo('</td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun proprietario presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                }
            ?>
            <!-- FINE PAGINA DINAMICA -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>