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
                <a class="btn btn-outline-primary" href="citta.php?scelta=listaCitta" role="button">Lista Città</a>
                <a class="btn btn-outline-primary" href="citta.php?scelta=formNuovaCitta" role="button">Nuova Città</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Città</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaCitta":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM CITTA ORDER BY nome";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            // le colonne con d-none d-md-table-cell non si vedono sul telefono
                            echo('<div class="table-responsive">
                            <table class="table table-striped">
                                <caption>Città presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col" class="d-none d-md-table-cell">ID</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Provincia</th>
                                    <th scope="col" class="d-none d-md-table-cell">Regione</th>
                                    <th scope="col" class="text-end">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <td class="d-none d-md-table-cell">'.$record['IDcitta'].'</td>
                                        <td>'.htmlspecialchars($record['nome']).'</td>
                                        <td>'.htmlspecialchars($record['provincia']).'</td>
                                        <td class="d-none d-md-table-cell">'.htmlspecialchars($record['regione']).'</td>
                                        <td class="text-end">
                                            <a class="btn btn-outline-primary btn-sm mb-1" href="citta.php?scelta=formModificaCitta&idCitta='.$record['IDcitta'].'">Modifica</a>
                                            <a class="btn btn-outline-danger btn-sm mb-1" href="citta.php?scelta=confermaCancellaCitta&idCitta='.$record['IDcitta'].'">Elimina</a>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>
                            </div>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessuna città presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }

                    case "formNuovaCitta":
                    case "formModificaCitta":{
                        // stesso form per i due casi: vuoto se è nuovo, già compilato se è una modifica
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $record = array("IDcitta" => 0, "nome" => "", "provincia" => "", "regione" => "");
                        $titolo = "Nuova Città";
                        $prossimaScelta = "inserisciNuovaCitta";
                        if($sc == "formModificaCitta"){
                            $idCitta = (int)$_REQUEST['idCitta'];
                            $stmt = $db->prepare("SELECT * FROM CITTA WHERE IDcitta=?");
                            $stmt->bind_param("i", $idCitta);
                            $stmt->execute();
                            $record = $stmt->get_result()->fetch_assoc();
                            $titolo = "Modifica Città";
                            $prossimaScelta = "modificaCitta";
                        }
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Città non trovata!</h4></div>');
                            $db->close();
                            break;
                        }
                        ?>
                        <h2><?php echo($titolo); ?></h2>
                        <form action="citta.php" method="post">
                            <div class="row">
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" maxlength="40" placeholder="es. Ostiglia" value="<?php echo(htmlspecialchars($record['nome'])); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputProvincia" class="form-label">Provincia</label>
                                        <input type="text" class="form-control" id="inputProvincia" name="inputProvincia" maxlength="30" placeholder="es. Mantova" value="<?php echo(htmlspecialchars($record['provincia'])); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputRegione" class="form-label">Regione</label>
                                        <input type="text" class="form-control" id="inputRegione" name="inputRegione" maxlength="30" placeholder="es. Lombardia" value="<?php echo(htmlspecialchars($record['regione'])); ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="<?php echo($prossimaScelta); ?>">
                                    <input type="hidden" name="idCitta" value="<?php echo($record['IDcitta']); ?>">
                                    <button type="submit" class="btn btn-primary">Salva</button>
                                    <a class="btn btn-outline-primary" href="citta.php?scelta=listaCitta" role="button">Annulla</a>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }

                    case "inserisciNuovaCitta":
                    case "modificaCitta":{
                        // recupero i dati inseriti nel form (trim toglie gli spazi prima e dopo)
                        $idCitta = (int)$_REQUEST['idCitta'];
                        $nome = trim($_REQUEST['inputNome']);
                        $provincia = trim($_REQUEST['inputProvincia']);
                        $regione = trim($_REQUEST['inputRegione']);

                        // controllo i dati: se $errore resta vuoto posso salvare
                        $errore = "";
                        if($nome == '' || $provincia == '' || $regione == '') $errore = "Tutti i campi sono obbligatori";
                        else if(mb_strlen($nome) > 40 || mb_strlen($provincia) > 30 || mb_strlen($regione) > 30) $errore = "Testo troppo lungo";

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        if($errore == ""){
                            if($sc == "inserisciNuovaCitta"){
                                $stmt = $db->prepare("INSERT INTO CITTA(nome, provincia, regione) VALUES(?,?,?)");
                                $stmt->bind_param("sss", $nome, $provincia, $regione);
                            }
                            else{
                                $stmt = $db->prepare("UPDATE CITTA SET nome=?, provincia=?, regione=? WHERE IDcitta=?");
                                $stmt->bind_param("sssi", $nome, $provincia, $regione, $idCitta);
                            }
                            if(!$stmt->execute()){
                                $errore = "ERRORE in salvataggio";
                            }
                        }

                        if($errore == "")
                            echo('<div class="alert alert-success text-center"><h3>Città salvata correttamente</h3></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>'.$errore.'</h3>
                                <button type="button" class="btn btn-outline-primary" onclick="history.back()">Torna al form</button></div>');
                        $db->close();
                        break;
                    }

                    case "confermaCancellaCitta":{
                        // chiedo conferma prima di cancellare
                        $idCitta = (int)$_REQUEST['idCitta'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $stmt = $db->prepare("SELECT nome FROM CITTA WHERE IDcitta=?");
                        $stmt->bind_param("i", $idCitta);
                        $stmt->execute();
                        $record = $stmt->get_result()->fetch_assoc();
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Città non trovata!</h4></div>');
                        }
                        else{
                            echo('<form action="citta.php" method="post" class="text-center">
                                <h4>Vuoi eliminare '.htmlspecialchars($record['nome']).'?</h4>
                                <input type="hidden" name="scelta" value="cancellaCitta">
                                <input type="hidden" name="idCitta" value="'.$idCitta.'">
                                <button type="submit" class="btn btn-danger">Elimina</button>
                                <a class="btn btn-outline-primary" href="citta.php?scelta=listaCitta" role="button">Annulla</a>
                            </form>');
                        }
                        $db->close();
                        break;
                    }

                    case "cancellaCitta":{
                        $idCitta = (int)$_REQUEST['idCitta'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "DELETE FROM CITTA WHERE IDcitta=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idCitta);
                        $stmt->execute();

                        // affected_rows: numero di righe cancellate
                        if($stmt->affected_rows == 1)
                            echo('<div class="alert alert-success text-center"><h3>Città cancellata</h3></div>');
                        // 1451: errore di MySQL quando il record è ancora usato da una chiave esterna
                        else if($stmt->errno == 1451)
                            echo('<div class="alert alert-warning text-center"><h3>Non si può cancellare: ci sono immobili in questa città</h3></div>');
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