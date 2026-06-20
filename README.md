# Croatian Space Agency

Projekt iz kolegija **Programiranje web aplikacija**.

Tema projekta je informativni web portal **Croatian Space Agency**. Web sjedište prikazuje vijesti vezane uz svemirske misije, tehnologiju i edukaciju. Projekt koristi HTML, CSS, PHP, MySQL, administraciju, registraciju korisnika i osnovne sigurnosne mehanizme.

## Prva stranica koja se pokreće

Prva stranica projekta je:

```text
index.php
```

Lokalno se projekt otvara na adresi:

```text
http://localhost/croatian-space-agency/index.php
```

Ako je mapa projekta smještena u dodatni podfolder, adresa se prilagođava stvarnoj putanji, npr.:

```text
http://localhost/projekt/projekt/croatian-space-agency/index.php
```

## Pokretanje projekta u XAMPP-u

1. Raspakirati ZIP.
2. Mapu `croatian-space-agency` kopirati u:

```text
C:\xampp\htdocs\
```

3. U XAMPP Control Panelu pokrenuti:

```text
Apache
MySQL
```

4. Otvoriti phpMyAdmin:

```text
http://localhost/phpmyadmin
```

5. Importati datoteku:

```text
database.sql
```

Datoteka kreira bazu:

```text
croatian_space_agency
```

6. Otvoriti projekt:

```text
http://localhost/croatian-space-agency/index.php
```

## Važno za slike

Sve slike se nalaze u folderu:

```text
img/
```

Slike koje su dodane u projekt:

```text
perun-i-priprema.png
centar-satelitskih-podataka.png
lunarni-rover-ucenici.png
svemirsko-vrijeme.png
balonska-misija-lika.png
interna-obavijest.png
antena-za-satelit.png
default-space-agency.png
```

U bazi se u stupcu `slika` zapisuje samo naziv datoteke, npr.:

```text
perun-i-priprema.png
```

Ne zapisuje se `img/perun-i-priprema.png`, jer PHP kod već automatski dodaje putanju `img/`.

Ako je baza već ranije importana i na stranici se još vide CSA placeholderi, u phpMyAdminu se može pokrenuti dodatna datoteka:

```text
popravi_slike_u_bazi.sql
```

Ta datoteka samo povezuje postojeće vijesti sa slikama.

## Admin podaci

Administracija se otvara na:

```text
http://localhost/croatian-space-agency/administrator.php
```

Podaci za prijavu:

```text
Korisničko ime: admin
Lozinka: admin123
```

## Kategorije

Projekt koristi tri kategorije:

```text
Misije
Tehnologija
Edukacija
```

## Glavne funkcionalnosti

- prikaz vijesti na naslovnici
- prikaz vijesti po kategorijama
- prikaz pojedinačnog članka
- unos nove vijesti putem forme
- upload slike za vijest
- spremanje vijesti u MySQL bazu
- arhiviranje vijesti
- administracija vijesti
- uređivanje i brisanje vijesti
- registracija korisnika
- prijava korisnika
- zaštita administratorskog dijela
- hashiranje lozinki pomoću `password_hash()`
- provjera lozinke pomoću `password_verify()`
- korištenje prepared statementa radi zaštite od SQL injectiona

## Datoteke u projektu

```text
index.php
clanak.php
kategorija.php
unos.php
unos.html
skripta.php
administrator.php
registracija.php
odjava.php
connect.php
functions.php
style.css
database.sql
popravi_slike_u_bazi.sql
README.md
img/
```

## Napomena za GitHub

Projekt koristi PHP i MySQL, zato se ne može potpuno pokrenuti preko GitHub Pagesa. GitHub služi za predaju izvornog koda, slika, baze podataka i uputa za lokalno pokretanje.

## Autor

Dominik Cvijanović  
2026.
