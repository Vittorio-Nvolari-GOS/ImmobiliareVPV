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

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Immobili</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaImmobili":{
                        // filtri: ogni prima volta che si apre la pagina non ci sono
                        if(isset($_REQUEST['inputTipologia'])) $tipologia = $_REQUEST['inputTipologia']; else $tipologia = "";
                        if(isset($_REQUEST['inputIdCitta'])) $idCitta = (int)$_REQUEST['inputIdCitta']; else $idCitta = 0;
                        if(isset($_REQUEST['inputMetratura'])) $metratura = (int)$_REQUEST['inputMetratura']; else $metratura = 0;

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        ?>
                        <!-- INIZIO FORM DI RICERCA -->
                        <form action="immobili.php" method="get">
                            <div class="row">
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputTipologia" class="form-label">Tipologia</label>
                                        <select class="form-select" id="inputTipologia" name="inputTipologia">
                                            <option value="">Tutte</option>
                                            <?php
                                                // DISTINCT: ogni tipologia compare una volta sola
                                                $sql = "SELECT DISTINCT tipologia FROM IMMOBILI ORDER BY tipologia";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    if($record['tipologia'] == $tipologia) $sel = "selected"; else $sel = "";
                                                    echo('<option value="'.htmlspecialchars($record['tipologia']).'" '.$sel.'>'.htmlspecialchars($record['tipologia']).'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputIdCitta" class="form-label">Città</label>
                                        <select class="form-select" id="inputIdCitta" name="inputIdCitta">
                                            <option value="0">Tutte</option>
                                            <?php
                                                $sql = "SELECT IDcitta, nome FROM CITTA ORDER BY nome";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    if($record['IDcitta'] == $idCitta) $sel = "selected"; else $sel = "";
                                                    echo('<option value="'.$record['IDcitta'].'" '.$sel.'>'.htmlspecialchars($record['nome']).'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputMetratura" class="form-label">Metri quadri minimi</label>
                                        <input type="number" min="0" class="form-control" id="inputMetratura" name="inputMetratura" value="<?php echo($metratura); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- riga per campo hidden della scelta e bottoni -->
                                <div class="col text-center mb-3">
                                    <input type="hidden" name="scelta" value="listaImmobili">
                                    <button type="submit" class="btn btn-primary">Cerca</button>
                                    <a class="btn btn-outline-primary" href="immobili.php?scelta=listaImmobili" role="button">Azzera</a>
                                </div>
                            </div>
                        </form>
                        <!-- FINE FORM DI RICERCA -->
                        <?php
                        // un filtro vuoto ('' o 0) = condizione sempre vera
                        $sql = "SELECT i.IDimmobile, i.tipologia, i.indirizzo, i.metratura, i.numero_locali, i.piano, c.nome AS nomeCitta, c.provincia
                                FROM IMMOBILI AS i, CITTA AS c
                                WHERE i.IDcitta = c.IDcitta
                                    AND (? = '' OR i.tipologia = ?)
                                    AND (? = 0 OR i.IDcitta = ?)
                                    AND i.metratura >= ?
                                ORDER BY c.nome";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ssiii", $tipologia, $tipologia, $idCitta, $idCitta, $metratura);
                        $stmt->execute();
                        $rs = $stmt->get_result();  // con uno statement il resultSet si prende così

                        if($rs->num_rows > 0){
                            echo('<div class="table-responsive">
                            <table class="table table-striped">
                                <caption>Immobili trovati: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">Tipologia</th>
                                    <th scope="col">Indirizzo</th>
                                    <th scope="col">m²</th>
                                    <th scope="col" class="d-none d-md-table-cell">Locali</th>
                                    <th scope="col" class="d-none d-md-table-cell">Piano</th>
                                    <th scope="col" class="text-center">Dettagli</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                // le colonne con d-none d-md-table-cell non si vedono sul telefono
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.htmlspecialchars($record['tipologia']).'</th>
                                        <td>'.htmlspecialchars($record['indirizzo']).'<br>'.htmlspecialchars($record['nomeCitta']).' ('.htmlspecialchars($record['provincia']).')</td>
                                        <td>'.$record['metratura'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['numero_locali'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['piano'].'</td>
                                        <td class="text-center"><a class="btn btn-outline-primary" href="immobili.php?scelta=dettaglioImmobile&idImmobile='.$record['IDimmobile'].'" aria-label="Vedi dettagli"><i class="bi bi-search"></i></a></td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>
                            </div>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun immobile trovato!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "dettaglioImmobile":{
                        if(isset($_REQUEST['idImmobile'])) $idImmobile = (int)$_REQUEST['idImmobile']; else $idImmobile = 0;

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT i.tipologia, i.indirizzo, i.metratura, i.numero_locali, i.piano, c.nome AS nomeCitta, c.provincia, c.regione
                                FROM IMMOBILI AS i, CITTA AS c
                                WHERE i.IDcitta = c.IDcitta
                                    AND i.IDimmobile = ?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idImmobile);
                        $stmt->execute();
                        $rs = $stmt->get_result();

                        if($rs->num_rows > 0){
                            $record = $rs->fetch_assoc();
                            // il piano 0 lo mostro come "Terra"
                            if($record['piano'] == 0) $piano = "Terra"; else $piano = $record['piano'];
                            echo('<h2>'.htmlspecialchars($record['tipologia']).'</h2>
                            <table class="table table-striped">
                                <tbody>
                                    <tr><th scope="row">Indirizzo</th><td>'.htmlspecialchars($record['indirizzo']).'
                                        <a href="https://www.google.com/maps/search/?api=1&query='.
                                            urlencode($record['indirizzo']).'%20'.
                                            urlencode($record['nomeCitta']).'%20'.
                                            urlencode($record['provincia']).'" target="new" aria-label="Apri in Google Maps">
                                                <i class="bi bi-pin-map-fill"></i>
                                        </a></td></tr>
                                    <tr><th scope="row">Città</th><td>'.htmlspecialchars($record['nomeCitta']).' ('.htmlspecialchars($record['provincia']).', '.htmlspecialchars($record['regione']).')</td></tr>
                                    <tr><th scope="row">Metratura</th><td>'.$record['metratura'].' m²</td></tr>
                                    <tr><th scope="row">Numero locali</th><td>'.$record['numero_locali'].'</td></tr>
                                    <tr><th scope="row">Piano</th><td>'.$piano.'</td></tr>
                                </tbody>
                            </table>');

                            // seconda query: i proprietari di questo immobile, passando dalla tabella PROPRIETA
                            $sql = "SELECT p.nome, p.cognome, pr.percentuale
                                    FROM PROPRIETARI AS p, PROPRIETA AS pr
                                    WHERE pr.IDproprietario = p.IDproprietario
                                        AND pr.IDimmobile = ?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("i", $idImmobile);
                            $stmt->execute();
                            $rs = $stmt->get_result();

                            if($rs->num_rows > 0){
                                echo('<h2>Proprietari</h2>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                        <th scope="col">Nome</th>
                                        <th scope="col">Cognome</th>
                                        <th scope="col">Quota</th>
                                        </tr>
                                    </thead>
                                    <tbody>');
                                    while($record = $rs->fetch_assoc()){
                                        echo('<tr>
                                            <td>'.htmlspecialchars($record['nome']).'</td>
                                            <td>'.htmlspecialchars($record['cognome']).'</td>
                                            <td>'.$record['percentuale'].'%</td>
                                        </tr>');
                                    }
                                    echo('</tbody>
                                </table>');
                            }
                            else{
                                echo('<div class="alert alert-warning" role="alert"><h4>Nessun proprietario registrato!</h4></div>');
                            }
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Immobile non trovato!</h4></div>');
                        }
                        echo('<a class="btn btn-outline-primary" href="immobili.php?scelta=listaImmobili" role="button">Torna alla lista</a>');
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