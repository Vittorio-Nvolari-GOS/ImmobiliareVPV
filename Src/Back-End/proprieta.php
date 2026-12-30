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
                <a class="btn btn-outline-primary" href="proprieta.php?scelta=listaProprieta" role="button">Lista Quote</a>
                <a class="btn btn-outline-primary" href="proprieta.php?scelta=formNuovaProprieta" role="button">Nuova Quota</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Quote di Proprietà</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaProprieta":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT pr.IDimmobile, pr.IDproprietario, pr.percentuale, i.tipologia, i.indirizzo, p.nome, p.cognome
                                FROM PROPRIETA AS pr, IMMOBILI AS i, PROPRIETARI AS p
                                WHERE pr.IDimmobile = i.IDimmobile
                                    AND pr.IDproprietario = p.IDproprietario
                                ORDER BY pr.IDimmobile";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            // sul telefono le colonne d-none d-md-table-cell spariscono e la quota si vede sotto il nome (d-md-none)
                            echo('<div class="table-responsive">
                            <table class="table table-striped">
                                <caption>Quote presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col" class="d-none d-md-table-cell">ID Immobile</th>
                                    <th scope="col">Immobile</th>
                                    <th scope="col" class="d-none d-md-table-cell">Indirizzo</th>
                                    <th scope="col">Proprietario</th>
                                    <th scope="col" class="d-none d-md-table-cell">Quota</th>
                                    <th scope="col" class="text-end">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <td class="d-none d-md-table-cell">'.$record['IDimmobile'].'</td>
                                        <td>'.htmlspecialchars($record['tipologia']).'</td>
                                        <td class="d-none d-md-table-cell">'.htmlspecialchars($record['indirizzo']).'</td>
                                        <td>'.htmlspecialchars($record['nome'].' '.$record['cognome']).'<div class="d-md-none">'.$record['percentuale'].'%</div></td>
                                        <td class="d-none d-md-table-cell">'.$record['percentuale'].'%</td>
                                        <td class="text-end">
                                            <a class="btn btn-outline-primary btn-sm mb-1" href="proprieta.php?scelta=formModificaProprieta&idImmobile='.$record['IDimmobile'].'&idProprietario='.$record['IDproprietario'].'">Modifica</a>
                                            <a class="btn btn-outline-danger btn-sm mb-1" href="proprieta.php?scelta=confermaCancellaProprieta&idImmobile='.$record['IDimmobile'].'&idProprietario='.$record['IDproprietario'].'">Elimina</a>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>
                            </div>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessuna quota presente!</h4></div>');  
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovaProprieta":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        ?>
                        <form action="proprieta.php" method="post">
                            <div class="row">
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputIdImmobile" class="form-label">Immobile</label>
                                        <select class="form-select" id="inputIdImmobile" name="inputIdImmobile">
                                            <?php
                                                $sql = "SELECT * FROM IMMOBILI";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['IDimmobile'].'">'.htmlspecialchars($record['tipologia']).' - '.htmlspecialchars($record['indirizzo']).'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputIdProprietario" class="form-label">Proprietario</label>
                                        <select class="form-select" id="inputIdProprietario" name="inputIdProprietario">
                                            <?php
                                                $sql = "SELECT * FROM PROPRIETARI";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['IDproprietario'].'">'.htmlspecialchars($record['nome'].' '.$record['cognome']).'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputPercentuale" class="form-label">Percentuale</label>
                                        <input type="text" class="form-control" id="inputPercentuale" name="inputPercentuale" placeholder="es. 50.00" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciNuovaProprieta">
                                    <button type="submit" class="btn btn-primary">Aggiungi</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "formModificaProprieta":{
                        // si modifica solo la percentuale: immobile e proprietario formano la chiave primaria
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $idProprietario = (int)$_REQUEST['idProprietario'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT pr.percentuale, i.tipologia, i.indirizzo, p.nome, p.cognome
                                FROM PROPRIETA AS pr, IMMOBILI AS i, PROPRIETARI AS p
                                WHERE pr.IDimmobile = i.IDimmobile
                                    AND pr.IDproprietario = p.IDproprietario
                                    AND pr.IDimmobile=? AND pr.IDproprietario=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ii", $idImmobile, $idProprietario);
                        $stmt->execute();
                        $record = $stmt->get_result()->fetch_assoc();
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Quota non trovata!</h4></div>');
                        }
                        else{
                            echo('<form action="proprieta.php" method="post" class="text-center">
                                <h4>'.htmlspecialchars($record['nome'].' '.$record['cognome'].', '.$record['tipologia'].' in '.$record['indirizzo']).'</h4>
                                <div class="mb-3">
                                    <label for="inputPercentuale" class="form-label">Percentuale</label>
                                    <input type="text" class="form-control" id="inputPercentuale" name="inputPercentuale" value="'.$record['percentuale'].'" required>
                                </div>
                                <input type="hidden" name="scelta" value="modificaProprieta">
                                <input type="hidden" name="inputIdImmobile" value="'.$idImmobile.'">
                                <input type="hidden" name="inputIdProprietario" value="'.$idProprietario.'">
                                <button type="submit" class="btn btn-primary">Salva</button>
                                <a class="btn btn-outline-primary" href="proprieta.php?scelta=listaProprieta" role="button">Annulla</a>
                            </form>');
                        }
                        $db->close();
                        break;
                    }
                    case "inserisciNuovaProprieta":
                    case "modificaProprieta":{
                        $idImmobile = (int)$_REQUEST['inputIdImmobile'];
                        $idProprietario = (int)$_REQUEST['inputIdProprietario'];
                        $percentuale = str_replace(",", ".", trim($_REQUEST['inputPercentuale']));    // accetto anche 33,50
                        $errore = "";

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        if(!is_numeric($percentuale) || $percentuale < 0.01 || $percentuale > 100){
                            $errore = "La percentuale deve essere un numero tra 0.01 e 100";
                        }
                        else{
                            $percentuale = round($percentuale, 2);
                            // sommo le quote degli altri proprietari: insieme a questa non devono superare 100
                            $stmt = $db->prepare("SELECT SUM(percentuale) AS totale FROM PROPRIETA WHERE IDimmobile=? AND IDproprietario<>?");
                            $stmt->bind_param("ii", $idImmobile, $idProprietario);
                            $stmt->execute();
                            $record = $stmt->get_result()->fetch_assoc();
                            $libera = round(100 - (float)$record['totale'], 2);
                            if($percentuale > $libera) $errore = "Quota troppo alta: per questo immobile resta libero il ".$libera."%";
                        }

                        if($errore == ""){
                            if($sc == "inserisciNuovaProprieta") $sql = "INSERT INTO PROPRIETA(percentuale, IDimmobile, IDproprietario) VALUES(?,?,?)";
                            else $sql = "UPDATE PROPRIETA SET percentuale=? WHERE IDimmobile=? AND IDproprietario=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("dii", $percentuale, $idImmobile, $idProprietario);
                            if(!$stmt->execute()){
                                // 1062: errore di MySQL quando la chiave primaria è già presente
                                if($stmt->errno == 1062) $errore = "Questo proprietario ha già una quota dell'immobile: modifica quella";
                                else $errore = "ERRORE in salvataggio";
                            }
                        }

                        if($errore == "")
                            echo('<div class="alert alert-success text-center"><h3>Quota salvata correttamente</h3></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>'.$errore.'</h3>
                                <button type="button" class="btn btn-outline-primary" onclick="history.back()">Torna al form</button></div>');
                        $db->close();
                        break;
                    }
                    case "confermaCancellaProprieta":{
                        // chiedo conferma prima di cancellare
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $idProprietario = (int)$_REQUEST['idProprietario'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT pr.percentuale, i.tipologia, i.indirizzo, p.nome, p.cognome
                                FROM PROPRIETA AS pr, IMMOBILI AS i, PROPRIETARI AS p
                                WHERE pr.IDimmobile = i.IDimmobile
                                    AND pr.IDproprietario = p.IDproprietario
                                    AND pr.IDimmobile=? AND pr.IDproprietario=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ii", $idImmobile, $idProprietario);
                        $stmt->execute();
                        $record = $stmt->get_result()->fetch_assoc();
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Quota non trovata!</h4></div>');
                        }
                        else{
                            echo('<form action="proprieta.php" method="post" class="text-center">
                                <h4>Vuoi eliminare la quota di '.htmlspecialchars($record['nome'].' '.$record['cognome'].', '.$record['tipologia'].' in '.$record['indirizzo']).'?</h4>
                                <input type="hidden" name="scelta" value="cancellaProprieta">
                                <input type="hidden" name="idImmobile" value="'.$idImmobile.'">
                                <input type="hidden" name="idProprietario" value="'.$idProprietario.'">
                                <button type="submit" class="btn btn-danger">Elimina</button>
                                <a class="btn btn-outline-primary" href="proprieta.php?scelta=listaProprieta" role="button">Annulla</a>
                            </form>');
                        }
                        $db->close();
                        break;
                    }
                    case "cancellaProprieta":{
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $idProprietario = (int)$_REQUEST['idProprietario'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "DELETE FROM PROPRIETA WHERE IDimmobile=? AND IDproprietario=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ii", $idImmobile, $idProprietario);
                        $stmt->execute();

                        // affected_rows: numero di righe cancellate
                        if($stmt->affected_rows == 1)
                            echo('<div class="alert alert-success text-center"><h3>Quota cancellata</h3></div>');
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