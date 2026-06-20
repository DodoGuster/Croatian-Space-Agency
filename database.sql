CREATE DATABASE IF NOT EXISTS croatian_space_agency
CHARACTER SET utf8mb4
COLLATE utf8mb4_croatian_ci;

USE croatian_space_agency;

DROP TABLE IF EXISTS vijesti;
DROP TABLE IF EXISTS korisnik;

CREATE TABLE vijesti (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    datum DATE NOT NULL,
    naslov VARCHAR(255) NOT NULL,
    sazetak TEXT NOT NULL,
    tekst TEXT NOT NULL,
    slika VARCHAR(255) DEFAULT '',
    kategorija VARCHAR(50) NOT NULL,
    arhiva TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

CREATE TABLE korisnik (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ime VARCHAR(80) NOT NULL,
    prezime VARCHAR(80) NOT NULL,
    korisnicko_ime VARCHAR(80) NOT NULL,
    lozinka VARCHAR(255) NOT NULL,
    razina TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY korisnicko_ime_unique (korisnicko_ime)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

INSERT INTO korisnik 
(ime, prezime, korisnicko_ime, lozinka, razina) 
VALUES
(
    'Admin',
    'Korisnik',
    'admin',
    '$2y$12$U0aealgPGjDjIaQPFH06uemnIRi2e2M5R1rRpqF.2KpLCwQcFn2Vm',
    1
);

INSERT INTO vijesti 
(datum, naslov, sazetak, tekst, slika, kategorija, arhiva) 
VALUES
(
    '2026-05-31',
    'Izumljena antena za satelit',
    'Nova antena omogućuje stabilnu komunikaciju satelita u niskoj Zemljinoj orbiti.',
    'Inženjeri Croatian Space Agency predstavili su prototip kompaktne antene namijenjene malim satelitima. Antena je razvijena za stabilniju komunikaciju tijekom prolaska satelita iznad zemaljske stanice. Sustav koristi lakše materijale, jednostavniju konstrukciju i prilagodljivo usmjeravanje signala. Prva testiranja pokazala su pouzdanu razmjenu telemetrijskih podataka, a sljedeći korak je integracija prototipa u laboratorijski model satelita.',
    'antena-za-satelit.png',
    'tehnologija',
    0
),
(
    '2026-05-10',
    'Perun-I ulazi u završnu fazu pripreme za lansiranje',
    'Hrvatski eksperimentalni nanosatelit Perun-I prošao je završne funkcionalne provjere prije slanja u integracijski centar.',
    'Croatian Space Agency predstavila je završno izvješće pripreme misije Perun-I. Misija je zamišljena kao tehnološki demonstrator za prikupljanje telemetrijskih podataka, testiranje komunikacijskog modula i praćenje ponašanja malih sustava u orbiti. Inženjerski tim naglasio je da su završeni testovi napajanja, toplinske stabilnosti i osnovne komunikacije. Perun-I nosi simboličnu važnost jer predstavlja prvi korak prema domaćem programu malih satelita i većem uključivanju hrvatskih istraživačkih institucija u svemirske projekte.',
    'perun-i-priprema.png',
    'misije',
    0
),
(
    '2026-05-08',
    'Otvoren centar za satelitske podatke u Zagrebu',
    'Novi podatkovni centar omogućit će obradu snimki Zemlje, praćenje obale i razvoj aplikacija za javne službe.',
    'Centar za satelitske podatke povezat će istraživače, studente i državne službe kroz zajedničku infrastrukturu za obradu i interpretaciju svemirskih podataka. Poseban naglasak stavljen je na praćenje Jadrana, šumskih požara, poplava, prometa i poljoprivrednih površina. Sustav će omogućiti bržu izradu izvještaja i jednostavnije korištenje satelitskih snimki u svakodnevnom odlučivanju.',
    'centar-satelitskih-podataka.png',
    'tehnologija',
    0
),
(
    '2026-05-05',
    'Učenici iz Splita izrađuju model lunarnog rovera',
    'Edukacijski program Agencije uključio je srednje škole u razvoj prototipa rovera za simulirano kretanje po Mjesečevoj površini.',
    'Program Mladi istraživači svemira pokrenut je kako bi se učenicima približili robotika, elektronika i programiranje. Timovi rade na malim roverima koji moraju prijeći prepreke, prikupljati podatke i slati rezultate baznoj stanici. Najbolji radovi bit će predstavljeni na završnom događaju u Zagrebu, a mentori iz industrije pomoći će učenicima u doradi prototipova.',
    'lunarni-rover-ucenici.png',
    'edukacija',
    0
),
(
    '2026-04-28',
    'Razvijen sustav za praćenje svemirskog vremena',
    'Novi softverski modul upozorava na poremećaje koji mogu utjecati na satelitsku komunikaciju i navigaciju.',
    'Sustav za praćenje svemirskog vremena koristi podatke iz međunarodnih izvora i domaćih mjernih stanica. Cilj je pravovremeno upozoriti operatore infrastrukture na moguće poremećaje uzrokovane Sunčevom aktivnošću. Sustav je posebno važan za navigaciju, komunikaciju, energetsku mrežu i sigurnost satelitskih operacija.',
    'svemirsko-vrijeme.png',
    'tehnologija',
    0
),
(
    '2026-04-20',
    'Studentski tim priprema balonsku misiju iznad Like',
    'Balonska platforma nosit će senzore za temperaturu, tlak, zračenje i kvalitetu zraka.',
    'Balonska misija zamišljena je kao pristupačan način učenja o uvjetima u višim slojevima atmosfere. Studenti će samostalno pripremiti elektroniku, kućište, komunikaciju i sustav za pronalazak kapsule nakon slijetanja. Projekt potiče praktičan rad i povezuje škole, fakultete i lokalnu zajednicu.',
    'balonska-misija-lika.png',
    'misije',
    0
),
(
    '2026-04-12',
    'Arhivirana interna obavijest o testnom unosu',
    'Ovaj zapis je spremljen u bazu, ali se ne prikazuje na naslovnici jer je arhiviran.',
    'Ovaj članak služi za provjeru rada arhive i administracijskog sučelja.',
    'interna-obavijest.png',
    'edukacija',
    1
);
