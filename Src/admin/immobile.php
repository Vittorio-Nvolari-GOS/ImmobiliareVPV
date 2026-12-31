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

            <!-- INIZIO BOTTONI GESTIONE TABELLA -->
            <div class="container text-end mb-2">
                <a class="btn btn-outline-primary" href="immobile.php?scelta=listaImmobile" role="button">Lista Immobili</a>
                <a class="btn btn-outline-primary" href="immobile.php?scelta=formNuovoImmobile" role="button">Nuovo Immobile</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Immobili</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaImmobile":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT i.IDimmobile, i.tipologia, i.indirizzo, i.metratura, i.numero_locali, i.piano, c.nome AS nomeCitta
                                FROM IMMOBILI AS i, CITTA AS c
                                WHERE i.IDcitta = c.IDcitta
                                ORDER BY i.IDimmobile";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            // le colonne con d-none d-md-table-cell non si vedono sul telefono
                            echo('<div class="table-responsive">
                            <table class="table table-striped">
                                <caption>Immobili presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col" class="d-none d-md-table-cell">ID</th>
                                    <th scope="col">Tipologia</th>
                                    <th scope="col">Indirizzo</th>
                                    <th scope="col" class="d-none d-md-table-cell">Città</th>
                                    <th scope="col" class="d-none d-md-table-cell">Metratura</th>
                                    <th scope="col" class="d-none d-md-table-cell">Numero Locali</th>
                                    <th scope="col" class="d-none d-md-table-cell">Piano</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <td class="d-none d-md-table-cell">'.$record['IDimmobile'].'</td>
                                        <td>'.$record['tipologia'].'</td>
                                        <td>'.$record['indirizzo'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['nomeCitta'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['metratura'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['numero_locali'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['piano'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-sm" href="immobile.php?scelta=formModificaImmobile&idImmobile='.$record['IDimmobile'].'"><i class="bi bi-pencil-fill"></i></a>
                                            <a class="btn btn-outline-danger btn-sm" href="immobile.php?scelta=cancellaImmobile&idImmobile='.$record['IDimmobile'].'"><i class="bi bi-trash2-fill"></i></a>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>
                            </div>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun immobile presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovoImmobile":
                    case "formModificaImmobile":{
                        // stesso form per i due casi: vuoto se il record è nuovo, già compilato se lo modifico
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $record = array("IDimmobile"=>0, "tipologia"=>"", "indirizzo"=>"", "metratura"=>"", "numero_locali"=>"", "piano"=>"", "IDcitta"=>0);
                        if($sc == "formModificaImmobile"){
                            $sql = "SELECT * FROM IMMOBILI WHERE IDimmobile=".(int)$_REQUEST['idImmobile'];
                            $rs = $db->query($sql);
                            $record = $rs->fetch_assoc();
                        }
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Immobile non trovato!</h4></div>');
                            $db->close();
                            break;
                        }
                        $tipologie = array("Appartamento", "Bilocale", "Trilocale", "Attico", "Villa singola", "Villetta a schiera", "Ufficio", "Negozio");
                        ?>
                        <form action="immobile.php" method="post">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputTipologia" class="form-label">Tipologia</label>
                                        <select class="form-select" id="inputTipologia" name="inputTipologia">
                                            <?php
                                                foreach($tipologie as $t){
                                                    if($t == $record['tipologia']) $sel = "selected"; else $sel = "";
                                                    echo('<option value="'.$t.'" '.$sel.'>'.$t.'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputIdCitta" class="form-label">Città</label>
                                        <select class="form-select" id="inputIdCitta" name="inputIdCitta">
                                            <option value="0">Scegli la città</option>
                                            <?php
                                                $sql = "SELECT IDcitta, nome FROM CITTA ORDER BY nome";
                                                $rs = $db->query($sql);
                                                while($citta = $rs->fetch_assoc()){
                                                    if($citta['IDcitta'] == $record['IDcitta']) $sel = "selected"; else $sel = "";
                                                    echo('<option value="'.$citta['IDcitta'].'" '.$sel.'>'.$citta['nome'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="inputIndirizzo" class="form-label">Indirizzo</label>
                                        <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo" placeholder="es. Via Roma 14" value="<?php echo($record['indirizzo']); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputMetratura" class="form-label">Metratura (m²)</label>
                                        <input type="text" class="form-control" id="inputMetratura" name="inputMetratura" placeholder="es. 85" value="<?php echo($record['metratura']); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputNumeroLocali" class="form-label">Numero Locali</label>
                                        <input type="text" class="form-control" id="inputNumeroLocali" name="inputNumeroLocali" placeholder="es. 3" value="<?php echo($record['numero_locali']); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputPiano" class="form-label">Piano (0 = terra)</label>
                                        <input type="text" class="form-control" id="inputPiano" name="inputPiano" placeholder="es. 2" value="<?php echo($record['piano']); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- riga per i campi hidden e il bottone Submit -->
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="salvaImmobile">
                                    <input type="hidden" name="idImmobile" value="<?php echo($record['IDimmobile']); ?>">
                                    <button type="submit" class="btn btn-primary">Salva</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "salvaImmobile":{
                        $idImmobile = (int)$_REQUEST['idImmobile'];    // 0 se il record è nuovo
                        $tipologia = pulisci($_REQUEST['inputTipologia']);
                        $indirizzo = pulisci($_REQUEST['inputIndirizzo']);
                        $idCitta = (int)$_REQUEST['inputIdCitta'];
                        $metratura = (int)$_REQUEST['inputMetratura'];
                        $numeroLocali = (int)$_REQUEST['inputNumeroLocali'];
                        $piano = (int)$_REQUEST['inputPiano'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $errore = "";
                        if($idCitta == 0) $errore = "Scegli la città";
                        else if($indirizzo == "" || strlen($indirizzo) > 50) $errore = "L'indirizzo è obbligatorio, massimo 50 caratteri";
                        else if($metratura < 1 || $numeroLocali < 1) $errore = "Metratura e numero locali devono essere maggiori di 0";

                        if($errore != ""){
                            echo('<div class="alert alert-warning text-center"><h3>'.$errore.'</h3></div>');
                        }
                        else{
                            if($idImmobile == 0){
                                $sql = "INSERT INTO IMMOBILI(tipologia, indirizzo, metratura, numero_locali, piano, IDcitta) VALUES(?,?,?,?,?,?)";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("ssiiii", $tipologia, $indirizzo, $metratura, $numeroLocali, $piano, $idCitta);
                            }
                            else{
                                $sql = "UPDATE IMMOBILI SET tipologia=?, indirizzo=?, metratura=?, numero_locali=?, piano=?, IDcitta=? WHERE IDimmobile=?";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("ssiiiii", $tipologia, $indirizzo, $metratura, $numeroLocali, $piano, $idCitta, $idImmobile);
                            }
                            if($stmt->execute())
                                echo('<div class="alert alert-success text-center"><h3>Immobile salvato correttamente</h3></div>');
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in salvataggio</h3></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "cancellaImmobile":{
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        // se il record è ancora usato in PROPRIETA la chiave esterna non permette di cancellarlo
                        $sql = "SELECT COUNT(*) AS totale FROM PROPRIETA WHERE IDimmobile=".$idImmobile;
                        $rs = $db->query($sql);
                        $record = $rs->fetch_assoc();
                        if($record['totale'] > 0){
                            echo('<div class="alert alert-warning text-center"><h3>Non puoi cancellarlo: elimina prima le sue quote di proprietà</h3></div>');
                        }
                        else{
                            $sql = "DELETE FROM IMMOBILI WHERE IDimmobile=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("i", $idImmobile);
                            if($stmt->execute())
                                echo('<div class="alert alert-success text-center"><h3>Immobile cancellato</h3></div>');
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione</h3></div>');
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