<?php
$DB_HOST="localhost";
$DB_USER="root";
$DB_PASSWORD="";
$DB_NAME="immobiliare_vpv";

// Da PHP 8.1 un errore di mysqli blocca la pagina: con questa riga execute() ritorna false e funziona l'if-else con il messaggio di ERRORE
mysqli_report(MYSQLI_REPORT_OFF);

// navbar del front-end (cartella php)
function scriviNavBar(){
    echo('<nav class="navbar navbar-expand-lg bg-body-tertiary mb-2">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Apri il menu">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="immobili.php?scelta=listaImmobili">Immobili</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="proprietari.php?scelta=listaProprietari">Proprietari</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="contatti.php">Contatti</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="help.php">Help</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="../admin/index.php">Area Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>');
}

// navbar del back-end (cartella admin)
function scriviNavBarAdmin(){
    echo('<nav class="navbar navbar-expand-lg bg-body-tertiary mb-2">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Apri il menu">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="citta.php?scelta=listaCitta">Città</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="proprietario.php?scelta=listaProprietario">Proprietari</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="immobile.php?scelta=listaImmobile">Immobili</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="proprieta.php?scelta=listaProprieta">Quote di Proprietà</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="../php/index.php">Vai al sito</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>');
}
?>