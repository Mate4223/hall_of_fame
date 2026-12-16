# Hall of Fame – mentori MVP

Külön kipróbálható referencia-prototípus a diákok 2026. decemberi projektterve, SQL-sémája és wireframe-jei alapján. Mentori referencia-megvalósítás, amely a diákok további fejlesztésének kiindulópontja a main ágon. PHP 8.1+ (session, JSON, fileinfo) + natív JavaScript + CSS; nincs npm, Composer, SQL vagy külső CDN.

## Helyi beüzemelés Laragonban – lépésről lépésre (Windows)

Az útmutató a Windowsos Laragon környezethez készült. A projekthez csak PHP 8.1 vagy újabb kell, **nem kell MySQL-t, Apache-ot vagy Node.js-t elindítani, és nem kell semmit telepíteni npm-mel vagy Composerrel**. A parancsokat a Laragon Terminal (CMD/Cmder) ablakában futtasd, nem PowerShellben.

### 1. A projekt letöltése és kicsomagolása

- A repository `Code → Download ZIP` lehetőségével töltsd le a main ágat, majd csomagold ki (vagy klónozd Git segítségével). A `hall_of_fame-main` mappát nevezd át `hall-of-fame-mvp` névre, ha a lenti parancsokat változtatás nélkül szeretnéd használni.
- Hozz létre egy `C:\laragon\projects` mappát, és helyezd bele a projektet úgy, hogy az alábbi útvonalakon legyenek a fájlok. Ha a Laragon máshová van telepítve, igazítsd az útvonalakat a saját gépedhez.

```text
C:\laragon\projects\hall-of-fame-mvp\
    README.md
    private\
        db.json
        setup.php
        store.php
        .htaccess
    public_html\
        index.php
        admin.php
        api.php
        app.js
        admin.js
        style.css
        privacy.php
        media\
```

**Fontos:** a `private` és a `public_html` egymás mellett legyenek, ne egymáson belül. Szándékosan nem a Laragon automatikusan kiszolgált `www` mappájába tesszük a teljes projektet, így a JSON-adatbázis nem kerül egy másik, nyilvánosan kiszolgált dokumentumgyökér alá sem.

### 2. A Laragon és a terminál megnyitása

1. Indítsd el a Laragont.
2. Kattints a **Terminal** gombra. A Start All gomb használata ehhez a futtatási módhoz nem szükséges.
3. Ellenőrizd, hogy elérhető-e a PHP:

```cmd
php -v
```

A kimenet elején PHP 8.1 vagy újabb verziónak kell megjelennie. Ha régebbi a verzió, válassz megfelelő telepített verziót a Laragon `Menu → PHP → Version` menüjében, majd nyisd meg újra a terminált.

### 3. Belépés a projekt mappájába

A Laragon termináljában futtasd:

```cmd
cd /d C:\laragon\projects\hall-of-fame-mvp
dir
```

A listában a `private`, `public_html` és `README.md` elemeket kell látnod. Ha nem ezeket látod, ellenőrizd, hogy a ZIP kicsomagolása nem hozott-e létre még egy közbülső mappát.

### 4. Az adminisztrátori fiók beállítása (első indítás előtt)

```cmd
php private/setup.php admin
```

A program saját jelszót kér. Írj be egy legalább 12 karakteres, legfeljebb 72 bájtos, egyedi tesztjelszót, majd nyomj Entert. A bevitel látható a terminálban. Sikeres mentéskor ezt kapod: `Adminfiók beállítva.`

- Felhasználónév: `admin`
- Jelszó: az általad megadott jelszó (nincs gyári jelszó)

A jelszónak csak a hash-e kerül a `private/db.json` fájlba. Ezt a lépést nem kell minden indításkor megismételni; a parancs újbóli futtatása az első adminfiók jelszavát módosítja. A beállított adatbázist ne commitold GitHubra.

### 5. A helyi webszerver elindítása

Ugyanabban a terminálban, a projekt főmappájából:

```cmd
php -S localhost:8000 -t public_html
```

Siker esetén a PHP fejlesztői szerver elindul a `http://localhost:8000` címen. **A terminált hagyd nyitva.** A szerver kizárólag helyi fejlesztéshez való, éles tárhelyen nem ezt kell használni.

### 6. Az alkalmazás megnyitása a böngészőben

| Felület | Cím |
| --- | --- |
| Látogatói főoldal | http://localhost:8000/ |
| Adminisztráció | http://localhost:8000/admin.php |
| Nyilvános JSON API | http://localhost:8000/api.php |

