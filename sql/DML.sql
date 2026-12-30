-- IMMOBILIARE V.P.V - DML: dati di esempio
-- Eseguire UNA SOLA VOLTA, subito dopo ddl.sql (gli ID partono da 1 solo con le tabelle appena create)

USE immobiliare_vpv;

-- il telefono va tra apici: e' un char, e un numero perderebbe lo zero iniziale
INSERT INTO PROPRIETARI(nome, cognome, telefono, codice_fiscale)
VALUES ('Luca', 'Verdi', '3265894562', 'VRDLCU92C14A944M'),
        ('Giulia', 'Bianchi', '3488621456', 'BNCGLI88L62F205X'),
        ('Marco', 'Esposito', '3457813059', 'SPSMRC95S05F839E'),
        ('Chiara', 'Ferrari', '3671203948', 'FRRCHR01B58H501Q');

INSERT INTO CITTA(nome, provincia, regione)
VALUES ('Nogara', 'Verona', 'Veneto'),
        ('Castel d''Ario', 'Mantova', 'Lombardia'),
        ('Isola della Scala', 'Verona', 'Veneto'),
        ('Ostiglia', 'Mantova', 'Lombardia'),
        ('San Benedetto Po', 'Mantova', 'Lombardia'),
        ('Carbonara di Po', 'Mantova', 'Lombardia');

-- DATI INVENTATI: piano e IDcitta (nel file di partenza non c'erano)
INSERT INTO IMMOBILI(tipologia, indirizzo, metratura, numero_locali, piano, IDcitta)
VALUES ('Appartamento', 'Via Roma 14', 85, 3, 2, 1),
        ('Villa singola', 'Via dei Ciliegi 8', 210, 6, 0, 2),
        ('Bilocale', 'Corso Vittorio Emanuele 42', 55, 2, 1, 4),
        ('Attico', 'Piazza Garibaldi 3', 130, 4, 4, 3),
        ('Ufficio', 'Viale della Repubblica 110', 95, 3, 1, 5);

-- DATI INVENTATI: tutte le quote. Per ogni immobile la somma fa 100
INSERT INTO PROPRIETA(IDimmobile, IDproprietario, percentuale)
VALUES (1, 1, 100.00),
        (2, 2, 50.00),
        (2, 3, 50.00),
        (3, 4, 100.00),
        (4, 1, 60.00),
        (4, 4, 40.00),
        (5, 2, 33.33),
        (5, 3, 66.67);