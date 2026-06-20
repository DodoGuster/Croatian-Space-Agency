USE croatian_space_agency;

UPDATE vijesti SET slika = 'perun-i-priprema.png'
WHERE naslov = 'Perun-I ulazi u završnu fazu pripreme za lansiranje';

UPDATE vijesti SET slika = 'centar-satelitskih-podataka.png'
WHERE naslov = 'Otvoren centar za satelitske podatke u Zagrebu';

UPDATE vijesti SET slika = 'lunarni-rover-ucenici.png'
WHERE naslov = 'Učenici iz Splita izrađuju model lunarnog rovera';

UPDATE vijesti SET slika = 'svemirsko-vrijeme.png'
WHERE naslov = 'Razvijen sustav za praćenje svemirskog vremena';

UPDATE vijesti SET slika = 'balonska-misija-lika.png'
WHERE naslov = 'Studentski tim priprema balonsku misiju iznad Like';

UPDATE vijesti SET slika = 'interna-obavijest.png'
WHERE naslov = 'Arhivirana interna obavijest o testnom unosu';

UPDATE vijesti SET slika = 'antena-za-satelit.png'
WHERE naslov = 'Izumljena antena za satelit';

INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva)
SELECT
    '2026-05-31',
    'Izumljena antena za satelit',
    'Nova antena omogućuje stabilnu komunikaciju satelita u niskoj Zemljinoj orbiti.',
    'Inženjeri Croatian Space Agency predstavili su prototip kompaktne antene namijenjene malim satelitima. Antena je razvijena za stabilniju komunikaciju tijekom prolaska satelita iznad zemaljske stanice. Sustav koristi lakše materijale, jednostavniju konstrukciju i prilagodljivo usmjeravanje signala. Prva testiranja pokazala su pouzdanu razmjenu telemetrijskih podataka, a sljedeći korak je integracija prototipa u laboratorijski model satelita.',
    'antena-za-satelit.png',
    'tehnologija',
    0
WHERE NOT EXISTS (
    SELECT 1 FROM vijesti WHERE naslov = 'Izumljena antena za satelit'
);