A főoldalon fiktív mintaadatok láthatók. Az adminoldalon jelentkezz be a 4. lépésben beállított felhasználónévvel és jelszóval.

### 7. Első működési próba

1. A főoldalon próbáld ki a név szerinti keresést és a tanév/verseny szerinti szűrést.
2. Lépj be az adminisztrációba, és rögzíts egy fiktív diákot, felkészítő tanárt, cikket, majd egy ezekhez kapcsolódó eredményt. Meglévő mintarekordokat is használhatsz.
3. Jelöld az eredményt kiemeltnek (`feature`), mentsd, majd frissítsd a főoldalt. Ellenőrizd a kártyát és a kiemelt cikket.
4. Módosítsd, majd töröld a próbaeredményt. A változásnak frissítés után a látogatói oldalon is látszania kell.
5. Nyisd meg a `http://localhost:8000/private/db.json` címet: **404-es választ kell kapnod**, az adatbázis tartalma nem jelenhet meg. A nyilvános `api.php` válaszában sem lehet jelszóhash vagy felhasználói rekord.

### 8. Leállítás és újraindítás

A webszervert a terminálban `Ctrl+C` billentyűkombinációval állíthatod le. A következő alkalommal csak a projekt mappájába kell lépned és újraindítanod a szervert:

```cmd
cd /d C:\laragon\projects\hall-of-fame-mvp
php -S localhost:8000 -t public_html
```

Az adatok megmaradnak a JSON-fájlban. Az adminfiókot sem kell újra létrehozni.

### Gyakori hibák

| Hiba | Megoldás |
| --- | --- |
| `php` is not recognized | A Laragon saját Terminal ablakát használd; ellenőrizd a PHP-verziót. |
| `Could not open input file: private/setup.php` | Nem a projekt főmappájában vagy; ellenőrizd a `cd` és `dir` parancsokkal. |
| `Address already in use` | Indítsd másik porton: `php -S localhost:8001 -t public_html`, majd minden URL-ben 8001-et használj. |
| A böngésző nem kapcsolódik | Ellenőrizd, hogy fut-e még a szerver a terminálban, és helyes-e a port. |
| A mentés nem sikerül | Ellenőrizd, hogy a `private` mappa és a `db.json` írható-e; képfeltöltésnél a `public_html/media` mappát is. |
| A belépés nem sikerül | Ellenőrizd a felhasználónevet; helyben futtasd újra a 4. lépést, ha elfelejtetted a jelszót. |

## FTP / Apache tárhely
A `public_html` tartalma kerüljön a tényleges dokumentumgyökérbe, a `private` pedig lehetőleg annak **testvérmappájába**, ne a nyilvános gyökérbe. A PHP fájlok a `../private/store.php` útvonalat használják. A private mappa és a media mappa legyen a PHP folyamat számára írható (nem általános 777); a fájlokat FTP-n bináris mód is kezeli. Éles adatbázist ne tölts fel GitHubra. A helyben beállított saját adminjelszó hashét tartalmazó db.json kerül a tárhelyre. HTTPS szükséges. Ne írd felül az éles db.json-t egy új kiadással.

Ha nincs a dokumentumgyökéren kívül FTP-hozzáférés, a private mappa a public_html-on belülre kerülhet **csak** akkor, ha Apache ténylegesen érvényesíti a mellékelt `.htaccess` fájlt (`Require all denied`), és az index.php-t nem, de az admin.php és api.php include útvonalát `__DIR__.'/private/store.php'`-ra módosítod. Ellenőrizd böngészőben: `/private/db.json` és `/private/store.php` 403/404 legyen; ne tartalmazzanak adatot. A beépített PHP-szerver nem értelmezi a .htaccess-t, ezért helyben mindig a fenti testvérmappás elrendezést használd. Nginx esetén külön szerveroldali tiltás kell. A media mappában a szerver ne futtasson szkripteket; ellenőrizd a konfigurációt. Tárhelyfüggő ellenőrzés szükséges.

## Adatmodell
Az eredeti tíz tábla ugyanazon nevű JSON-tömbként maradt meg (`beallitasok`, `cikk`, `diakok`, `eredmenyek`, `tanarok`, `tanar_felkeszit_eredmeny`, `tanev`, `user`, `user_kezeli_eredmeny`, `versenyek`). Az azonosítók és kapcsolatok változatlan elv szerint működnek. A jelszó mező hash. Az eredmény osztálya és dátuma az adott eredményhez tartozik, `feature` alapértéke false. A cikkhez rövid leírás, ISO dátum-idő és képtömb került; a tanév szöveges. A beállítások kiegészültek intézményi kapcsolati mezőkkel. Az eredményhez kötelező egy cikk az eredeti SQL idegen kulcsa szerint. Több eredmény kapcsolódhat ugyanahhoz a cikkhez, a carousel duplikációmentes. Egy verseny több szinten is megjelenhet az eredeti négy boolean mező szerint. A kategória ezért versenyszintként jelenik meg (az eredeti séma nem tartalmaz külön szakterületi kategóriát).

