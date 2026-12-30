-- IMMOBILIARE V.P.V - DDL: creazione del database e delle tabelle
-- Eseguire PRIMA questo file e POI dml.sql
-- ATTENZIONE: rieseguendo questo file le tabelle vengono cancellate e ricreate vuote

CREATE DATABASE IF NOT EXISTS immobiliare_vpv CHARACTER SET utf8mb4;
USE immobiliare_vpv;

-- cancello le tabelle di una versione precedente: prima quelle che contengono le chiavi esterne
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
    piano int not null,                     -- campo aggiunto: 0 = piano terra
    IDcitta integer unsigned not null,      -- qui mancava la virgola
    foreign key(IDcitta) references CITTA(IDcitta),
    primary key(IDimmobile)
)engine=innoDB;

CREATE TABLE IF NOT EXISTS PROPRIETA
(
    percentuale DECIMAL(5,2) not null,      -- 5 cifre di cui 2 decimali: arriva fino a 100.00
    IDimmobile integer unsigned,
    IDproprietario integer unsigned,
    foreign key(IDimmobile) references IMMOBILI(IDimmobile),
    foreign key(IDproprietario) references PROPRIETARI(IDproprietario),
    primary key(IDimmobile, IDproprietario)
)engine=innoDB;