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
    Nome varchar(20) not null,
    Provincia varchar(20) not null,
    Regione char(20) not null,

    primary key(IDcitta)
)engine=innoDB;

CREATE TABLE IF NOT EXISTS IMMOBILI
(
    IDimmobile integer unsigned auto_increment,
    tipologia varchar(30) not null,
    indirizzo varchar(50) not null,
    metratura int not null,
    numero_locali int not null,
    IDcitta integer unsigned
    foreign key (IDcitta) references CITTA(IDcitta),

    primary key(IDimmobile)
)engine=innoDB;

CREATE TABLE IF NOT EXIST PROPRIETA
(
    percentuale DECIMAL(4,2),
    IDimmobile integer unsigned,
    IDproprietario integer unsigned,
    foreign key(IDimmobile) references IMMOBILI(IDimmobile),
    foreign key(IDproprietario) references PROPRIETARI(IDproprietario),

    primary key(IDimmobile, IDproprietario)
)engine=innoDB;