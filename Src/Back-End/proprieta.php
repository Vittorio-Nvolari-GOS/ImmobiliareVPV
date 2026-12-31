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
                            // le colonne con d-none d-md-table-cell non si vedono sul telefono
                            echo('<div class="table-responsive">
                            <table class="table table-striped">
                                <caption>Quote presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">Immobile</th>
                                    <th scope="col" class="d-none d-md-table-cell">Indirizzo</th>
                                    <th scope="col">Proprietario e quota</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <td>'.$record['tipologia'].'</td>
                                        <td class="d-none d-md-table-cell">'.$record['indirizzo'].'</td>
                                        <td>'.$record['nome'].' '.$record['cognome'].'<br>'.$record['percentuale'].'%</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-sm" href="proprieta.php?scelta=formModificaProprieta&idImmobile='.$record['IDimmobile'].'&idProprietario='.$record['IDproprietario'].'"><i class="bi bi-pencil-fill"></i></a>
                                            <a class="btn btn-outline-danger btn-sm" href="proprieta.php?scelta=cancellaProprieta&idImmobile='.$record['IDimmobile'].'&idProprietario='.$record['IDproprietario'].'"><i class="bi bi-trash2-fill"></i></a>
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
                                        <label for="idImmobile" class="form-label">Immobile</label>
                                        <select class="form-select" id="idImmobile" name="idImmobile">
                                            <?php
                                                $sql = "SELECT IDimmobile, tipologia, indirizzo FROM IMMOBILI";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['IDimmobile'].'">'.$record['tipologia'].' - '.$record['indirizzo'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="idProprietario" class="form-label">Proprietario</label>
                                        <select class="form-select" id="idProprietario" name="idProprietario">
                                            <?php
                                                $sql = "SELECT IDproprietario, nome, cognome FROM PROPRIETARI";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['IDproprietario'].'">'.$record['nome'].' '.$record['cognome'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="inputPercentuale" class="form-label">Percentuale</label>
                                        <input type="text" class="form-control" id="inputPercentuale" name="inputPercentuale" placeholder="es. 50.00">
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- riga per il campo hidden e il bottone Submit -->
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciNuovaProprieta">
                                    <button type="submit" class="btn btn-primary">Salva</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "inserisciNuovaProprieta":{
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $idProprietario = (int)$_REQUEST['idProprietario'];
                        $percentuale = (float)str_replace(",", ".", $_REQUEST['inputPercentuale']);    // così va bene anche 33,50

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        // sommo le quote degli altri proprietari: con questa non devono superare 100
                        $sql = "SELECT SUM(percentuale) AS totale FROM PROPRIETA WHERE IDimmobile=".$idImmobile." AND IDproprietario<>".$idProprietario;
                        $rs = $db->query($sql);
                        $record = $rs->fetch_assoc();
                        $libera = round(100 - (float)$record['totale'], 2);
                        // lo stesso proprietario non può avere due quote dello stesso immobile (chiave primaria doppia)
                        $sql = "SELECT * FROM PROPRIETA WHERE IDimmobile=".$idImmobile." AND IDproprietario=".$idProprietario;
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0) echo('<div class="alert alert-warning text-center"><h3>Questo proprietario ha già una quota: modifica quella</h3></div>');
                        else if($percentuale < 0.01) echo('<div class="alert alert-warning text-center"><h3>La percentuale deve essere un numero maggiore di 0</h3></div>');
                        else if($percentuale > $libera) echo('<div class="alert alert-warning text-center"><h3>Quota troppo alta: resta libero il '.$libera.'%</h3></div>');
                        else{
                            $sql = "INSERT INTO PROPRIETA(percentuale, IDimmobile, IDproprietario) VALUES(?,?,?)";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("dii", $percentuale, $idImmobile, $idProprietario);
                            if($stmt->execute())
                                echo('<div class="alert alert-success text-center"><h3>Quota inserita correttamente</h3></div>');
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova quota</h3></div>');
                        }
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
                                    AND pr.IDimmobile=".$idImmobile."
                                    AND pr.IDproprietario=".$idProprietario;
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            $record = $rs->fetch_assoc();
                            echo('<form action="proprieta.php" method="post">
                                <h4>'.$record['nome'].' '.$record['cognome'].': '.$record['tipologia'].', '.$record['indirizzo'].'</h4>
                                <div class="mb-3">
                                    <label for="inputPercentuale" class="form-label">Percentuale</label>
                                    <input type="text" class="form-control" id="inputPercentuale" name="inputPercentuale" value="'.$record['percentuale'].'">
                                </div>
                                <div class="text-center">
                                    <input type="hidden" name="scelta" value="modificaProprieta">
                                    <input type="hidden" name="idImmobile" value="'.$idImmobile.'">
                                    <input type="hidden" name="idProprietario" value="'.$idProprietario.'">
                                    <button type="submit" class="btn btn-primary">Salva</button>
                                </div>
                            </form>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Quota non trovata!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "modificaProprieta":{
                        $idImmobile = (int)$_REQUEST['idImmobile'];
                        $idProprietario = (int)$_REQUEST['idProprietario'];
                        $percentuale = (float)str_replace(",", ".", $_REQUEST['inputPercentuale']);    // così va bene anche numero con virgola

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        // sommo le quote degli altri proprietari non piu di 100%
                        $sql = "SELECT SUM(percentuale) AS totale FROM PROPRIETA WHERE IDimmobile=".$idImmobile." AND IDproprietario<>".$idProprietario;
                        $rs = $db->query($sql);
                        $record = $rs->fetch_assoc();
                        $libera = round(100 - (float)$record['totale'], 2);

                        if($percentuale < 0.01) echo('<div class="alert alert-warning text-center"><h3>La percentuale deve essere un numero maggiore di 0</h3></div>');
                        else if($percentuale > $libera) echo('<div class="alert alert-warning text-center"><h3>Quota troppo alta: resta libero il '.$libera.'%</h3></div>');
                        else{
                            $sql = "UPDATE PROPRIETA SET percentuale=? WHERE IDimmobile=? AND IDproprietario=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("dii", $percentuale, $idImmobile, $idProprietario);
                            if($stmt->execute())
                                echo('<div class="alert alert-success text-center"><h3>Quota modificata correttamente</h3></div>');
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica quota</h3></div>');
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
                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Quota cancellata</h3></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione quota</h3></div>');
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