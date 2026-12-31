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
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <td class="d-none d-md-table-cell">'.$record['IDcitta'].'</td>
                                        <td>'.$record['nome'].'</td>
                                        <td>'.$record['provincia'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['regione'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-sm" href="citta.php?scelta=formModificaCitta&idCitta='.$record['IDcitta'].'"><i class="bi bi-pencil-fill"></i></a>
                                            <a class="btn btn-outline-danger btn-sm" href="citta.php?scelta=cancellaCitta&idCitta='.$record['IDcitta'].'"><i class="bi bi-trash2-fill"></i></a>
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
                        // stesso form per i due casi: vuoto se il record è nuovo, già compilato se lo modifico
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $record = array("IDcitta"=>0, "nome"=>"", "provincia"=>"", "regione"=>"");
                        if($sc == "formModificaCitta"){
                            $sql = "SELECT * FROM CITTA WHERE IDcitta=".(int)$_REQUEST['idCitta'];
                            $rs = $db->query($sql);
                            $record = $rs->fetch_assoc();
                        }
                        if($record == null){
                            echo('<div class="alert alert-warning" role="alert"><h4>Città non trovata!</h4></div>');
                            $db->close();
                            break;
                        }
                        ?>
                        <form action="citta.php" method="post">
                            <div class="row">
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" placeholder="es. Ostiglia" value="<?php echo($record['nome']); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputProvincia" class="form-label">Provincia</label>
                                        <input type="text" class="form-control" id="inputProvincia" name="inputProvincia" placeholder="es. Mantova" value="<?php echo($record['provincia']); ?>">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputRegione" class="form-label">Regione</label>
                                        <input type="text" class="form-control" id="inputRegione" name="inputRegione" placeholder="es. Lombardia" value="<?php echo($record['regione']); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- riga per i campi hidden e il bottone submit -->
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="salvaCitta">
                                    <input type="hidden" name="idCitta" value="<?php echo($record['IDcitta']); ?>">
                                    <button type="submit" class="btn btn-primary">Salva</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "salvaCitta":{
                        $idCitta = (int)$_REQUEST['idCitta'];    // 0 se il record è nuovo
                        $nome = pulisci($_REQUEST['inputNome']);
                        $provincia = pulisci($_REQUEST['inputProvincia']);
                        $regione = pulisci($_REQUEST['inputRegione']);

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $errore = "";
                        if($nome == "" || $provincia == "" || $regione == "") $errore = "Compila tutti i campi";
                        else if(strlen($nome) > 40 || strlen($provincia) > 30 || strlen($regione) > 30) $errore = "Testo troppo lungo";

                        if($errore != ""){
                            echo('<div class="alert alert-warning text-center"><h3>'.$errore.'</h3></div>');
                        }
                        else{
                            if($idCitta == 0){
                                $sql = "INSERT INTO CITTA(nome, provincia, regione) VALUES(?,?,?)";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("sss", $nome, $provincia, $regione);
                            }
                            else{
                                $sql = "UPDATE CITTA SET nome=?, provincia=?, regione=? WHERE IDcitta=?";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("sssi", $nome, $provincia, $regione, $idCitta);
                            }
                            if($stmt->execute())
                                echo('<div class="alert alert-success text-center"><h3>Città salvata correttamente</h3></div>');
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in salvataggio</h3></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "cancellaCitta":{
                        $idCitta = (int)$_REQUEST['idCitta'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        // se il record è ancora usato in IMMOBILI la chiave esterna non permette di cancellarlo
                        $sql = "SELECT COUNT(*) AS totale FROM IMMOBILI WHERE IDcitta=".$idCitta;
                        $rs = $db->query($sql);
                        $record = $rs->fetch_assoc();
                        if($record['totale'] > 0){
                            echo('<div class="alert alert-warning text-center"><h3>Non puoi cancellarla: ci sono immobili in questa città</h3></div>');
                        }
                        else{
                            $sql = "DELETE FROM CITTA WHERE IDcitta=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("i", $idCitta);
                            if($stmt->execute())
                                echo('<div class="alert alert-success text-center"><h3>Città cancellata</h3></div>');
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