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
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Immobiliare V.P.V</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBarAdmin(); ?>
            <!-- FINE NAVBAR -->

            <!-- INIZIO BOTTONI GESTIONE TABELLA -->
            <div class="container text-end mb-2">
                <a class="btn btn-outline-primary" href="immobile.php?scelta=listaImmobile" role="button">Lista Immobili</a>
                <a class="btn btn-outline-primary" href="immobile.php?scelta=formNuovoImmobile" role="button">Nuovo Immobile</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Immobili</h1></div>
            <?php
                // tipologie che si possono scegliere nel form
                $tipologie = array("Appartamento", "Bilocale", "Trilocale", "Attico", "Villa singola", "Villetta a schiera", "Ufficio", "Negozio");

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
                                    <th scope="col" class="text-end">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <td class="d-none d-md-table-cell">'.$record['IDimmobile'].'</td>
                                        <td>'.htmlspecialchars($record['tipologia']).'</td>
                                        <td>'.htmlspecialchars($record['indirizzo']).'</td>
                                        <td class="d-none d-md-table-cell">'.htmlspecialchars($record['nomeCitta']).'</td>
                                        <td class="d-none d-md-table-cell">'.$record['metratura'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['numero_locali'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['piano'].'</td>
                                        <td class="text-end">
                                            <a class="btn btn-outline-primary btn-sm mb-1" href="immobile.php?scelta=formModificaImmobile&idImmobile='.$record['IDimmobile'].'">Modifica</a>
                                            <a class="btn btn-outline-danger btn-sm mb-1" href="immobile.php?scelta=confermaCancellaImmobile&idImmobile='.$record['IDimmobile'].'">Elimina</a>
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
                        // stesso form per i due casi: vuoto se è nuovo, già compilato se è una modifica
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $record = array("IDimmobile" => 0, "tipologia" => "", "indirizzo" => "", "metratura" => "", "numero_locali" => "", "piano" => "", "IDcitta" => 0);
                        $titolo = "Nuovo Immobile";
                        $prossimaScelta = "inserisciNuovoImmobile";
                        if($sc == "formModificaImmobile"){
                            $idImmobile = (int)$_REQUEST['idImmobile'];
                            $stmt = $db->prepare("SELECT * FROM IMMOBILI WHERE IDimmobile=?");
                            $stmt->bind_param("i", $idImmobile);
                            $stmt->execute();
                            $record = $stmt->get_result()->fetch_assoc();
                            $titolo = "Modifica Immobile";
                            $prossimaScelta = "modificaImmobile";
                        }
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Immobile non trovato!</h4></div>');
                            $db->close();
                            break;
                        }
                        ?>
                        <h2><?php echo($titolo); ?></h2>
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
                                        <select class="form-select" id="inputIdCitta" name="inputIdCitta" required>
                                            <option value="">Scegli la città</option>
                                            <?php
                                                $rs = $db->query("SELECT IDcitta, nome FROM CITTA ORDER BY nome");
                                                while($citta = $rs->fetch_assoc()){
                                                    if($citta['IDcitta'] == $record['IDcitta']) $sel = "selected"; else $sel = "";
                                                    echo('<option value="'.$citta['IDcitta'].'" '.$sel.'>'.htmlspecialchars($citta['nome']).'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="inputIndirizzo" class="form-label">Indirizzo</label>
                                        <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo" maxlength="50" placeholder="es. Via Roma 14" value="<?php echo(htmlspecialchars($record['indirizzo'])); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputMetratura" class="form-label">Metratura (m²)</label>
                                        <input type="number" class="form-control" id="inputMetratura" name="inputMetratura" min="1" value="<?php echo(htmlspecialchars($record['metratura'])); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputNumeroLocali" class="form-label">Numero Locali</label>
                                        <input type="number" class="form-control" id="inputNumeroLocali" name="inputNumeroLocali" min="1" value="<?php echo(htmlspecialchars($record['numero_locali'])); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputPiano" class="form-label">Piano (0 = terra)</label>
                                        <input type="number" class="form-control" id="inputPiano" name="inputPiano" min="-5" max="100" value="<?php echo(htmlspecialchars($record['piano'])); ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="<?php echo($prossimaScelta); ?>">
                                    <input type="hidden" name="idImmobile" value="<?php echo($record['IDimmobile']); ?>">
                                    <button type="submit" class="btn btn-primary">Salva</button>
                                    <a class="btn btn-outline-primary" href="immobile.php?scelta=listaImmobile" role="button">Annulla</a>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }

                    case "inserisciNuovoImmobile":
                    case "modificaImmobile":{
                        // recupero i dati inseriti nel form (trim toglie gli spazi prima e dopo)
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $tipologia = $_REQUEST['inputTipologia'];
                        $idCitta = (int)$_REQUEST['inputIdCitta'];
                        $indirizzo = trim($_REQUEST['inputIndirizzo']);
                        $metratura = (int)$_REQUEST['inputMetratura'];
                        $numeroLocali = (int)$_REQUEST['inputNumeroLocali'];
                        $piano = $_REQUEST['inputPiano'];

                        // controllo i dati: se $errore resta vuoto posso salvare
                        $errore = "";
                        if(!in_array($tipologia, $tipologie)) $errore = "Tipologia non valida";
                        else if($idCitta < 1) $errore = "Scegli la città";
                        else if($indirizzo == '' || mb_strlen($indirizzo) > 50) $errore = "L'indirizzo è obbligatorio, massimo 50 caratteri";
                        else if($metratura < 1 || $metratura > 100000 || $numeroLocali < 1 || $numeroLocali > 1000) $errore = "Metratura e numero locali devono essere maggiori di 0";
                        else if(!is_numeric($piano) || $piano < -5 || $piano > 100) $errore = "Il piano deve essere un numero tra -5 e 100";

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        if($errore == ""){
                            if($sc == "inserisciNuovoImmobile"){
                                $stmt = $db->prepare("INSERT INTO IMMOBILI(tipologia, indirizzo, metratura, numero_locali, piano, IDcitta) VALUES(?,?,?,?,?,?)");
                                $stmt->bind_param("ssiiii", $tipologia, $indirizzo, $metratura, $numeroLocali, $piano, $idCitta);
                            }
                            else{
                                $stmt = $db->prepare("UPDATE IMMOBILI SET tipologia=?, indirizzo=?, metratura=?, numero_locali=?, piano=?, IDcitta=? WHERE IDimmobile=?");
                                $stmt->bind_param("ssiiiii", $tipologia, $indirizzo, $metratura, $numeroLocali, $piano, $idCitta, $idImmobile);
                            }
                            if(!$stmt->execute()){
                                $errore = "ERRORE in salvataggio";
                            }
                        }

                        if($errore == "")
                            echo('<div class="alert alert-success text-center"><h3>Immobile salvato correttamente</h3></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>'.$errore.'</h3>
                                <button type="button" class="btn btn-outline-primary" onclick="history.back()">Torna al form</button></div>');
                        $db->close();
                        break;
                    }

                    case "confermaCancellaImmobile":{
                        // chiedo conferma prima di cancellare
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $stmt = $db->prepare("SELECT tipologia, indirizzo FROM IMMOBILI WHERE IDimmobile=?");
                        $stmt->bind_param("i", $idImmobile);
                        $stmt->execute();
                        $record = $stmt->get_result()->fetch_assoc();
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Immobile non trovato!</h4></div>');
                        }
                        else{
                            echo('<form action="immobile.php" method="post" class="text-center">
                                <h4>Vuoi eliminare '.htmlspecialchars($record['tipologia'].', '.$record['indirizzo']).'?</h4>
                                <p>Verranno eliminate anche le sue quote di proprietà.</p>
                                <input type="hidden" name="scelta" value="cancellaImmobile">
                                <input type="hidden" name="idImmobile" value="'.$idImmobile.'">
                                <button type="submit" class="btn btn-danger">Elimina</button>
                                <a class="btn btn-outline-primary" href="immobile.php?scelta=listaImmobile" role="button">Annulla</a>
                            </form>');
                        }
                        $db->close();
                        break;
                    }

                    case "cancellaImmobile":{
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        // prima cancello le quote: la chiave esterna non permette di cancellare un immobile ancora collegato
                        $stmt = $db->prepare("DELETE FROM PROPRIETA WHERE IDimmobile=?");
                        $stmt->bind_param("i", $idImmobile);
                        $stmt->execute();

                        $sql = "DELETE FROM IMMOBILI WHERE IDimmobile=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idImmobile);
                        $stmt->execute();

                        // affected_rows: numero di righe cancellate
                        if($stmt->affected_rows == 1)
                            echo('<div class="alert alert-success text-center"><h3>Immobile cancellato</h3></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione</h3></div>');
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
