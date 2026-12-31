CREATE DATABASE IF NOT EXISTS immobiliare_vpv CHARACTER SET utf8mb4;
USE immobiliare_vpv;

-- cancella le tabelle della una versione precedente, prima quelle che contengono le chiavi esterne
DROP TABLE IF EXISTS PROPRIETA;
DROP TABLE IF EXISTS IMMOBILI;
DROP TABLE IF EXISTS CITTA;
DROP TABLE IF EXISTS PROPRIETARI;

CREATE TABLE IF NOT EXISTS PROPRIETARI
(
    IDproprietario integer unsigned auto_increment,
    nome varchar(30) not null,
    cognome varchar(30) not null,
    telefono char(10) not null unique,
    codice_fiscale char(16) not null unique,
    primary key(IDproprietario)
)engine=innoDB;

CREATE TABLE IF NOT EXISTS CITTA
(
    IDcitta integer unsigned auto_increment,
    nome varchar(40) not null,
    provincia varchar(30) not null,
    regione varchar(30) not null,
    primary key(IDcitta)
)engine=innoDB;

CREATE TABLE IF NOT EXISTS IMMOBILI
(
    IDimmobile integer unsigned auto_increment,
    tipologia varchar(30) not null,
    indirizzo varchar(50) not null,
    metratura int not null,
    numero_locali int not null,
    piano int not null,
    IDcitta integer unsigned not null,
    foreign key(IDcitta) references CITTA(IDcitta),
    primary key(IDimmobile)
)engine=innoDB;

CREATE TABLE IF NOT EXISTS PROPRIETA
(
    percentuale DECIMAL(5,2) not null,      -- 5 cifre e 2 decimali per arrivare a 100.00
    IDimmobile integer unsigned,
    IDproprietario integer unsigned,
    foreign key(IDimmobile) references IMMOBILI(IDimmobile),
    foreign key(IDproprietario) references PROPRIETARI(IDproprietario),
    primary key(IDimmobile, IDproprietario)
)engine=innoDB;