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
                <a class="btn btn-outline-primary" href="proprietario.php?scelta=listaProprietario" role="button">Lista Proprietari</a>
                <a class="btn btn-outline-primary" href="proprietario.php?scelta=formNuovoProprietario" role="button">Nuovo Proprietario</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Proprietari</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaProprietario":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM PROPRIETARI ORDER BY cognome, nome";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            // le colonne con d-none d-md-table-cell non si vedono sul telefono
                            echo('<div class="table-responsive">
                            <table class="table table-striped">
                                <caption>Proprietari presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col" class="d-none d-md-table-cell">ID</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Cognome</th>
                                    <th scope="col" class="d-none d-md-table-cell">Telefono</th>
                                    <th scope="col" class="d-none d-md-table-cell">Codice Fiscale</th>
                                    <th scope="col" class="text-end">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <td class="d-none d-md-table-cell">'.$record['IDproprietario'].'</td>
                                        <td>'.htmlspecialchars($record['nome']).'</td>
                                        <td>'.htmlspecialchars($record['cognome']).'</td>
                                        <td class="d-none d-md-table-cell">'.htmlspecialchars($record['telefono']).'</td>
                                        <td class="d-none d-md-table-cell">'.htmlspecialchars($record['codice_fiscale']).'</td>
                                        <td class="text-end">
                                            <a class="btn btn-outline-primary btn-sm mb-1" href="proprietario.php?scelta=formModificaProprietario&idProprietario='.$record['IDproprietario'].'">Modifica</a>
                                            <a class="btn btn-outline-danger btn-sm mb-1" href="proprietario.php?scelta=confermaCancellaProprietario&idProprietario='.$record['IDproprietario'].'">Elimina</a>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>
                            </div>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun proprietario presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }

                    case "formNuovoProprietario":
                    case "formModificaProprietario":{
                        // stesso form per i due casi: vuoto se è nuovo, già compilato se è una modifica
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $record = array("IDproprietario" => 0, "nome" => "", "cognome" => "", "telefono" => "", "codice_fiscale" => "");
                        $titolo = "Nuovo Proprietario";
                        $prossimaScelta = "inserisciNuovoProprietario";
                        if($sc == "formModificaProprietario"){
                            $idProprietario = (int)$_REQUEST['idProprietario'];
                            $stmt = $db->prepare("SELECT * FROM PROPRIETARI WHERE IDproprietario=?");
                            $stmt->bind_param("i", $idProprietario);
                            $stmt->execute();
                            $record = $stmt->get_result()->fetch_assoc();
                            $titolo = "Modifica Proprietario";
                            $prossimaScelta = "modificaProprietario";
                        }
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Proprietario non trovato!</h4></div>');
                            $db->close();
                            break;
                        }
                        ?>
                        <h2><?php echo($titolo); ?></h2>
                        <form action="proprietario.php" method="post">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" maxlength="30" value="<?php echo(htmlspecialchars($record['nome'])); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputCognome" class="form-label">Cognome</label>
                                        <input type="text" class="form-control" id="inputCognome" name="inputCognome" maxlength="30" value="<?php echo(htmlspecialchars($record['cognome'])); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputTelefono" class="form-label">Telefono (solo cifre)</label>
                                        <input type="tel" class="form-control" id="inputTelefono" name="inputTelefono" maxlength="10" placeholder="es. 3331234567" value="<?php echo(htmlspecialchars($record['telefono'])); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputCodiceFiscale" class="form-label">Codice Fiscale</label>
                                        <input type="text" class="form-control" id="inputCodiceFiscale" name="inputCodiceFiscale" maxlength="16" value="<?php echo(htmlspecialchars($record['codice_fiscale'])); ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="<?php echo($prossimaScelta); ?>">
                                    <input type="hidden" name="idProprietario" value="<?php echo($record['IDproprietario']); ?>">
                                    <button type="submit" class="btn btn-primary">Salva</button>
                                    <a class="btn btn-outline-primary" href="proprietario.php?scelta=listaProprietario" role="button">Annulla</a>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }

                    case "inserisciNuovoProprietario":
                    case "modificaProprietario":{
                        // recupero i dati inseriti nel form (trim toglie gli spazi prima e dopo)
                        $idProprietario = (int)$_REQUEST['idProprietario'];
                        $nome = trim($_REQUEST['inputNome']);
                        $cognome = trim($_REQUEST['inputCognome']);
                        $telefono = trim($_REQUEST['inputTelefono']);
                        $codiceFiscale = strtoupper(trim($_REQUEST['inputCodiceFiscale']));    // sempre in maiuscolo

                        // controllo i dati: se $errore resta vuoto posso salvare
                        $errore = "";
                        // preg_match controlla la forma del testo: quali caratteri e quanti
                        if($nome == '' || $cognome == '') $errore = "Nome e cognome sono obbligatori";
                        else if(mb_strlen($nome) > 30 || mb_strlen($cognome) > 30) $errore = "Nome o cognome troppo lungo";
                        else if(!preg_match('/^[0-9]{9,10}$/', $telefono)) $errore = "Il telefono deve avere 9 o 10 cifre, senza spazi";
                        else if(!preg_match('/^[A-Z0-9]{16}$/', $codiceFiscale)) $errore = "Il codice fiscale deve avere 16 lettere o numeri";

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        if($errore == ""){
                            if($sc == "inserisciNuovoProprietario"){
                                $stmt = $db->prepare("INSERT INTO PROPRIETARI(nome, cognome, telefono, codice_fiscale) VALUES(?,?,?,?)");
                                $stmt->bind_param("ssss", $nome, $cognome, $telefono, $codiceFiscale);
                            }
                            else{
                                $stmt = $db->prepare("UPDATE PROPRIETARI SET nome=?, cognome=?, telefono=?, codice_fiscale=? WHERE IDproprietario=?");
                                $stmt->bind_param("ssssi", $nome, $cognome, $telefono, $codiceFiscale, $idProprietario);
                            }
                            if(!$stmt->execute()){
                                // 1062: errore di MySQL quando un campo unique è già presente
                                if($stmt->errno == 1062) $errore = "Telefono o codice fiscale già presente";
                                else $errore = "ERRORE in salvataggio";
                            }
                        }

                        if($errore == "")
                            echo('<div class="alert alert-success text-center"><h3>Proprietario salvato correttamente</h3></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>'.$errore.'</h3>
                                <button type="button" class="btn btn-outline-primary" onclick="history.back()">Torna al form</button></div>');
                        $db->close();
                        break;
                    }

                    case "confermaCancellaProprietario":{
                        // chiedo conferma prima di cancellare
                        $idProprietario = (int)$_REQUEST['idProprietario'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $stmt = $db->prepare("SELECT nome, cognome FROM PROPRIETARI WHERE IDproprietario=?");
                        $stmt->bind_param("i", $idProprietario);
                        $stmt->execute();
                        $record = $stmt->get_result()->fetch_assoc();
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Proprietario non trovato!</h4></div>');
                        }
                        else{
                            echo('<form action="proprietario.php" method="post" class="text-center">
                                <h4>Vuoi eliminare '.htmlspecialchars($record['nome'].' '.$record['cognome']).'?</h4>
                                <input type="hidden" name="scelta" value="cancellaProprietario">
                                <input type="hidden" name="idProprietario" value="'.$idProprietario.'">
                                <button type="submit" class="btn btn-danger">Elimina</button>
                                <a class="btn btn-outline-primary" href="proprietario.php?scelta=listaProprietario" role="button">Annulla</a>
                            </form>');
                        }
                        $db->close();
                        break;
                    }

                    case "cancellaProprietario":{
                        $idProprietario = (int)$_REQUEST['idProprietario'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "DELETE FROM PROPRIETARI WHERE IDproprietario=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idProprietario);
                        $stmt->execute();

                        // affected_rows: numero di righe cancellate
                        if($stmt->affected_rows == 1)
                            echo('<div class="alert alert-success text-center"><h3>Proprietario cancellato</h3></div>');
                        // 1451: errore di MySQL quando il record è ancora usato da una chiave esterna
                        else if($stmt->errno == 1451)
                            echo('<div class="alert alert-warning text-center"><h3>Non si può cancellare: elimina prima le sue quote di proprietà</h3></div>');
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
