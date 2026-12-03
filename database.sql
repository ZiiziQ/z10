CREATE TABLE pracownik (
  idp INT AUTO_INCREMENT PRIMARY KEY,
  idpod INT NULL,
  nazwisko VARCHAR(100) NOT NULL UNIQUE,
  haslo VARCHAR(255) NOT NULL,
  role ENUM('admin','pracownik','gosc') NOT NULL DEFAULT 'pracownik',
  stan TINYINT NOT NULL DEFAULT 1,
  X_pracownika DECIMAL(8,2) NOT NULL DEFAULT 0,
  Y_pracownika DECIMAL(8,2) NOT NULL DEFAULT 0,
  nazwa_pliku_fotki_pracownika VARCHAR(255) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE podklad (
  idpod INT AUTO_INCREMENT PRIMARY KEY,
  nazwa VARCHAR(100) NOT NULL,
  nazwa_pliku VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pomieszczenie (
  idpom INT AUTO_INCREMENT PRIMARY KEY,
  nazwa VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE typ_srodka (
  idtyp INT AUTO_INCREMENT PRIMARY KEY,
  nazwa VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE nazwa_srodka (
  idnazwa INT AUTO_INCREMENT PRIMARY KEY,
  nazwa VARCHAR(100) NOT NULL,
  nazwa_pliku VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE srodek (
  ids INT AUTO_INCREMENT PRIMARY KEY,
  idp INT NULL,
  idpod INT NOT NULL,
  idpom INT NOT NULL,
  idtyp INT NOT NULL,
  idnazwa INT NOT NULL,
  nazwa VARCHAR(150) NOT NULL,
  identyfikator VARCHAR(100) NOT NULL,
  koszt DECIMAL(12,2) NOT NULL DEFAULT 0,
  datatime DATE NOT NULL,
  X_srodka DECIMAL(8,2) NOT NULL,
  Y_srodka DECIMAL(8,2) NOT NULL,
  uwagi TEXT NULL,
  FOREIGN KEY (idp) REFERENCES pracownik(idp) ON DELETE SET NULL,
  FOREIGN KEY (idpod) REFERENCES podklad(idpod) ON DELETE CASCADE,
  FOREIGN KEY (idpom) REFERENCES pomieszczenie(idpom),
  FOREIGN KEY (idtyp) REFERENCES typ_srodka(idtyp),
  FOREIGN KEY (idnazwa) REFERENCES nazwa_srodka(idnazwa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE pracownik
  ADD CONSTRAINT fk_pracownik_podklad FOREIGN KEY (idpod) REFERENCES podklad(idpod) ON DELETE SET NULL;

INSERT INTO pracownik (nazwisko,haslo,role,stan,X_pracownika,Y_pracownika) VALUES
('pracownik1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pracownik',1,180,125),
('pracownik2','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pracownik',2,390,125),
('pracownik3','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pracownik',4,570,125),
('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin',1,700,125);

INSERT INTO podklad (nazwa,nazwa_pliku) VALUES
('Parter','floor-plan.svg');

UPDATE pracownik SET idpod=1;

INSERT INTO pomieszczenie (nazwa) VALUES
('Recepcja'),('Pokój 201'),('Pokój 202'),('Sala konferencyjna'),('WC'),('Pomieszczenie socjalne');

INSERT INTO typ_srodka (nazwa) VALUES ('Środek trwały'),('Wyposażenie');

INSERT INTO nazwa_srodka (nazwa,nazwa_pliku) VALUES
('Komputer','computer.svg'),('Telefon IP','phone.svg'),('Drukarka','printer.svg'),
('Switch LAN','switch.svg'),('Szafa rack','rack.svg'),('Serwer','server.svg'),
('Biurko','desk.svg'),('Fotel obrotowy','chair.svg');

INSERT INTO srodek (idp,idpod,idpom,idtyp,idnazwa,nazwa,identyfikator,koszt,datatime,X_srodka,Y_srodka,uwagi) VALUES
(1,1,2,1,1,'Komputer stanowisko 1','IT-K1',4200,'2024-01-15',250,220,'Laptop komputerowy'),
(2,1,3,1,1,'Komputer stanowisko 2','IT-K2',4200,'2024-01-16',430,220,'Komputer pracowniczy'),
(3,1,4,2,3,'Drukarka konferencyjna','IT-D1',1800,'2024-02-01',650,310,'Drukarka sieciowa'),
(4,1,5,2,2,'Telefon recepcji','IT-T1',900,'2024-02-10',110,280,'Telefon IP');