## Próbaadatok
A `private/db.json` kizárólag fiktív próbaadatokat tartalmaz, amelyekkel a teljes felület kipróbálható. Valós diák vagy tanár adata nem szerepel benne, és adminjelszó sincs beállítva (lásd a 4. lépést).

| Tábla | Rekordok | Mit lehet vele kipróbálni? |
| --- | --- | --- |
| `diakok` | 10 | név szerinti keresés, profilképes kártyák |
| `tanarok` | 4 | tanári kártyák, több felkészítő egy eredménynél |
| `tanev` | 3 | tanév szerinti szűrés (2024/25, 2025/26, 2026/27) |
| `versenyek` | 6 | verseny szerinti szűrés, mind a négy versenyszint |
| `cikk` | 7 | cikkdialógus; mindegyik kiemelt, a carousel ebből az 5 legfrissebbet mutatja |
| `eredmenyek` | 18 | lapozás (8 kártya oldalanként, összesen 3 oldal) |

A diákok és tanárok profilképe két általános sziluett: `public_html/media/minta-ferfi.png` és `minta-no.png`. Ha egy személynél üres a képmező, a kártyán a monogramja jelenik meg.

Példa: a `Teszt` keresésre a Teszt vezetéknevű diákok és a Teszt Mentor által felkészített diákok eredményei is megjelennek. Éles használat előtt a próbaadatokat és a két mintaképet törölni kell.

## Funkciók és fájlok
- `public_html/index.php`: nyilvános oldalszerkezet; `app.js`: fetch, keresés, tanév/verseny szűrés, lapozás, profilok, cikkdialogus, legfeljebb 5 kiemelt cikk (dátum szerint csökkenően). A tanári kártyák a szűrt eredményekből állnak elő. Diákkártya eredményenként jelenik meg.
- `public_html/admin.php`: munkamenetes bejelentkezés, statisztikák, eredmény/diák/tanár/cikk CRUD, intézményi beállítások, jelszócsere. A cikkekhez egy képet lehet mentésenként hozzáadni. A wireframe felugró adatfelviteli ablakai helyett egyszerű lenyitható űrlapok vannak. A térkép helyett a cím és elérhetőség jelenik meg, külső beágyazás nélkül.
- `private/store.php`: JSON olvasás, zárolt és ideiglenes fájlon át történő mentés, kapcsolatok feloldása, nyilvános mezők szűrése. A lock/temp fájl technikai segédfájl, nem második adatbázis.
- `public_html/api.php`: nyilvános, csak olvasó JSON-végpont. Nem adja ki a felhasználói rekordokat vagy a hash-eket. Minden módosítás admin POST űrlapból történik, CSRF token ellenőrzéssel.
- `style.css`: 1/2/4 oszlopos reszponzív töréspontok; `admin.js`: törlés megerősítése, táblázatkeresés. `privacy.php`: részletes adatkezelési tájékoztató; a sárgával jelölt `[szögletes zárójeles]` részeket élesítés előtt az iskolának kell kitöltenie és jóváhagynia.

## Élesítés előtt
A prototípus **nem** teljes adatvédelmi vagy biztonsági audit. Az iskola határozza meg a diákok (különösen kiskorúak) adatainak és képeinek közzétételi jogalapját, megőrzési idejét és jóváhagyja a tájékoztatót. A leválasztott képfájlok fizikailag a media mappában maradnak: adminisztratív takarítás és a mentések kezelése is szükséges, különösen törlési kérelem esetén. A belépés session-alapú próbálkozáskorlátja csak alapvédelem; publikus tárhelyen szerveroldali rate limiting is szükséges. Valós adatok előtt töröld a fiktív mintarekordokat (először eredmények, utána cikkek és személyek), töltsd ki a beállításokat, állíts be rendszeres védett mentést és ellenőrizd a szerverkonfigurációt. A frontend a kifejezetten nyilvános eredményeket egyetlen lekéréssel tölti; ez kis iskolai adathalmazra célszerű, nem nagy terhelésre. A táblázatos admin nézet kis adathalmazra készült.
