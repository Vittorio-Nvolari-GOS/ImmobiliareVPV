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
                        $sql = "SELECT * FROM PROPRIETARI ORDER BY cognome";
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
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <td class="d-none d-md-table-cell">'.$record['IDproprietario'].'</td>
                                        <td>'.$record['nome'].'</td>
                                        <td>'.$record['cognome'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['telefono'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['codice_fiscale'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-sm" href="proprietario.php?scelta=formModificaProprietario&idProprietario='.$record['IDproprietario'].'"><i class="bi bi-pencil-fill"></i></a>
                                            <a class="btn btn-outline-danger btn-sm" href="proprietario.php?scelta=cancellaProprietario&idProprietario='.$record['IDproprietario'].'"><i class="bi bi-trash2-fill"></i></a>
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
                        // stesso form per i due casi: vuoto se il record è nuovo già compilato se lo modifico
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $record = array("IDproprietario"=>0, "nome"=>"", "cognome"=>"", "telefono"=>"", "codice_fiscale"=>"");
                        if($sc == "formModificaProprietario"){
                            $sql = "SELECT * FROM PROPRIETARI WHERE IDproprietario=".(int)$_REQUEST['idProprietario'];
                            $rs = $db->query($sql);
                            $record = $rs->fetch_assoc();
                        }
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Proprietario non trovato!</h4></div>');
                            $db->close();
                            break;
                        }
                        ?>
                        <form action="proprietario.php" method="post">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" placeholder="es. Mario" value="<?php echo($record['nome']); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputCognome" class="form-label">Cognome</label>
                                        <input type="text" class="form-control" id="inputCognome" name="inputCognome" placeholder="es. Rossi" value="<?php echo($record['cognome']); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputTelefono" class="form-label">Telefono</label>
                                        <input type="text" class="form-control" id="inputTelefono" name="inputTelefono" placeholder="es. 3331234567" value="<?php echo($record['telefono']); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="inputCodiceFiscale" class="form-label">Codice Fiscale</label>
                                        <input type="text" class="form-control" id="inputCodiceFiscale" name="inputCodiceFiscale" placeholder="16 caratteri" value="<?php echo($record['codice_fiscale']); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- riga per i campi hidden e il bottone Submit -->
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="salvaProprietario">
                                    <input type="hidden" name="idProprietario" value="<?php echo($record['IDproprietario']); ?>">
                                    <button type="submit" class="btn btn-primary">Salva</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "salvaProprietario":{
                        $idProprietario = (int)$_REQUEST['idProprietario'];    // 0 se il record è nuovo
                        $nome = pulisci($_REQUEST['inputNome']);
                        $cognome = pulisci($_REQUEST['inputCognome']);
                        $telefono = pulisci($_REQUEST['inputTelefono']);
                        $codiceFiscale = strtoupper(pulisci($_REQUEST['inputCodiceFiscale']));    // sempre in maiuscolo

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $errore = "";
                        if($nome == "" || $cognome == "") $errore = "Nome e cognome sono obbligatori";
                        else if(strlen($nome) > 30 || strlen($cognome) > 30) $errore = "Testo troppo lungo";
                        else if(strlen($telefono) < 9 || strlen($telefono) > 10) $errore = "Il telefono deve avere 9 o 10 cifre";
                        else if(strlen($codiceFiscale) != 16) $errore = "Il codice fiscale deve avere 16 caratteri";
                        // telefono e codice fiscale non possono ripetersi: li confronto con quelli degli altri proprietari
                        $sql = "SELECT * FROM PROPRIETARI WHERE IDproprietario<>".$idProprietario;
                        $rs = $db->query($sql);
                        while($record = $rs->fetch_assoc()){
                            if($errore == "" && ($record['telefono'] == $telefono || $record['codice_fiscale'] == $codiceFiscale)) $errore = "Telefono o codice fiscale già presente";
                        }

                        if($errore != ""){
                            echo('<div class="alert alert-warning text-center"><h3>'.$errore.'</h3></div>');
                        }
                        else{
                            if($idProprietario == 0){
                                $sql = "INSERT INTO PROPRIETARI(nome, cognome, telefono, codice_fiscale) VALUES(?,?,?,?)";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("ssss", $nome, $cognome, $telefono, $codiceFiscale);
                            }
                            else{
                                $sql = "UPDATE PROPRIETARI SET nome=?, cognome=?, telefono=?, codice_fiscale=? WHERE IDproprietario=?";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("ssssi", $nome, $cognome, $telefono, $codiceFiscale, $idProprietario);
                            }
                            if($stmt->execute())
                                echo('<div class="alert alert-success text-center"><h3>Proprietario salvato correttamente</h3></div>');
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in salvataggio</h3></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "cancellaProprietario":{
                        $idProprietario = (int)$_REQUEST['idProprietario'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        // se il record è ancora usato in PROPRIETA la chiave esterna non permette di cancellarlo
                        $sql = "SELECT COUNT(*) AS totale FROM PROPRIETA WHERE IDproprietario=".$idProprietario;
                        $rs = $db->query($sql);
                        $record = $rs->fetch_assoc();
                        if($record['totale'] > 0){
                            echo('<div class="alert alert-warning text-center"><h3>Non puoi cancellarlo: elimina prima le sue quote di proprietà</h3></div>');
                        }
                        else{
                            $sql = "DELETE FROM PROPRIETARI WHERE IDproprietario=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("i", $idProprietario);
                            if($stmt->execute())
                                echo('<div class="alert alert-success text-center"><h3>Proprietario cancellato</h3></div>');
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