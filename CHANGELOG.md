# Zmiany w motywie FOX.SKLEP.PL

## 3.57.1 – 2026-12-04

- Przeceny: rubryka „Auner (dłuższy termin)” – osobny rabat kampanii dla rozmiarów dostępnych tylko u Auner (magazyny z dłuższym terminem w tabeli „Termin wysyłki”, dziś bl_47903). Zastępuje pozostałe progi (wyprzedaż Powerbike, pozostałe produkty, Starsza kolekcja). Domyślnie 0% = bez rabatu. (Przeniesione z 3.56.1 na 3.57.0.)

## 3.57.0 – 2026-12-04

- Mini baner „Dłuższy czas oczekiwania” dla produktów sprowadzanych od dostawcy (magazyn z dłuższym terminem w tabeli, np. Auner = 10 dni):
  - karta produktu: pomarańczowe pole terminu + dopisek z liczbą dni (po wyborze takiego rozmiaru),
  - koszyk, zamówienie, mini koszyk i okno „dodano do koszyka”: baner z listą tych produktów,
  - strona „Dziękujemy” i mail z potwierdzeniem: ta sama informacja (pole zamówienia „termin_oczekiwanie”),
  - w panelu zamówienia pozycja oznaczona „sprowadzany od dostawcy (X dni rob.)”.

## 3.56.0 – 2026-12-04

- Termin wysyłki – jedno miejsce: WooCommerce → Termin wysyłki (dawne „Ustawienia → Termin wysyłki FOX” i „WooCommerce → Wysyłka dziś / sklep” na jednej stronie; stary adres przekierowuje).
- Tabela „Magazyny Base – dni do wysyłki” (magazyn=dni): rozmiar dostaje termin najszybszego magazynu, w którym jest na stanie; magazyn spoza listy (Powerbike) = „Pozostałe produkty”. Podpowiedź z magazynami widzianymi w ostatniej synchronizacji.
- Auner (bl_47903) = 10 dni roboczych (jednorazowo ustawione w tabeli). Zastępuje osobne pole „Magazyn z długim terminem” z 3.55.0.
- Karta produktu, koszyk i zamówienie biorą liczbę dni z tabeli (różne magazyny mogą mieć różne terminy).

## 3.55.0 – 2026-12-03

- Magazyn z długim terminem: rozmiar dostępny TYLKO w magazynie bl_47903 → wysyłka po 10 dniach roboczych (karta produktu, koszyk, zamówienie). Gdy rozmiar jest też na półce albo u Powerbike – termin standardowy.
  - Synchronizacja stanów z Base (Wysyłka dziś / sklep) zapisuje listę „tylko w bl_47903”; ustawienia: magazyn i liczba dni (WooCommerce → Wysyłka dziś / sklep), licznik rozmiarów w panelu.
  - Produkt wariantowy, którego wszystkie dostępne rozmiary są tylko w tym magazynie – dłuższy termin od razu, przed wyborem rozmiaru.

## 3.54.0 – 2026-12-03

- Dwie godziny graniczne wysyłki (ustawienia terminu wysyłki):
  - sklep stacjonarny – domyślnie 16:30 (towar leżący w sklepie wysyłamy tego samego dnia przy zamówieniu do tej godziny);
  - dostawca (Powerbike i inne magazyny) – 15:00 jak dotąd.
- Karta produktu: termin i „zamów do …” według źródła rozmiaru (sklep → 16:30, dostawca → 15:00).
- Koszyk i zamówienie: termin liczony dla każdej pozycji osobno, wysyłka = najpóźniejsza; licznik tylko do godziny, która faktycznie przesuwa termin (koszyk mieszany po 15:00 – bez licznika do 16:30).
- Etykiety i filtr „Wysyłka dziś” (kategorie, wyszukiwarka) – godzina sklepu stacjonarnego.

## 3.53.1 – 2026-12-03

- Karta produktu: po godzinie granicznej obok „Wyślemy jutro (…)” nie zostaje pusta plakietka (ukryta plakietka „zamów do” i licznik nie zajmują miejsca).

## 3.53.0 – 2026-12-03

- Termin dostawy: sobota w Paczkomacie. Paczka wysłana w piątek (sklep stacjonarny – zamówienie w piątek do 15:00; dostawca – zamówienie w czwartek do 15:00) trafia do Paczkomatu w sobotę; kurier bez sobót (poniedziałek). Niedziele i święta pomijane.
  - Karta produktu: „Dostawa do Paczkomatu: sobota, 06.12 (kurierem: poniedziałek, 08.12)”, gdy terminy się różnią.
  - Koszyk i zamówienie: termin dla wybranej metody („…do Paczkomatu” / „…kurierem” + „Do Paczkomatu już: …”); przed wyborem – oba.
  - Zamówienie: zapisany termin dostawy według metody z zamówienia (Paczkomat / kurier).
  - Ustawienie „Sobota w Paczkomacie” w ustawieniach terminu wysyłki (domyślnie włączone).

## 3.52.0 – 2026-12-02

- Przeceny → „Starsza kolekcja – stały rabat”: rabat X% dla produktów dodanych do sklepu ponad N dni temu (domyślnie 365), bez wykluczonych kategorii (domyślnie ochraniacze moto i rower, z podkategoriami) i bonów.
  - Działa cały czas, także poza kampanią; w kampanii i przy innych promocjach wygrywa większy rabat.
  - Zakres: tylko rozmiary na półce (domyślnie; w koszyku rabat na tyle sztuk, ile leży w sklepie) albo wszystkie.
  - Ceny w sklepie, koszyku i feedach, etykiety rabatu, filtr „Tylko promocje”, Omnibus (historia cen), pasek na karcie produktu z nazwą „Starsza kolekcja” poza kampanią. Codziennie dochodzą produkty, które przekroczyły wiek.
  - Domyślnie wyłączone.

## 3.51.0 – 2026-12-02

- SEO strony głównej – jedno źródło: tytuł i opis tylko w Yoast. Motyw przestał nadpisywać tytuł, og:title, twitter:title, opis i opis w schema (filtry wpseo_* w inc/home-seo.php usunięte; pola w Dostosuj działają tylko bez wtyczki SEO).
- Jednorazowo przy wejściu do panelu: w Yoast strony głównej (ID z „Strona główna wyświetla” – 269766) tytuł „FOX.SKLEP.PL – oficjalny sklep FOX Racing: cross i MTB”, opis „Oficjalny sklep FOX Racing: kaski, odzież i ochraniacze… 14 dni na zwrot, sklep pod Wrocławiem.”; własne og:/twitter: usunięte (dziedziczą z SEO); pola motywu wyczyszczone; odświeżenie indeksu Yoast i cache.

## 3.50.3 – 2026-12-01

- Zestawy (strony kompletów, np. „FOX Titan Sport Junior zestaw ochraniaczy”) w kategoriach i na karcie znów pokazują cenę „Komplet od …” zamiast „Cena na zapytanie”; na karcie zestawu nie ma już przycisku „Zapytaj o cenę”. Moduł cen na zapytanie pomija strony kompletów (mają cenę 0 z założenia).

## 3.50.2 – 2026-11-30

- Poprawka: panel „Dane firmy (GUS)” i pobieranie danych po NIP kończyły się krytycznym błędem (funkcja trybu testowego wywoływała samą siebie).

## 3.50.1 – 2026-11-30

- Dane firmy po NIP: osobny panel WooCommerce → Dane firmy (GUS) – klucz (zapisany ukryty, pole puste = bez zmian, opcja usunięcia), tryb testowy i „Sprawdź połączenie” (logowanie do GUS, przykładowy NIP w GUS i w wykazie VAT). Pola przeniesione z Dostosuj → Narzędzia sklepu; stała FOX_GUS_KEY w wp-config.php nadal ma pierwszeństwo.

## 3.50.0 – 2026-11-30

- Zamówienie – dane firmy po NIP: przy polu NIP przycisk „Pobierz dane z GUS” (i automatycznie po wpisaniu poprawnego NIP, gdy nazwa firmy jest pusta) – uzupełnia nazwę firmy, ulicę, kod i miasto.
  - Źródło: GUS BIR1.1 (klucz: stała FOX_GUS_KEY w wp-config.php albo Dostosuj → Narzędzia sklepu); zapasowo wykaz podatników VAT (MF, tylko czynni płatnicy VAT).
  - Opcja „środowisko testowe GUS” do sprawdzenia działania (dane fikcyjne).
  - Wynik pamiętany 7 dni na NIP, najwyżej 10 sprawdzeń na 10 minut z jednego adresu; do GUS/MF idzie tylko NIP.

## 3.49.3 – 2026-11-25

- Strona główna, atuty pod wstępem: „Wysyłka w 48 h” → „Wysyłka dziś – zamów do 15:00” (także w zapisanych ustawieniach, jednorazowo).

## 3.49.2 – 2026-11-25

- Zwrot: wszędzie 14 dni. Opis strony głównej w Google („…14 dni na zwrot…”), także w danych strukturalnych Yoast (WebPage) – zamiast starego „Zwrot do 30 dni”. Jednorazowo: „30 dni” przy zwrocie/wymianie w zapisanych ustawieniach strony → 14 dni.
- FAQ: nowe pytanie „Jak odstąpić od umowy i zwrócić produkt?” – co uznajemy za zgłoszenie (e-mail kontakt@enduro.sklep.pl, formularz online z linku po odbiorze, papierowy formularz w paczce – dzień doręczenia), samo nadanie paczki bez zgłoszenia – nie. Dopisywane do zapisanego FAQ, jeśli go nie ma.

## 3.49.1 – 2026-11-25

- Strona główna – wysyłka opisana zgodnie z prawdą: produkty z etykietą „Wysyłka dziś” (sklep w Mokronosie Dolnym) wysyłamy tego samego dnia przy zamówieniu do 15:00, pozostałe w 48 godzin. Zmienione: FAQ („Ile trwa dostawa…”), wstęp pod H1 i tekst „O sklepie”.
- Jednorazowa podmiana w zapisanych ustawieniach (tylko gdy jest jeszcze stary tekst).

## 3.49.0 – 2026-11-24

- Strona główna pod Search Console:
  - H1: „Sklep FOX Racing – sprzęt na crossa, enduro i MTB” (zamiast „FOX SKLEP współpracuj z najlepszymi”);
  - wstęp pod H1: „Oficjalny sklep FOX Racing w Polsce: kaski, odzież i ochraniacze…”;
  - tytuł w Google: „Oficjalny sklep FOX Racing – sklep crossowy, enduro i MTB”; opis: „Oficjalny sklep FOX Racing: kaski, odzież i ochraniacze na motocross, enduro i MTB. Wysyłka tego samego dnia, zwrot do 30 dni, sklep pod Wrocławiem.” (nadpisują Yoast; edycja w Dostosuj → Strona główna – SEO);
  - H1 jest pierwszym nagłówkiem: baner kampanii (Black Week) i tytuł dużego banera to już zwykły tekst, nie H2 (wygląd bez zmian).
- Jednorazowa zmiana zapisanych ustawień: podmienia tylko puste albo stare wartości.

## 3.48.0 – 2026-11-17

- „Bez Paczkomatu” dla gabarytów (jak na enduro.sklep.pl): Dostosuj → Narzędzia sklepu → „Bez Paczkomatu – frazy w nazwie produktu” (jedna w linii, puste = wyłączone).
  - Produkt z frazą w nazwie (także nazwa produktu głównego wariantu, bez wielkości liter) → w koszyku i zamówieniu znika „Paczkomat InPost” (inpost_paczkomaty), zostaje kurier i odbiór osobisty; bezpiecznik – gdyby nie została żadna metoda, stawki bez zmian.
  - Komunikaty: karta produktu („wysyłamy kurierem…”), koszyk i zamówienie (lista gabarytów, odświeżana z podsumowaniem).
  - Zmiana fraz przelicza stawki od razu, także w otwartych koszykach.

## 3.47.0 – 2026-11-16

- Karta produktu – rekomendowany serwis (kategoria Amortyzatory FOX z podkategoriami): ramka „Rekomendowany serwis amortyzatorów FOX” – Tucan Bike, „Autoryzowany serwis amortyzacji”, ocena 5,0 w Google Maps, opis, przyciski „Zadzwoń” i „Zleć serwis online”, adres (link do mapy), godziny, e-mail, strona.
- Pomiar kliknięć (Zadzwoń, Zleć serwis, mapa, strona, e-mail) – telefon i komputer osobno, 7 / 30 / 90 dni i ostatnie dni; zdarzenie GA4 `service_click` (`click_type`).
- WooCommerce → Serwis (rekomendacja): statystyki i ustawienia (dane serwisu, ocena, kategorie, włącz/wyłącz).

## 3.46.0 – 2026-11-16

- Strona główna, Rower: zamiast nowości – najpopularniejsze produkty (najczęściej kupowane), tytuł „Najpopularniejsze produkty rowerowe Fox MTB”.
  - Dostosuj → Strona główna → Produkty: osobny wybór „Które produkty – Moto / Rower” (nowe źródło „Najpopularniejsze”). Moto bez zmian (nowości).
- Kafelki kategorii Rower: 8 zamiast 6 – doszły „Koszulki rowerowe Fox” i „Rękawice rowerowe Fox”.
- Jednorazowa zmiana zapisanych ustawień: podmienia tylko stary tytuł „Nowości rowerowe Fox MTB” i dopisuje 2 kafelki (gdy jeszcze ich nie ma).

## 3.45.3 – 2026-11-13

- Przeceny: przeliczanie etykiet w kategoriach nie startowało, gdy WP-Cron nie uruchamiał zadań (komunikat „Trwa przeliczanie…” bez postępu, w kategoriach stare %).
  - Przeliczanie rusza samo po wejściu na stronę Przecen i liczy porcjami z przeglądarki administratora (postęp „X z Y”, przycisk „Przelicz teraz”); na koniec czyści cache stron.
  - Do końca przeliczenia kafelki liczą rabat na bieżąco – także przy danych sprzed 3.45.2.
  - Zabezpieczenie przed równoczesnym liczeniem z crona i z panelu.

## 3.45.2 – 2026-11-12

- Przeceny: po zmianie % (np. „z półki” 30 → 23%) kafelki w kategoriach pokazywały stary rabat do końca przeliczania w tle.
  - Zapis Przecen od razu uruchamia przeliczanie od nowa (przerywa trwające ze starymi ustawieniami).
  - Dopóki dane w tle są ze starych ustawień, kafelki liczą rabat na bieżąco – nowe % widać od razu.
  - W panelu Przecen widać postęp przeliczania („X z Y produktów”); porcje co 15 s zamiast 30 s.

## 3.45.1 – 2026-11-12

- Wyszukiwarka – statystyki konwersji: ciasteczka `fx_sid` i `fx_sq` były usuwane przy każdym wczytaniu strony (skrypt zgód), więc „Do koszyka”, „Zamówienia” i „Sprzedaż z wyszukiwarki” prawie zawsze wychodziły 0, a „Osoby szukające” były zawyżone (nowa sesja na każdej stronie).
  - Sesja przeglądarki w sessionStorage, kliknięte z wyszukiwarki produkty (7 dni) w localStorage; ciasteczka zostają tylko jako zapas.
  - Dodanie do koszyka (formularz produktu i AJAX) wysyła frazę do serwera, który zapisuje ją w sesji koszyka WooCommerce; zamówienie przypisuje frazę z sesji koszyka (zapasowo z ciasteczka).
  - Dane sprzed aktualizacji nie da się odtworzyć – liczby wiarygodne od dnia wgrania.

## 3.45.0
- Asystent AI wydzielony z motywu do osobnej wtyczki „FOX – Asystent AI” (źródło w repozytorium: tools/fox-asystent-ai). Motyw nie zawiera już asystenta (inc/modules/assistant, assets/js/assistant.js, assets/css/assistant.css). Wtyczka używa tych samych ustawień i tabel – rozmowy, statystyki i instrukcje zostają. Kolejność: najpierw motyw 3.45.0, potem wtyczka (przy starszym motywie wtyczka czeka i pokazuje komunikat, bez błędu).

## 3.44.0 – asystent AI: trafniejsze wyszukiwanie
- Rodzaje produktów rozdzielone: zbroje / buzery (też „koszulka z ochraniaczami”, ochraniacz klatki / pleców, żółw, Raceframe, Airframe), nakolanniki i ortezy, nałokietniki, kołnierze; ogólne „ochraniacze” obejmują wszystkie. Na „zbroję” / „buzer” nie trafiają już ortezy ani nakolanniki; „koszulka z ochraniaczami” to zbroja, nie bluza.
- Wyszukiwanie dokłada produkty z kategorii pasującej do rodzaju (np. „Zbroje i buzery”), gdy wyszukiwarka po nazwie nie złapie odmiany słowa albo nazwy modelu; nowe pole „kategoria” w narzędziu (model używa go, gdy instrukcja wskazuje kategorię).
- Instrukcje z zakładki Trening dobierane także po odmianie słowa (np. „zbroi”, „buzera” → instrukcja ze słowami „zbroja”, „buzer”) i mają pierwszeństwo przed ogólnymi zasadami i wynikami wyszukiwarki.
- Ustawienia: wybór modelu z podpowiedziami (gpt-4.1-mini, gpt-4.1 – zalecany, gpt-5-mini, gpt-5) i staranność modeli „myślących”; dłuższy limit czasu dla gpt-5 / o-series.
- Karty: nowe wiersze „Zbroje i buzery”, „Nakolanniki i ortezy”, „Nałokietniki”, „Kołnierze”.

## 3.43.0
- Strona główna: sekcja Instagram nad poradnikami – feed z wtyczki Smash Balloon Instagram Feed ([instagram-feed]), tytuł, nazwa konta i przycisk „Obserwuj” w stylu motywu (nagłówek wtyczki ukryty, żeby nie dublować). Pokazuje się tylko, gdy wtyczka jest włączona. Ustawienia: Dostosuj → Strona główna – Instagram (włącznik, tytuł, konto, link, shortcode, np. [instagram-feed feed=1]).

## 3.42.4 – etykiety na telefonie
- Naklejka Black Week na kafelkach w telefonie dwuwierszowa jak oryginał (lis, „BLACK / WEEK”, czerwony procent; „DO” nad procentem) – mieści się obok serduszka od 360 px szerokości, bez ucinania.
- Telefon: najwyżej 2 etykiety na kafelku (cenowa + jedna informacyjna), mniejsze etykiety i serduszko.
- Kolejność etykiet: cenowa → „Wysyłka dziś” → pozostałe (Nowość, Ostatnie sztuki…).

## 3.42.3
- Poprawka 3.42.2: część kafelków bez etykiety kampanii i Omnibusa, gdy wgranie motywu wypadło w trakcie przeliczania w tle (produkty policzone starszą wersją nie miały gotowych wartości). Teraz produkt bez gotowych wartości liczy się na żywo, w trakcie przeliczania (np. po starcie kampanii) też; przeliczanie zaczęte starszą wersją rusza od nowa.

## 3.42.2 – wydajność kategorii
- Kafelki czytają gotowe wartości policzone w tle (rabat max/min, kampania, najniższa cena z 30 dni) zamiast wczytywać każdy rozmiar i historię cen; na karcie produktu liczone na żywo jak dotąd. Wartości aktualizują się przy zapisie produktu, przy starcie / końcu kampanii i codziennie.
- „Ostatnie sztuki”: stan produktu wariantowego jednym zapytaniem do tabeli stanów WooCommerce zamiast wczytywania wszystkich rozmiarów.
- Przeliczenia w tle (historia cen, mapa rabatów) w krótszych porcjach (8 s) z dłuższymi przerwami – mniejsze obciążenie serwera po wgraniu motywu i przy zmianach kampanii.
- Etykiety na 12 kafelkach: ok. 20 zapytań zamiast ~80.

## 3.42.1
- Wydajność: zebranie listy przecenionych produktów do mapy rabatów (filtr „Wielkość promocji”, „Black Week”, sortowanie) i pierwsze przeliczenie rabatów idą tylko w tle (WP-Cron), a nie w trakcie ładowania strony – po wgraniu motywu, starcie kampanii i o północy strony kategorii nie zawieszają się.

## 3.42.0
- Etykieta kampanii w stylu naklejki Black Week: czarne pole, głowa lisa (wektor, ostra na każdym ekranie), pochyłe grube „BLACK WEEK”, procent w czerwonym polu, czerwony skos w rogu. Na karcie produktu większa; zmienia się z wybranym rozmiarem. Tekst nadal z Narzędzi sklepu – procent ({rabat}) zawsze w czerwonym polu.

## 3.41.2
- Bez narracji „z półki / od ręki” w komunikacji kampanii: jedna etykieta „BLACK WEEK −X%” (bez osobnej „Z PÓŁKI”), pasek na karcie produktu „Black Week: do −30%” (bez listy rozmiarów od ręki), w koszyku sam rabat bez „(od ręki)”. Rabat półki działa dalej – tylko o nim nie mówimy.
- Domyślne teksty kampanii bez „−30% na wyprzedaż i towar z półki”: pasek „Black Week trwa · do końca: …”, podtytuł „Rabaty na FOX moto i MTB – tylko do …”.

## 3.41.1
- W trakcie kampanii etykieta kampanii („BLACK WEEK −X%”) i filtr „Black Week” obejmują wszystkie przecenione produkty – także spoza zakresu kampanii (wykluczone, inne marki). Przełącznik w Narzędziach sklepu.

## 3.41.0
- Etykieta kampanii także na produktach objętych kampanią, które mają własną, równą albo głębszą promocję (np. wyprzedaż Powerbike −30% z wtyczki) – w trakcie kampanii „BLACK WEEK −30%” zamiast „−30%”.
- Nowy filtr „Black Week” (nazwa z Przecen; ?kampania=1): tylko produkty objęte kampanią z rabatem. Pokazuje się tylko w trakcie kampanii, na samej górze filtrów (przed „Wielkością promocji”); strony z filtrem noindex.

## 3.40.0
- Baner kampanii na stronie głównej nad Moto | Rower: nagłówek i podtytuł jak na stronie kampanii, odliczanie do końca (albo do startu w zapowiedzi), przycisk do strony kampanii. Pokazuje się sam w trakcie kampanii (i jako zapowiedź – tyle dni przed startem, co pasek), po końcu znika. Opcjonalne zdjęcie w tle (osobne na telefon). Ustawienia: Dostosuj → Kampania (pasek i podstrona).
- Pasek z odliczaniem na telefonie zawija się do dwóch linii zamiast ucinać odliczanie.

## 3.39.1
- Kampania: puste „Od” w Przecenach (start od razu) – strona kampanii pokazywała „zakończony”, a pasek się nie pojawiał. Teraz puste „Od” = trwa od razu, puste „Do” = bez końca (bez odliczania).

## 3.39.0 – Black Week
Wszystko sterowane datami kampanii z WooCommerce → Przeceny (od / do, włącznik) – po końcu kampanii wraca samo, nic nie trzeba cofać.
- Omnibus: przekreślona cena = najniższa cena z 30 dni (gdy produkt był w tym czasie tańszy – bez przekreślenia); tekst Omnibusa w kolorze podstawowym, 13 px, także na kafelkach. Przełącznik w Narzędziach sklepu.
- Etykiety cenowe: „BLACK WEEK −X%” i „−X% Z PÓŁKI” w trakcie kampanii (czarne / odwrócone), poza kampanią „−X%”; procent od najniższej ceny z 30 dni, zaokrąglany w dół; „DO −X%”, gdy rozmiary mają różne rabaty; poniżej progu (domyślnie 5%) bez etykiety cenowej; na karcie produktu etykieta zmienia się z wybranym rozmiarem; pole „Ukryj etykietę promocyjną” w edycji produktu; teksty i próg w Narzędziach sklepu.
- Filtr „Wielkość promocji”: Wszystkie promocje / od −10% / −20% / −30% / −40% (?promocja=30), tylko progi z produktami w kategorii; w trakcie kampanii pierwszy w filtrach (także gdy był ukryty). Mapa rabatów liczona w tle (kampania + Omnibus), przeliczana przy starcie i końcu kampanii oraz codziennie. Sortowanie „Największa promocja” liczy się z tej samej mapy.
- Zwijane filtry: grupy domyślnie zwinięte, rozwinięta grupa z zaznaczeniem; pod zwiniętą grupą wybrane opcje jako pigułki z ✕; długie listy – 8 pierwszych + „Pokaż więcej”; grupy otwarte przez klienta zapamiętane na czas wizyty; ustawienie „Filtry rozwinięte na start”.
- Pasek z odliczaniem nad nagłówkiem: zapowiedź (N dni przed startem) → „do końca: 1 dzień 06:12:40” → tekst po kampanii do wybranego dnia; tryb liczy przeglądarka (odporne na cache), zamykany krzyżykiem.
- Szablon strony „Kampania (Black Week)”: zapowiedź z odliczaniem → promocja (odliczanie, przyciski Promocje Moto / Rower, 24 największe promocje) → „zakończony” albo przekierowanie 302. Teksty w Dostosuj → Kampania (pasek i podstrona).

## 3.38.0
- Nowy moduł Omnibus (inc/modules/omnibus.php): historia cen w tabeli {prefix}fx_price_log – zapis przy każdej zmianie ceny (panel, import, BaseLinker, REST), skan w tle przy starcie, końcu i zmianie kampanii z modułu Przeceny (ceny dynamiczne) oraz pełny skan raz w tygodniu.
- Przy przecenionych produktach „Najniższa cena z 30 dni przed obniżką: X zł” – pod ceną na karcie produktu, po wybraniu rozmiaru (warianty) i na kafelkach w kategoriach / wyszukiwarce. Cena odniesienia = najniższa cena z 30 dni przed początkiem obecnej obniżki; brak historii (pierwsze 30 dni po wdrożeniu) – cena regularna.
- Procent obniżki (etykieta −X%, „Kupujesz taniej o…”, „Oszczędzasz nawet…”) liczony od najniższej ceny z 30 dni (można przełączyć na cenę regularną).
- Ustawienia: Dostosuj → Narzędzia sklepu (włącz/wyłącz, kafelki, podstawa procentu, tekst). Podgląd ceny odniesienia w edycji produktu i wariantu; WooCommerce → Omnibus – stan historii i ręczny skan.

## 3.37.0
- Nowy moduł „Zapytaj o cenę” (inc/modules/price-ask.php): produkty i warianty z ceną 0 zł (albo bez ceny) nie są do kupienia – także gdy już leżały w koszyku.
- Zamiast „0,00 zł” – „Cena na zapytanie” (karta produktu, kategorie, wyszukiwarka). Przy produktach wariantowych zakres ceny / „Od…” liczy się bez wariantów za 0 zł.
- Na karcie produktu przycisk „Zapytaj o cenę”: rozwija formularz (telefon lub e-mail + wiadomość), zapytanie idzie e-mailem do sklepu (adres z ustawień asystenta, inaczej nadawca WooCommerce) z nazwą, wariantem, SKU i linkiem; obok telefon sklepu. Przy wariantowym przycisk zastępuje „Do koszyka” tylko po wybraniu rozmiaru za 0 zł. Ochrona: pole-pułapka i limit 5 zapytań / 10 min.

## 3.36.3
- Asystent AI: nie wypisuje modeli w tekście i nie pyta „pokazać karty?”. Gdy wyszukał produkty, a nie pokazał kart, motyw pokazuje je sam (do 5 na rodzaj), a pytanie o pokazanie znika z odpowiedzi. Gdy potrzeba jest zbyt ogólna – najpierw pyta, bez wymieniania modeli.

## 3.36.2
- Asystent AI: nie pyta o wagę. Rozmiar dobiera po wzroście (dzieci: wiek i wzrost), a do doprecyzowania – obwód klatki piersiowej (bluzy, kurtki) albo obwód bioder lub pasa (spodnie); kask – obwód głowy. Waga liczy się tylko, gdy klient sam ją poda.
- Dobór rozmiaru: nowy wymiar „obwód bioder” (biodra_cm) z tabel rozmiarów.
- Instrukcje startowe „Badanie potrzeb” i „Rozmiary FOX” zaktualizowane (tylko gdy nie były zmieniane w panelu).

## 3.36.1
- Asystent AI: nieznane słowo (np. „buzzer”, „nitro”) najpierw wyszukuje w sklepie, zamiast pytać klienta, co znaczy. Krótka fraza klienta jest od razu sprawdzana wyszukiwarką sklepu (także z literówką) – gdy pasują produkty, model dostaje ich nazwy i pokazuje karty. Sam rodzaj, kolor czy rozmiar („kask”, „czarne”, „XL”) nie włącza podpowiedzi – wtedy zostaje zwykły wywiad.

## 3.36.0
- Asystent AI: pyta o kolor (odzież, kaski, gogle, rękawice, buty) – razem z pytaniem o rozmiar, bez dopytywania, gdy klientowi obojętnie.
- Wyszukiwanie asystenta: nowy filtr „kolor” – polskie nazwy kolorów dopasowane do angielskich w nazwach FOX (czarny → black, biały → white, szary → grey/graphite/steel itd.) oraz do atrybutu koloru. Gdy w danym kolorze nic nie ma, pokazuje inne kolory i mówi o tym wprost.

## 3.35.3
- Asystent AI: pokazuje wszystkie pasujące modele (np. V1 i V3 w tym samym rozmiarze), nie jeden – gdy model wybierze mniej kart, motyw dokłada kolejne z ostatniego wyszukiwania danego rodzaju (ten sam rozmiar, dostępne; do 5 na rodzaj, 10 razem).
- Asystent AI: krótsze odpowiedzi przy propozycjach – w tekście tylko model i rozmiar, bez pełnych nazw produktów, kolorów i cen (klient ogląda karty).

## 3.35.2
- Asystent AI: karty produktów w osobnych wierszach według rodzaju (np. BLUZY, SPODNIE, KASKI) – maks. 5 kart w wierszu i przycisk „Więcej: [kategoria] →” pod każdym wierszem (kategoria liczona z produktów tego rodzaju); do 10 kart w odpowiedzi.
- Wyszukiwanie: gdy nazwa produktu wskazuje inny rodzaj niż szukany (np. kask w kategorii spodni), produkt jest pomijany.

## 3.35.1
- Asystent AI: „Wyczyść dane” w zakładce Rozmowy – usunięcie tylko rozmów testowych (z trybu testowego) albo wszystkich rozmów i statystyk, opcjonalnie wyzerowanie liczników „Użyto”; potwierdzenie wpisaniem TAK. Instrukcje i case’y w Treningu zostają (tracą tylko link do usuniętej rozmowy).

## 3.35.0
- Asystent AI – każdy produkt osobno: zapytanie o kilka rodzajów naraz („kask, rękawice i gogle”) jest dzielone na osobne wyszukiwania; wynik musi być tego rodzaju produktu (nazwa albo kategoria); asystent omawia produkty po kolei, każdy z własnym rozmiarem.
- Dobór rozmiaru po wzroście, wadze, wieku, pasie, klatce i obwodzie głowy z tabeli konkretnego modelu (wierszowe i kolumnowe tabele; przy różnych wskazaniach – większy rozmiar); dopasuj_rozmiar zwraca też pełny tekst tabeli. Komplet cross można dobrać po wzroście i wadze.
- Junior: dziecko w rozmowie → najpierw produkty juniorskie/dziecięce; „M” dla dziecka = YM (S = YS, L = YL…); spodnie junior w calach; jasna informacja, gdy pokazuje produkty w rozmiarach dorosłych.
- Bez „nie mamy”: wyszukiwanie samo się poszerza (bez koloru → bez rozmiaru → sam rodzaj produktu) i mówi, czym propozycje różnią się od prośby; gdy nie ma nic – telefon i okienko „Zostaw numer – oddzwonimy” (e-mail do obsługi z całą rozmową, wpis w rozmowie, oznaczenie „do obsługi”, limit 3/h, zabezpieczenie przed botami, zdarzenie dataLayer assistant_callback).
- Zasady 15–17 i zaktualizowane instrukcje „Badanie potrzeb” i „Rozmiary FOX” (wywiad: dorośli – wzrost i waga, dzieci – wiek, wzrost i waga), o ile nie były zmieniane w panelu.

## 3.34.0
- Asystent AI: nowe narzędzie sprawdz_u_producenta – gdy klient pyta o cechę produktu, której nie ma w danych sklepu (materiał, pojemność, waga, technologia), asystent sprawdza foxracing.co.uk, potem foxracing.com: po numerze modelu z SKU (np. 36248_001_OS → 36248-001-OS / 36248), a gdy nie trafi – wyszukiwarką producenta po modelu i EAN.
- Ze strony brany jest tylko opis i specyfikacja (bez menu, stopki, polecanych); bezpiecznik – strona musi zawierać numer modelu. Asystent podaje, że to informacja producenta FOX, i nie dopisuje nic od siebie. Pamięć 7 dni (brak wyniku – 1 dzień), limity zapytań.

## 3.33.0
- Asystent AI: zaczepka dopasowana do strony – kask („Nie wiesz, jaki rozmiar kasku…? Podaj obwód głowy”), produkt z kompletu („Dobrać resztę stroju w tej samej grafice?”), produkt, kategoria, koszyk, brak wyników wyszukiwania, strona główna. Po kilku sekundach albo po przewinięciu 40% strony, raz na typ strony, maks. 3 na wizytę, nie po rozpoczęciu rozmowy.
- Po otwarciu czatu ta sama zaczepka jest pierwszą wiadomością, a szybkie pytania dopasowują się do strony (kask: rozmiar, gogle; komplet: reszta stroju; koszyk: dostawa, zwrot).
- Wygląd: ikona „AI” (iskierki), na komputerze napis „Zapytaj asystenta”, znaczek nowej wiadomości przy zaczepce, kropka „online” na telefonie – odróżnia się od dymka WhatsApp.
- Zachęta WhatsApp nie pokazuje się, gdy działa zaczepka asystenta (jedna zaczepka naraz). Teksty zaczepek, czas i włącznik w Ustawieniach asystenta; zdarzenia dataLayer: assistant_teaser, assistant_teaser_click, assistant_open.

## 3.32.4
- Asystent AI: przycisk „Więcej: [kategoria] →” pod kartami produktów – najwęższa kategoria, w której jest co najmniej 80% znalezionych produktów i wyraźnie więcej wyboru niż w czacie (bez Wyprzedaży / Nowości); z filtrem „dla kogo”, gdy klient go podał; zapas – wyniki wyszukiwania dla frazy. Kliknięcia liczone w lejku.

## 3.32.3
- Asystent AI: przycisk „Nowa rozmowa” w nagłówku czatu (pojawia się po pierwszej wiadomości) – czyści historię i zaczyna osobną rozmowę (nowy identyfikator w statystykach).

## 3.32.2
- Asystent AI: dobór rozmiaru dla konkretnego modelu z jego tabeli rozmiarów – nowe narzędzie dopasuj_rozmiar (obwód głowy, pas, klatka, wzrost, stopa w cm; tabele wierszowe i kolumnowe), przy kaskach szukaj_produktow z obwod_glowy_cm (rozmiar dobierany osobno dla każdego modelu).
- Bezpiecznik: „rozmiar 58” przy kaskach traktowany jako obwód głowy, nie jako nazwa rozmiaru (wcześniej odfiltrowywał wszystkie kaski).
- Zasady: gdy klient nie zna wymiaru – M lub L jako najczęstszy wybór i „Tabela rozmiarów”; przed „nie mamy” – ponowne szersze wyszukiwanie. Zaktualizowane instrukcje „Dobór kasku” i „Rozmiary FOX” (o ile nie były zmieniane w panelu).

## 3.32.1
- Asystent AI: przycisk „Zapisz i testuj połączenie” w formularzu ustawień (wcześniej test szedł bez wpisanego, niezapisanego klucza), przy polu klucza widać, czy jest zapisany (…ostatnie 4 znaki).

## 3.32.0
- Nowe: Asystent AI (WooCommerce → Asystent AI) – czat w dymku na stronach sklepu (poza kasą), OpenAI z narzędziami; fakty wyłącznie ze sklepu.
  - szukaj_produktow (własna wyszukiwarka foxa, filtr ceny, rozmiaru na stanie i „dla kogo”, termin wysyłki każdego rozmiaru, przedsprzedaż), szczegoly_produktu (opis, parametry, tabela rozmiarów, kask – obwód głowy, części kompletu i rabat za komplet), pokaz_produkty (karty z ceną, „Wysyłka dziś”, link ?src=asystent, „Do koszyka” przy produktach prostych).
  - status_zamowienia: numer + telefon (ostatnie 9 cyfr), BaseLinker (status, zwroty, przesyłki z linkiem do śledzenia, PackingList bez kodów odbioru), zapas WooCommerce, 6 prób na godzinę; wytyczne do statusów w panelu.
  - przekaz_do_obslugi: e-mail z całą rozmową (Reply-To klienta), opcjonalnie przycisk WhatsApp.
  - Trening: instrukcje do tematów (4 startowe: badanie potrzeb, dobór kasku, rozmiary FOX, komplety) i case’y „Popraw tę odpowiedź” z rozmów, dobór po rdzeniach słów, tester.
  - Statystyki: lejek (rozmowy → polecenia → klik → koszyk → zamówienie do 7 dni → z poleconym produktem), wartość, koszt OpenAI, dzień po dniu, „czego nie znalazł”; archiwum rozmów z wyszukiwaniem, filtrami i CSV; link do rozmowy w zamówieniu.
  - Bezpieczeństwo: tryb testowy (tylko administratorzy), limity (IP, dzień, rozmowa, obsługa), walidacja wejścia, klucz tylko na serwerze, bez danych osobowych dla modelu.

## 3.31.2
- Przeceny: „Tylko marki” (domyślnie FOX) – marka z pola marki produktu (WooCommerce Brands) albo atrybutu „Marka / Producent”, a gdy produkt jej nie ma – z nazwy.
- Przeceny: „Tylko promocje” w kategoriach liczone zbiorczo i trzymane w pamięci (szybko przy 20 tys. produktów).

## 3.31.1
- Przeceny: współpraca z wtyczką „Przeceny Powerbike” – na stronie kampanii stan stałej wyprzedaży (rabat, liczba przecenionych pozycji, automat, ostatni przebieg); kampania działa „z wierzchu”, po jej końcu zostaje stała wyprzedaż.
- Przeceny: zaokrąglenie cen (do grosza / do złotówki / …,99), domyślnie takie samo jak w „Przecenach Powerbike”.

## 3.31.0
- Nowe: WooCommerce → Przeceny – kampania rabatowa (np. Black Week) w podanym czasie, bez zapisu cen w produktach:
  wyprzedaż Powerbike (status z importera, po SKU/EAN) −X%, półka (rozmiary w sklepie stacjonarnym) −Y%, pozostałe −Z%.
  Każdy rozmiar dostaje największy pasujący rabat od ceny regularnej; głębsza istniejąca promocja zostaje.
- Koszyk: rabat półki tylko na tyle sztuk, ile leży w sklepie (reszta – swój próg); domyślnie bez łączenia z rabatem za komplet i „kask + gogle”.
- Wykluczenia produktów i kategorii, pasek na karcie produktu („Black Week: −20%, a na rozmiary od ręki (M, L) −30%”), opis przy pozycji w koszyku, „Tylko promocje” obejmuje kampanię, czyszczenie cache na start i koniec.

## 3.30.0
- Dostosuj → FOX.SKLEP.PL → Filtry w kategoriach: kolejność filtrów przeciąganiem i ukrywanie (Rozmiar, Tylko promocje, Wysyłka dziś, W sklepie, Przedsprzedaż, Dla kogo, Kolor, Parametry z importera). Podgląd na żywo w Dostosuj. Domyślnie Rozmiar na górze.

## 3.29.2
- Filtry: Rozmiar na samej górze (najważniejszy filtr), potem przełączniki (promocje, wysyłka dziś, sklep), Dla kogo, Kolor i parametry.

## 3.29.1
- Filtr „Dla kogo” tylko z nazwy produktu: lady / women → Damskie, junior / youth → Junior, kids → Dziecięce; ochraniacze (nazwa lub kategoria) → Unisex; pozostałe → Męskie. Ręczny wybór w produkcie nadal ma pierwszeństwo.
- Bez atrybutu „Rodzaj” z importera, kategorii i rozmiarów (importer obejmuje tylko produkty z obecnej oferty Powerbike).
- Lista słów Unisex w Narzędziach sklepu: same ochraniacze. Po wgraniu wszystkie produkty są przypisywane od nowa w tle.

## 3.29.0
- Nowe: WooCommerce → Parametry z importera. Parametry produktów pobierane prosto z importera Powerbike na airoh (ten sam adres i klucz co Przedsprzedaż), bez BaseLinkera; dopasowanie po SKU, potem po EAN; parametry wszystkich wariantów trafiają do produktu.
- Zapis jako globalne atrybuty (Przeznaczenie, Wykończenie, Wzór, Szybka, Typ, Materiał, Wiatroszczelne, Rodzaj…) bez zapisu całego produktu; atrybuty wariantowe i ręcznie ustawione/poprawione nie są ruszane.
- Ujednolicenie wartości („Cross / Enduro” = „Cross/Enduro”, „Męski” = „Męskie”, „Czarny|Szary” = dwie wartości, własne zamiany w ustawieniach).
- Filtry z parametrów: grupa pokazuje się w kategorii, gdy ma ją co najmniej 40% produktów i są ≥ 2 wartości; parametry Tak/Nie jako przełącznik (np. „Wiatroszczelne”).
- „Rodzaj” z importera zasila filtr „Dla kogo” („Damskie|Męskie” = Unisex).
- Codzienna synchronizacja o ustawionej godzinie, zapis partiami w tle, przycisk „Sprawdź importer”, lista pozycji bez dopasowania, dziennik.
- Filtry: obsługa dodatkowych grup z dowolnych atrybutów (fx_filter_extra).

## 3.28.0
- Nowy filtr „Dla kogo” w kategoriach i wynikach wyszukiwania: Męskie / Damskie / Junior / Dziecięce / Unisex (adres ?dla=damskie, strony z filtrem noindex).
- Rozpoznawanie automatyczne: ręczny wybór w produkcie → atrybut Płeć/Rodzaj (np. z importera, „Damskie|Męskie” = Unisex) → nazwa (lady, women, junior, youth, kids, dziecięce…) → kategoria → rozmiary (same YS/YM/YL = Junior) → produkty dla każdego (kask, gogle, czapka, akcesoria… – lista w Narzędziach sklepu) → pozostałe Męskie.
- „Męskie” i „Damskie” pokazują też Unisex (do wyłączenia w Narzędziach sklepu).
- Panel: pole „Dla kogo” w edycji produktu (Ogólne), kolumna i filtr „Dla kogo” na liście produktów. Po wgraniu motywu wszystkie produkty są przypisywane w tle (400 na pół minuty).
- Analityka wyszukiwarki liczy też użycie filtra „Dla kogo”.

## 3.27.1
- Kategorie: przy doładowywaniu kolejnych produktów adres w pasku nie zmienia się już na /page/2/, /page/9/… Odświeżenie strony i udostępniony link pokazują listę od początku.
- Powrót z produktu przyciskiem „Wstecz”: lista wczytuje tyle stron, ile klient widział, i wraca w to samo miejsce (do 16 stron, 30 minut).
- Linki /page/N/ dla Google zostają bez zmian (ukryta paginacja, te same adresy).

## 3.27.0 – „Napisz do nas na WhatsApp”
- Dymek w prawym dolnym rogu z okienkiem: temat (dobór rozmiaru, dostępność, status zamówienia…), pytanie i przycisk „Otwórz WhatsApp” z gotową wiadomością.
- Do wiadomości dopisujemy produkt, SKU, wybrany rozmiar i link (na karcie produktu), zawartość koszyka albo numer zamówienia.
- Status „online / odpiszemy od…” według godzin pracy i świąt; zachęta na karcie produktu raz na wizytę.
- Na telefonie dymek nad paskiem „Zamawiam”; na stronie zamówienia domyślnie ukryty.
- Zdarzenia whatsapp_open / whatsapp_click / whatsapp_teaser w dataLayer (GA4).
- Ustawienia: Dostosuj → FOX.SKLEP.PL → WhatsApp. Bez numeru dymek się nie pokazuje.

## 3.26.1 – wyszukiwarka: synonimy-frazy, bez Części i akcesoriów
- Synonimy wielowyrazowe działają w obie strony (np. „nakolanniki” ↔ „ochraniacze kolan”, też w odmianie: „ochraniacz kolana”); dokładnie wpisana fraza ma pierwszeństwo, synonim uzupełnia wyniki.
- Produkty z działu Części i akcesoria nie pojawiają się w wyszukiwarce (decyduje kategoria główna – produkt przypisany też do OFF ROAD / ROWER zostaje). Lista wykluczonych kategorii: Wyszukiwarka → Ustawienia i indeks.

## 3.26.0 – analityka wyszukiwań
- WooCommerce → Wyszukiwarka → Analityka: okresy 7/14/30/60/90/180/365 dni lub własny zakres, porównanie z poprzednim okresem.
- Podsumowanie z wykresami: wyszukania dzień po dniu (z poprzednim okresem), sprzedaż z wyszukiwarki, ostatnie 24 miesiące.
- Raporty: frazy, bez wyników (z tym, co klienci wpisali potem), bez kliknięcia, trendy (rosnące / spadające), produkty, brakujący towar (popyt na niedostępne), zachowanie (źródło wyszukania, urządzenie, pozycja kliknięcia, filtry, kategorie, dni × godziny).
- Sprzedaż z wyszukiwarki: koszyk i zamówienia z produktami znalezionymi wyszukiwarką (do 7 dni od kliknięcia).
- Poprawka frazy jednym kliknięciem (np. „nakolanniki” → „ochraniacz kolan”) – działa od razu w podpowiedziach i na stronie wyników.
- Eksport każdego raportu do CSV (Excel, polskie znaki) i wszystkich zdarzeń; dane JSON dla programu analitycznego (adres z kluczem w panelu).
- Zdarzenia przechowywane 400 dni, dzienne podsumowania na stałe. Bez danych osobowych.

## 3.25.5 – wyszukiwarka: kategorie dopasowane do wyników
- Kategoria w podpowiedziach = najwęższa kategoria, w której jest większość wyników z danego świata (moto / rower), np. „OFF ROAD › Ochraniacze › Kolana i łokcie” zamiast wszystkich ochraniaczy; kaski dalej „OFF ROAD › Kaski” / „ROWEROWY › Kaski rowerowe”.
- Ścieżka nad kategorią: dział + bezpośredni rodzic.

## 3.25.4 – wyszukiwarka: „Często szukane”
- Kliknięcie w podpowiedź „Często szukane” (np. „kask”) od razu pokazuje wyniki dla tej frazy – wcześniej okno się zamykało.

## 3.25.3 – wyszukiwarka: kategorie według rodzaju produktu
- W podpowiedziach kategorie o jeden poziom pod działem (OFF ROAD › Kaski, ROWEROWY › Kaski rowerowe) zamiast modeli; liczba = pasujące produkty.
- Gdy wszystkie wyniki są w jednej kategorii – pod nią jej podział (np. Kaski MTB, Kaski Full Face).

## 3.25.2 – wyszukiwarka w układzie dużych sklepów
- Po lewej podpowiedzi fraz (z wyszukiwań klientów i z nazw produktów) oraz kategorie ze ścieżką.
- Po prawej siatka produktów z dużymi zdjęciami: nazwa i cena (jak foxracing.com), „Zobacz wszystkie” w nagłówku.
- Bez rozmiarów i oznaczeń wysyłki w podpowiedziach (zostaje tylko „Przedsprzedaż”).
- Statystyki zapisują frazy tak, jak wpisał klient (z polskimi znakami).

## 3.25.1 – wyszukiwarka: ścieżka kategorii, większe zdjęcia
- Przy kategorii w podpowiedziach ścieżka nadrzędna (np. „Off Road › Ochraniacze › Kolana”) – każdy poziom klikalny.
- Większe zdjęcia produktów w podpowiedziach (96 px, na telefonie 76 px).

## 3.25.0 – własna wyszukiwarka (zamiast Doofindera)
- Podpowiedzi przy każdej literze liczone w przeglądarce: zdjęcie, cena, rozmiary, „Wysyłka dziś”, „W sklepie”, przedsprzedaż, kategorie.
- Tylko produkty dostępne i w przedsprzedaży – w podpowiedziach i na stronie wyników.
- Polskie znaki, odmiana („kaski”, „rowerowe”), literówki („gogel” → „gogle”), synonimy, SKU i EAN (kod z jednym wynikiem otwiera produkt).
- Kolejność: trafność × mnożniki (sprzedaż, kliknięcia z wyszukiwarki, wysyłka dziś, sklep, promocja, nowość, przedsprzedaż, kategoria, mnożnik produktu) + przypięcia fraz.
- Strona wyników z filtrami motywu (rozmiar, kolor, promocje, wysyłka dziś, w sklepie).
- Statystyki: najczęstsze frazy, frazy bez wyników, najczęściej klikane produkty – WooCommerce → Wyszukiwarka.
- Tryb testu dla administratorów; skrypty Doofindera wyłączane tam, gdzie działa nowa wyszukiwarka.
- Edycja produktu → Ogólne → „Mnożnik w wyszukiwarce”.

## 3.24.3 – szybsza karta produktu na telefonie
- Zdjęcie produktu widoczne od razu – WooCommerce ukrywał galerię do załadowania swoich skryptów (na telefonie kilka sekund).
- Style bloków edytora (17 KB) nie ładują się na karcie produktu i stronie głównej, gdy treść nie ma bloków.
- Style powiększenia zdjęć i marek ładowane bez blokowania wyświetlania strony.
- Wcześniejsze połączenie z Google Tag Manager, Cookie-Script i Doofinder (preconnect).
- Animacja lisa w zaślepce ładowania działa tylko wtedy, gdy zaślepka jest widoczna.

## 3.24.2
- „Wyznacz trasę” (strona główna) i „wyznacz trasę” przy „Do przymierzenia w sklepie” na karcie produktu: nawigacja Google Maps do sklepu od miejsca klienta. Telefon – od razu nawigacja w aplikacji Mapy; komputer – trasa w osobnym oknie na środku ekranu, sklep zostaje pod spodem. Link z Dostosuj (Google Maps albo puste pole) zastępowany nawigacją; inny adres zostaje bez zmian.

## 3.24.1
- Etykieta na kafelku i filtr „Wysyłka dziś” zmieniają się według polskiego czasu: po 15:00 „Wysyłka jutro”, w piątek po 15:00 i w weekend „Wysyłka w poniedziałek”, przed świętem – najbliższy dzień roboczy; podpis filtra „przy zamówieniu do jutra / poniedziałku, 15:00”. Liczone w przeglądarce, więc działa także na stronach z pamięci podręcznej; odświeża się co minutę.

## 3.24.0 – termin wysyłki: wersja ostateczna
- Klient dostaje deklarację terminu na piśmie: ramka „Planowana wysyłka / Przewidywana dostawa” na stronie „Dziękujemy” i w mailach z potwierdzeniem zamówienia (HTML i tekst).
- Bony i produkty bez wysyłki nie wpływają na termin: sam bon w koszyku = bez terminu, na karcie bonu brak ramki wysyłki.
- Pozycje koszyka liczone po ID produktu (produkty bez SKU nie zlewały się poprawnie).
- Bezpiecznik: lista ze sklepu stacjonarnego starsza niż 36 h → wszystko liczone jako „pozostałe” (bez obietnicy „wyślemy dziś”), filtry ukryte, czerwone ostrzeżenie w panelu i dopisek w zamówieniu.
- Po synchronizacji odświeżana pamięć podręczna LiteSpeed tylko dla produktów, u których zmienił się stan w sklepie (powyżej 300 – cały sklep).
- Nazewnictwo: panel „WooCommerce → Wysyłka dziś / sklep”.

## 3.23.0
- Punkty zaczepienia dla wtyczki „FOX – Przedsprzedaż Powerbike” (bez wtyczki nic się nie zmienia): termin koszyka bierze pod uwagę datę przedsprzedaży (filtr fox_bl_delivery_line_dispatch, nagłówek „Przedsprzedaż – planowana wysyłka…”), ramka terminu na karcie produktu pokazuje komunikat przedsprzedaży (fx_ship_cta_override / fx_ship_override w danych wariantu, fioletowy styl), filtr ?przedsprzedaz=1 w filtrach list, w ramce zamówienia pozycja „przedsprzedaż (dostawa do nas ok. …)”.

## 3.22.1
- Zamówienie: zapis pełnej deklaracji terminu dla klienta – pole „termin_deklaracja” (dokładny tekst z koszyka), czas złożenia i czy przed godziną graniczną; przy każdej pozycji, czy była w sklepie stacjonarnym. W karcie zamówienia ramka „Termin zadeklarowany klientowi” z rozbiciem na pozycje. Pola szacowana_wysylka / szacowana_dostawa dla BaseLinkera bez zmian.

## 3.22.0
- Termin wysyłki przebudowany: zero zapytań do BaseLinkera przy przeglądaniu i w koszyku. Termin liczony z listy towaru w sklepie stacjonarnym (synchronizacja kilka razy dziennie): towar w sklepie – wysyłka tego samego dnia przy zamówieniu do 15:00, pozostałe – następnego dnia roboczego. Koszyk = termin najwolniejszej pozycji; liczy się też ilość (3 szt. w koszyku, 1 w sklepie → „pozostałe”). Święta i dni bez wysyłki jak dotąd. Pola dla BaseLinkera w zamówieniu bez zmian.
- Karta produktu: konkretny termin zamiast „Większość zamówień wysyłamy dziś” – „Wyślemy jeszcze dziś / jutro (wtorek) / w poniedziałek (09.11)”, przewidywana dostawa, licznik do 15:00; przed wyborem rozmiaru „Część rozmiarów wyślemy jeszcze dziś”.
- Koszyk: licznik „Zamów w ciągu…” także przy wysyłce jutro (po 15:00 termin się przesuwa).
- Ustawienia → Termin wysyłki FOX: „Towar w sklepie stacjonarnym – po X dniach” i „Pozostałe produkty – po X dniach” zamiast listy magazynów.
- Filtr „Wysyłka 24h” → „Wysyłka dziś” z dopiskiem „przy zamówieniu do 15:00” (towar spoza sklepu i tak wysyłamy w 24h).

## 3.21.3
- Wysyłka 24h / sklep: domyślnie oba filtry z magazynu sklepu (bl_33043, ~2 tys. pozycji). Wcześniej „Wysyłka 24h” brała magazyny „0 dni” z Terminu wysyłki, w tym warehouse_4011644 z ~86 tys. pozycji (magazyn dostawcy) – synchronizacja dociągała SKU dla ~89 tys. produktów. Bezpiecznik: przerwanie przy ponad 15 tys. produktów do sprawdzenia. Przycisk „Przerwij synchronizację”.

## 3.21.2
- Wysyłka 24h / sklep: dziennik synchronizacji w panelu (każde zapytanie do Base z czasem i wynikiem, przykład odpowiedzi Base, magazyny z towarem, powiązanie SKU/EAN, błędy). Otwarty panel sam prowadzi synchronizację krok po kroku (nie czeka na zadania w tle). Blokada przed równoległymi krokami.

## 3.21.1
- Wysyłka 24h / sklep: zapytania zbiorcze do BaseLinkera z czasem do 90 s (było 15 s – „cURL error 28”), 3 próby każdej strony, limit czasu PHP 5 min w tle. „Synchronizuj teraz” działa w tle, panel pokazuje postęp i sam się odświeża. Godziny w panelu w czasie polskim.

## 3.21.0
- Nowe filtry na listach produktów: „Wysyłka 24h” i „Dostępny w sklepie stacjonarnym” (z podpisem: miejscowość i godziny otwarcia). Połączone z rozmiarem sprawdzają konkretny rozmiar.
- Dane z BaseLinkera: synchronizacja w tle o 6:00, 11:00 i 14:00 (do zmiany). Stany wszystkich produktów pobierane zbiorczo (1000 na zapytanie), SKU/EAN dociągane tylko dla nowych produktów z towarem na miejscu; wiązanie po SKU, zapasowo po EAN. Klienci czytają gotową listę – zero zapytań do Base przy przeglądaniu. Sprzedane sztuki znikają z listy od razu po zamówieniu.
- Magazyny: sklep stacjonarny = bl_33043; „Wysyłka 24h” = magazyny z czasem 0 dni w „Termin wysyłki FOX”. Token i katalog Base z tego samego modułu.
- Kafelek produktu: etykieta „Wysyłka 24h”. Karta produktu: „Do przymierzenia w sklepie (Mokronos Dolny): M, L · dojazd” i po wyborze rozmiaru „✓ Wysyłka 24h · ✓ Ten rozmiar jest w sklepie stacjonarnym”.
- Panel: WooCommerce → Wysyłka 24h / sklep – stan ostatniej synchronizacji, lista SKU niepowiązanych ze sklepem, ustawienia, „Zapisz i synchronizuj teraz”.

## 3.20.4
- Pobranie tylko do 300 zł: powyżej znika dostawa „Kurier pobranie” i płatność przy odbiorze, a w podsumowaniu zamówienia pojawia się krótka informacja. Liczy się wartość produktów po rabatach (z VAT, bez dostawy). Limit zmienisz w Narzędziach sklepu (0 = bez limitu).

## 3.20.3
- Dostawa: gdy klient ma darmową dostawę, płatne metody znikają (np. „Kurier InPost: 18,45 zł” obok „Kurier InPost darmowa dostawa”). Pobranie zostaje (lista wyjątków w Narzędziach sklepu).
- „E-Bon na email” tylko, gdy w koszyku są wyłącznie bony podarunkowe (produkt ID 25473 albo „voucher / bon podarunkowy” w nazwie). Bon z innym produktem = zwykła wysyłka.

## 3.20.2
- Cena „Komplet od” (strona kompletu i listy produktów): strój jak dotąd (góra + spodnie z rabatem); pozostałe komplety (np. ochraniacze) – suma dwóch najtańszych dostępnych części. Rabat za komplet wliczony tylko, gdy te dwie części to cały komplet (rabat w koszyku jest za pełny komplet). Wcześniej takie komplety pokazywały „Sprawdź dostępne części”.
- Opis produktu zawsze w całości – usunięte zwijanie i przycisk „Czytaj cały opis”.

## 3.20.1
- Dostosuj → Strona główna – Odkrywaj: przyciski „+ Dodaj kafel” i „− Usuń ostatni” pod listą kafli (pola nowego kafla pokazują się od razu). Limit kafli 12 → 20. Nowy kafel domyślnie „Zawsze (moto i rower)”.

## 3.20.0
- Komplety: własny rabat dla każdego kompletu – pole „Rabat za ten komplet (%)” w edycji produktu (sekcja „Komplet (zestaw)”), na stronie kompletu albo na dowolnej jego części. Puste = rabat domyślny 5% (Dostosuj → FOX.SKLEP.PL → Narzędzia sklepu). Działa w sekcji „Zbuduj komplet”, cenie „Komplet od”, koszyku i etykiecie „w komplecie −X%”.
- Okruszki i „Wróć do…” na karcie produktu: ścieżka zawsze z działu głównego (OFF ROAD, ROWEROWY, CASUAL, Części…), nigdy z kategorii pomocniczych (Prezenty, Pomysł na prezent, Wyprzedaż, Nowości FOX). Produkt w kilku działach trafia tam, gdzie ma więcej kategorii; przy remisie OFF ROAD przed ROWEROWY. Listy do zmiany w Narzędziach sklepu. Adresy produktów bez zmian. Menu podświetla dział produktu.

## 3.19.1
- EAN pod nazwą produktu pobierany najpierw z pola „_woosea_ean” (Product Feed PRO), także dla każdego wariantu; zapasowo z pola WooCommerce „GTIN, UPC, EAN lub ISBN”.

## 3.19.0
- Karta produktu: „Kod produktu” i „EAN” pod nazwą produktu. EAN z pola WooCommerce „GTIN, UPC, EAN lub ISBN” (produktu albo wariantu). Przy wariantach po wyborze rozmiaru kod i EAN zmieniają się na wybrany wariant; bez wyboru widać kod modelu. Kliknięcie kopiuje kod. Linijka „SKU:” na dole karty ukryta (bez dublowania).

## 3.18.0
- Zaślepka ładowania z głową lisa: po kliknięciu w link do innej strony sklepu (albo wyszukaniu) na środku pojawia się lisek, który wypełnia się od dołu, i napis „Ładujemy stronę…”. Pokazuje się dopiero po ~0,3 s, więc szybkie przejścia nie migają. Pomija nowe karty, kotwice, telefon/e-mail, pobieranie, linki zewnętrzne i dodawanie do koszyka. Znika po „Wstecz” i awaryjnie po 12 s. Logo jako SVG w kodzie – bez dodatkowych plików.
- Wyłącznik i tekst: Dostosuj → FOX.SKLEP.PL → Ogólne.

## 3.17.0
- Strona główna, sekcja „Przymierz, zanim kupisz”: animowana mapa dojazdu do sklepu. Granica Wrocławia, A8, A4 i trasy samochodem z danych OpenStreetMap; trasa rysuje się po dojechaniu do sekcji, zakładki: z Rynku (10,1 km, ok. 20 min), z lotniska, ze stadionu, z A4 (każda ok. 15 min). Liczniki km/min i „< 1 km od granicy Wrocławia”. Lekki SVG – bez Google Maps, bez ciasteczek, bez zewnętrznych skryptów. Na telefonie mapa przybliża się do tras.
- Wyłącznik: Dostosuj → FOX.SKLEP.PL → Strona główna – sklep stacjonarny → „Animowana mapa dojazdu”.

## 3.16.1
- Przełącznik automatycznego menu przeniesiony do Dostosuj → Menu (pierwsza pozycja: „Menu główne (automatyczne)”), tam gdzie układa się menu.

## 3.16.0
- Nowość (do przetestowania): automatyczne menu główne z kategorii. Pasek górny zostaje z Wygląd → Menu, a pozycje będące kategoriami dostają panel zbudowany sam z podkategorii z produktami dostępnymi do kupienia (puste i wyprzedane znikają, także z paska). Kolumny w kolejności z Produkty → Kategorie, do 8 linków pod kolumną + „Więcej →”, 4. poziom (np. Proframe) gdy jest go mało. Nazwy skracane z powtórzeń („Koszulki rowerowe FOX” → „Koszulki”).
- Włączenie: Dostosuj → FOX.SKLEP.PL → Menu główne (automatyczne). Podgląd bez włączania dla administratora: ?fx_menu=auto.
- Edycja kategorii: pola „Nazwa w menu” i „Ukryj w menu głównym”.

## 3.15.5 – bez pustych podkategorii w pigułkach
- Pigułki podkategorii nad listą produktów pokazują tylko kategorie, w których klient coś zobaczy: jest choć jeden opublikowany, nieukryty produkt (a gdy sklep ukrywa wyprzedane – dostępny). Kategorie z samymi wyprzedanymi lub ukrytymi produktami znikają z pigułek (adresy kategorii bez zmian).
- Wynik zapamiętywany na 6 h, odświeżany przy zmianach produktów i kategorii.

## 3.15.4 – filtr koloru dla produktów z wariantami
- Naprawa (błąd z 3.12.4): filtr „Kolor” pomijał produkty z wariantami (np. buty z rozmiarami), w których kolor jest przypisany do produktu. W kategoriach pokazywały się tylko kolory produktów prostych. Zasada „tylko produkty proste” dotyczy już wyłącznie rozmiarów (tam import dokleja całą listę).
- „Informacje dodatkowe”: kolor pokazuje się zawsze, także gdy przy atrybucie „Kolor” jest odznaczone „Widoczny na stronie produktu” (filtr fx_always_visible_attrs).

## 3.15.3 – ikona cookies nie zasłania paska „Zamawiam”
- Telefon: pływająca ikona ustawień cookies (Cookie-Script) i inne małe pływające ikony z zewnątrz (np. czat Doofindera) są podnoszone nad dolny pasek z sumą koszyka i przyciskiem „Zamawiam”. Duże banery i okna nie są przesuwane.

## 3.15.2
- Porównanie kasków V3 RS / V3 / V1 z powrotem pod opisem produktu (wyżej, przed opisem, zostaje tylko „Zbuduj komplet”).

## 3.15.1 – komplet: wszystko zaznaczone
- „Zbuduj komplet”: wszystkie dostępne części (także kask, gogle) są domyślnie zaznaczone – klient odznacza to, czego nie chce. Rabat za zestaw liczy się jak dotąd z części stroju.
- Gdy brakuje rozmiaru: „Wybierz rozmiar: Kask – albo odznacz, jeśli nie potrzebujesz.”

## 3.15.0 – komplet i porównanie wyżej, długi opis zwinięty
- „Zbuduj komplet” zaraz pod zdjęciami i ceną – przed opisem produktu (wcześniej długie opisy spychały go daleko w dół).
- Porównanie kasków V3 RS / V3 / V1 także przed opisem.
- Długi opis produktu zwinięty do ok. 640 px z przyciskiem „Czytaj cały opis” / „Zwiń opis”. Cała treść zostaje w kodzie strony – Google widzi ją jak dotąd.
- Poprawka CSS: usunięte dwa nadmiarowe nawiasy po stylach porównania kasków (mogły blokować kolejne reguły).

## 3.14.4 – porównanie kasków jak na foxracing.com
- Trzy kolumny (V3 RS, V3, V1) bez kolumny z nazwami cech – pod zdjęciami wiersz „Szczegóły”, a każda komórka to pełne zdanie (np. „Homologacje DOT i ECE 22.06”, „Waga 1270 g (rozm. M)”); brak cechy = „—”. Ten sam układ na komputerze i telefonie.
- Filtr fx_hc_rows: wiersze jako [ V3 RS, V3, V1 ] (bez etykiet).

## 3.14.3 – porównanie kasków na telefonie
- Telefon: wszystkie trzy modele widoczne naraz, bez przewijania w bok. Nazwa cechy jest osobnym wierszem nad wartościami, a kolumny modeli zajmują całą szerokość.
- Nagłówki kolumn wyrównane do góry (zdjęcia w jednej linii także przy różnej długości opisu).

## 3.14.2 – waga kasków i poprawna cena „od”
- Porównanie kasków: nowy wiersz „Waga (rozmiar M)” wg tabel rozmiarów FOX – V3 RS 1270 g, V3 1270 g, V1 1240 g (±50 g) oraz zakres XS–XXL.
- „od … zł” liczone tylko z kasków za co najmniej 500 zł (filtr fx_hc_min_price) – wcześniej łapały się gąbki policzkowe do kasku V1 za 89 zł.
- Rozpoznawanie kasku tylko po nazwie zaczynającej się od „Kask” (części typu „gąbki do kasku V1” nie dostają już porównania).

## 3.14.1 – zdjęcia i linki do porównania kasków
- Wygląd → Dostosuj → FOX.SKLEP.PL → „Porównanie kasków V3 RS / V3 / V1”: własne zdjęcie i adres przycisku dla każdego modelu. Puste pola = jak dotąd (zdjęcie z produktów, kategoria modelu / wyszukiwanie).

## 3.14.0 – porównanie kasków V3 RS / V3 / V1
- Na kartach kasków motocyklowych FOX V1, V3 i V3 RS (rozpoznanie po nazwie) pod opisem pojawia się sekcja „3 poziomy ochrony – porównanie kasków FOX”: zdjęcie każdego modelu, krótki opis, cena „od …” (najtańszy dostępny kask modelu), przycisk do kategorii modelu (albo wyszukiwania) i tabela różnic po polsku (Mips, homologacje, rozmiary, skorupa, wentylacja, wyściółka, interkom, nawadnianie, zawartość zestawu).
- Oglądany model wyróżniony („Oglądasz”), na telefonie tabela przesuwana w bok z przyklejoną pierwszą kolumną.
- Treść i modele można zmienić filtrami fx_hc_models / fx_hc_rows (inc/modules/helmet-compare.php).

## 3.13.4 – rozmiary i nazwa koloru
- Przyciski rozmiarów z dłuższą nazwą („Uniwersalny”, „Junior”) są szersze – tekst nie jest ucinany.
- „Kolor: …” przy rodzinie kolorów: gdy nazwa produktu nie zawiera osobnej nazwy koloru (np. „Gogle … Vue Arc – Vivid”), pokazuje kolor z atrybutu albo z wtyczki FOX Smart Color, a w ostateczności ostatnie słowo nazwy – zamiast całej nazwy produktu.

## 3.13.3 – bez napisu „Rozmiar: …”
- Nad przyciskami rozmiarów zamiast napisu „Rozmiar: 46” jest sam przycisk „Tabela rozmiarów” (po lewej). Wybrany rozmiar widać na zaznaczonym przycisku. Produkty bez tabeli rozmiarów – napis zostaje.

## 3.13.2 – jedna cena i przycisk tabeli rozmiarów jak „Ulubione”
- Karta produktu z wariantami o różnych cenach: po wyborze rozmiaru cena pod nazwą zmienia się na cenę tego wariantu (z przekreśloną ceną regularną przy promocji). Druga cena nad przyciskiem „Dodaj do koszyka” nie jest już pokazywana. Bez wybranego rozmiaru – zakres „od–do” jak dotąd.
- Ramka „Oszczędzasz nawet…” po wyborze rozmiaru pokazuje oszczędność dla tego wariantu („Kupujesz taniej o … – cena detaliczna …”); gdy wariant nie jest w promocji – ramka się chowa.
- „Tabela rozmiarów” wygląda jak „Ulubione”: biały, zaokrąglony przycisk z jasną obwódką (po najechaniu ciemna), w wierszu wyboru rozmiaru.

## 3.13.1 – tabela rozmiarów przy wyborze rozmiaru
- Przycisk „Tabela rozmiarów” przeniesiony do wiersza wyboru rozmiaru (po prawej od „Rozmiar: …”), w stylu przycisków sklepu (obrys, zaokrąglony, jak „Ulubione”). Produkty bez wyboru rozmiaru – przycisk zostaje na swoim miejscu, w tym samym stylu.
- Poprawione łamanie tekstu w ramce „−20% Kup kask z goglami…” (tekst rozjeżdżał się na trzy kolumny).

## 3.13.0 – wydajność (PageSpeed)
- Przelewy24: skrypty płatności dla zamówienia blokowego (React + biblioteki WooCommerce Blocks, ok. 750 KB JS) ładują się tylko w koszyku i na stronie zamówienia, a nie na każdej stronie sklepu.
- Instagram Feed: style tylko na stronach z kanałem Instagrama.
- Style bloków edytora wyłączone na listach produktów.
- Czcionki DM Sans i Outfit z serwera sklepu: motyw sam pobiera je raz z Google Fonts (tylko znaki łacińskie + polskie), wstawia krótki @font-face do strony i wstępnie ładuje czcionkę tekstu. Gdy pobranie się nie uda – zostaje Google Fonts jak dotąd.
- Baner na stronie głównej (Moto/Rower lub zdjęcie główne) ładuje się od razu z wysokim priorytetem (wcześniej było leniwe ładowanie – opóźniało LCP).
- Miniatury na listach produktów: właściwy atrybut sizes (telefon pobiera mniejszy plik zamiast 600 px), pierwsza miniatura bez leniwego ładowania.
- Każdą zmianę można wyłączyć filtrem fx_perf_* (inc/modules/performance.php).

## 3.12.6 – lżej przy imporcie i pracy wtyczek w tle
- Zapis produktu (import BaseLinkera, synchronizacja stanów, wtyczka kolorów, opisy zdjęć) nie czyści już pamięci podręcznej motywu po każdym produkcie: filtry kategorii, rodziny kolorów, komplety i propozycje kask+gogle odświeżają się zbiorczo, 90 s po pierwszej zmianie. Wcześniej przy setkach zapisów sklep co chwilę budował te dane od nowa przy wizytach klientów.
- Ręczny zapis produktu w panelu odświeża dane od razu, jak dotąd.

## 3.12.5 – rabat na gogle od ceny regularnej
- Rabat −20% na gogle z kaskiem liczony od ceny REGULARNEJ, nie od promocyjnej: gogle 400 zł w promocji za 350 zł kosztują z kaskiem 320 zł (a nie 280 zł).
- Gdy promocja jest już głębsza niż −20% od regularnej, zostaje cena promocyjna – rabaty się nie sumują.
- W koszyku przekreślona cena regularna i dopisek „−20% od ceny regularnej z kaskiem”; kafelki z propozycjami gogli i zapowiedź na karcie gogli pokazują cenę liczoną tak samo.

## 3.12.4 – filtr rozmiarów tylko z widocznych produktów
- Filtr „Rozmiar” w kategorii bierze rozmiary wyłącznie z produktów widocznych na liście (pomija ukryte w katalogu i – gdy sklep ukrywa niedostępne – wyprzedane).
- Rozmiary przypisane „na sztywno” do produktu liczą się tylko w produktach prostych. Produkty z wariantami (np. gogle z wariantem OS, którym import przypisał całą listę rozmiarów) już nie dokładają do filtra pełnej listy YXS…42.
- Efekt: w VUE (same rozmiary uniwersalne) filtr rozmiaru znika, tak jak w AIRSPACE.

## 3.12.3 – moto z moto, rower z rowerem
- Kask motocyklowy dostaje tylko gogle moto, rowerowy – tylko rowerowe (propozycje w oknie, w koszyku, na karcie gogli). Świat rozpoznawany po kategoriach (Moto/Rower z Dostosuj, „off-road” / „rowerowy”), a gdy kategorie nie rozstrzygają – po nazwie.
- Rabat −20% na gogle też tylko w parze z kaskiem z tego samego świata.
- W kompletach: strój moto dobiera kask i gogle moto, rowerowy – rowerowe.

## 3.12.2 – gogle w trzech półkach cenowych
- Oferta do kasku pokazuje po jednych goglach z każdego modelu: MAIN, AIRSPACE, VUE (od najtańszego), w każdym najlepiej pasujące do kasku (grafika, kolor, nazwa, czarne/białe). Nad nazwą podpis modelu.
- Przy każdych goglach link „inne kolory MAIN/AIRSPACE/VUE →” (kategoria modelu), pod listą przycisk „Zobacz wszystkie gogle i kolory”.

## 3.12.1 – gogle dopasowane do kasku
- Propozycje gogli do kasku tylko pasujące: 1) ta sama grafika, 2) ten sam kolor (także polskie nazwy kolorów), 3) podobna nazwa, 4) czarne albo białe. Gogle w innych kolorach nie są proponowane. Kask junior – gogle junior, kask dorosły – gogle dorosłe.

## 3.12.0 – oferta „Kask + gogle −20%”
- Na każdy kask w koszyku jedne gogle (najdroższe) tańsze o 20% – naliczane automatycznie, bez kodu. Nie łączy się z rabatem za komplet (liczy się korzystniejszy). Procent w Dostosuj → Narzędzia sklepu (0 = wyłączone).
- Komunikacja na całej ścieżce: karta kasku („Kup kask z goglami – gogle 20% taniej”), okno po dodaniu kasku („Dorzuć gogle i zgarnij −20%” – 3 gogle: najpierw ta sama grafika, potem najczęściej kupowane; cena przekreślona i po rabacie; „Dodaj” bez wychodzenia z okna dla gogli bez wersji), karta gogli z kaskiem w koszyku (cena po rabacie), koszyk (przypomnienie z propozycjami, przy goglach „−20% z kaskiem” i wiersz „Rabat kask + gogle”).
- Szyby, zrywki, daszki, wkładki itp. nie są traktowane jako gogle ani kask.

## 3.11.4 – cena kompletu tylko za bluzę i spodnie
- „Komplet od” na liście i na stronie kompletu = najtańszy dostępny rozmiar bluzy/koszulki + najtańszy dostępny rozmiar spodni (z rabatem za komplet). Kask, buty, gogle i rękawice nie wchodzą do ceny „od”; niedostępne rozmiary też nie. Gdy bluzy albo spodni nie ma na stanie – „Sprawdź dostępne części” zamiast ceny.
- Podstawa kompletu (rabat) to zawsze góra stroju + spodnie, także w starych kompletach ze Smart Composite; buty, kask, gogle w „Zbuduj komplet” są propozycją (domyślnie odznaczone), rękawice zaznaczone.

## 3.11.3
- Miniatury innych kolorów na liście produktów o 20% większe (komputer 48 px zamiast 40, telefon 41 px zamiast 34).

## 3.11.2
- Atrybut „wariant” z BaseLinkera (pa_blvariant) wyświetlany klientom jako „Rozmiar” (karta produktu, koszyk, zamówienie, e-maile). W panelu nazwa bez zmian.

## 3.11.1 – komplety: gogle i kask
- Do stroju dobierane są gogle i kask w tej samej grafice – gdy nazwa ma wspólne słowo grafiki (np. „Frame”, „Thorn”, „Nitro”, nie sam kolor), najlepiej też kolor. Bez wspólnej grafiki nic nie jest dobierane. Strój junior – tylko produkty junior. Wyłączenie: filtr fx_kit_add_gear.
- W „Zbuduj komplet” gogle i kask są propozycją: domyślnie odznaczone (zaznacza się je kliknięciem albo wyborem rozmiaru). Rabat za komplet wymaga tylko części stroju; dobrane rękawice, gogle i kask w koszyku też dostają rabat.
- Podpisy kafelków: „Gogle”, „Kask”. „Dokończ komplet” w koszyku proponuje też gogle i kask.

## 3.11.0 – komplety: rękawice Dirtpaw i „Dokończ komplet” w koszyku
- Strój bez rękawic tej samej grafiki dostaje rękawice FOX Dirtpaw w kolorze stroju (po słowach koloru w nazwie, np. „180 Frame Blue” → „Dirtpaw … Blue”; brak dopasowania → czarne; strój junior → rękawice junior). Dotyczy kompletów automatycznych i ze starej wtyczki; ręcznie ustawionych kompletów nie zmienia. Wyłączenie: filtr fx_kit_add_gloves.
- Rabat za komplet liczy się jak dotąd (bluza + spodnie wystarczą); dobrane rękawice, jeśli są w koszyku, też dostają rabat.
- Koszyk: sekcja „Dokończ komplet” z brakującymi częściami kompletów z koszyka (do 4 produktów) i informacją o rabacie.

## 3.10.4 – komplety: bluza motocyklowa jako część stroju
- „Bluza motocyklowa FOX …” jest teraz rozpoznawana jako góra stroju (jak „koszulka”), więc komplet łączy bluzę, spodnie i rękawice tej samej grafiki. Wcześniej bluza nie była częścią kompletu – na bluzie 180 BNKR komplet był z samych spodni i rękawic, a na 180 Frame Blue (bez rękawic) nie było go wcale.
- Dopisek sezonu na końcu nazwy („… FRAME BLUE 26”) nie rozbija już kompletu.
- W kafelku kompletu podpis „Bluza” zamiast „Koszulka” dla bluz.

## 3.10.3 – spójne sekcje pod produktem
- „Produkty z tej samej serii” i „Sprawdź podobne produkty” w tej samej siatce: 4 równe kolumny (telefon: 2), te same odstępy, nagłówki i linie oddzielające. „Sprawdź podobne” pokazuje 8 produktów (2 rzędy po 4).

## 3.10.2 – koszyk bez wyboru dostawy
- W koszyku nie ma już wyboru metody dostawy ani „Wysyłka do: …” – klient wybiera dostawę raz, w zamówieniu.
- Zamiast tego jedna linijka „Dostawa: od 15,00 zł – sposób dostawy wybierzesz w następnym kroku” (najniższa płatna stawka ze stref wysyłki) albo „Gratis” po przekroczeniu progu darmowej dostawy.

## 3.10.1 – porządek w filtrze rozmiarów
- „XL - DOSTAWA 24H”, „XL - DOSTAWA 24H - DOSTAWA 24H” i „XL” to w filtrze jeden przycisk „XL” (wybranie go pokazuje produkty ze wszystkimi tymi wariantami).
- W filtrze tylko krótkie rozmiary (do 5 znaków) oraz Junior i Uniwersalny; pomijane listy typu „10|11|12”, kody „002” i długie zestawy („XS/SM/MD”, „XXL/3XL”). Limit można zmienić filtrem fx_size_filterable.
- Stare linki z pełną nazwą („?rozmiar=xl-dostawa-24h”) dalej działają.

## 3.10.0 – termin wysyłki i dostawy (BaseLinker) w motywie
- Kod „FOX – Termin wysyłki i dostawy” 1.2.1 przeniesiony do motywu (inc/modules/delivery.php + delivery-core.php): termin całego koszyka z magazynów BaseLinkera, w koszyku, w zamówieniu i w oknie „Produkt został dodany do koszyka”. Te same ustawienia (Ustawienia → Termin wysyłki FOX, token zostaje) i te same pola zamówienia dla BaseLinkera (szacowana_wysylka, szacowana_dostawa, _fox_dispatch_date, _fox_delivery_date).
- Polskie święta ustawowe doliczane automatycznie do dni bez wysyłki (karta produktu i obliczanie terminu).
- Karta produktu: komunikat jak w 1.2.1 („Większość zamówień wysyłamy jeszcze dziś” + plakietka „zamów do 15:00”, nad przyciskiem), korzysta z ustawień „Termin wysyłki FOX”.
- Bezpiecznie razem ze starym fragmentem: gdy fragment/wtyczka z tym kodem jest włączona, motyw nie ładuje swojej kopii (brak błędu „Cannot redeclare”).

## 3.9.6 – komunikat o wysyłce na karcie produktu
- Pod „Dodaj do koszyka” (jak na enduro.sklep.pl): w dzień roboczy przed 15:00 zielone „Zamów do 15:00 — większość produktów wysyłamy jeszcze dziś” z licznikiem; po 15:00, w weekend i w święta neutralne „Sprawdź dokładny termin wysyłki przed zakupem”. Czas polski, polskie święta ustawowe liczone automatycznie (także Wielkanoc, Boże Ciało, Wigilia).
- Ukrywa się przy niedostępnym wariancie. Godzina graniczna i włączanie w Dostosuj → Narzędzia sklepu.

## 3.9.5 – faktura i NIP
- W zamówieniu „Chcę otrzymać fakturę na firmę” – po zaznaczeniu pole „Numer NIP” (wymagane). Jak na enduro.sklep.pl: te same nazwy pól i to samo pole zamówienia `_vat_number`.
- Sprawdzanie NIP: puste → „NIP jest wymagany”, zła suma kontrolna → „NIP jest niepoprawny”. Akceptuje spacje, myślniki i prefiks PL (zapisuje same cyfry); numery UE z prefiksem kraju przepuszcza.
- NIP widoczny w panelu zamówienia, na stronie podziękowania, w „Moje konto” i w e-mailach.
- Gdy ten sam fragment kodu działa już w innej wtyczce, motyw nie dubluje pól.

## 3.9.4 – nagłówek: logo po lewej, wyszukiwarka na środku
- Logo w lewym rogu, duża wyszukiwarka na środku (czarna ramka, podpowiedź „np. kask V1, buty, strój na crossa”, przycisk „Szukaj”).
- Telefon: wyszukiwarka zawsze widoczna pod logo, na całą szerokość (zamiast ikonki lupy).

## 3.9.3 – prowadzenie do zamówienia
- Okno „Produkt został dodany do koszyka”: zdjęcie, rozmiar, cena, pasek darmowej dostawy, suma koszyka, „Kontynuuj zakupy” / „Przejdź do koszyka” i „lub od razu: Zamawiam”. Działa po dodaniu z karty produktu i z listy (AJAX). Na telefonie wysuwa się od dołu.
- Komputer: czarny przycisk „Zamawiam | suma” w nagłówku (nagłówek jest przyklejony, więc widoczny cały czas), gdy w koszyku coś jest. Licznik koszyka na czerwono.
- Telefon: pasek na dole ekranu z liczbą produktów, sumą i przyciskiem „Zamawiam” (poza stroną zamówienia i stronami kompletów).
- Poprawiony przycisk w komunikatach („Zobacz koszyk” był czarny na czarnym).

## 3.9.2 – wygląd zamówienia i strony podziękowania
- Metody płatności i dostawy jako kafelki: cały kafelek klikalny, wybrany obramowany na czarno, opis metody w środku kafelka.
- Zamówienie: dane klienta po lewej w białych kartach (imię i nazwisko obok siebie), po prawej podsumowanie z płatnością (przyklejone przy przewijaniu); na telefonie jedno pod drugim. Duży przycisk „Kupuję i płacę” na całą szerokość.
- Koszyk, zamówienie i konto zawsze z marginesami motywu, także gdy strona jest zbudowana w Elementorze (wcześniej treść przyklejona do lewej krawędzi).
- Strona podziękowania: wyśrodkowana, podsumowanie (numer, data, kwota, płatność) w jednym pasku, tabela zamówienia i adresy w kartach.

## 3.9.1 – zamówienie
- Oświadczenie Przelewy24 (regulamin i obowiązek informacyjny) zaznaczone od razu, także po zmianie metody płatności lub dostawy.
- „Wysłać na inny adres?” domyślnie odznaczone.

## 3.9.0 – strona główna bez ryzyka SEO
- Tytuł i opis strony głównej domyślnie z Yoast (te same co dziś: „Oficjalny sklep FOX Racing - FOX.SKLEP.PL”).
- H1 i wstęp jak na obecnej stronie głównej („FOX SKLEP współpracuj z najlepszymi” + ten sam akapit); sekcja na dole z obecnym H2 „FOX.SKLEP.PL – najnowsze kolekcje, szeroki wybór, fachowe doradztwo.” i jego tekstem, a pod nim dodatkowe treści.
- Poradniki: 6 ostatnich wpisów (jak dziś), liczba do ustawienia w Dostosuj (1–9).
- Nowe propozycje tytułu i H1 pod Search Console zostają do wpisania w Dostosuj później.

## 3.8.5
- Import tabel rozmiarów: przy tabelach bez rozpoznanych przypisań „Brak przypisań – szczegóły” (pola tabeli i wpisy w ustawieniach CommerceKit), żeby dopasować import.
- Wtyczka podglądu 1.2.0: zaimportowane tabele widać w Produkty → „Tabele rozmiarów (nowy motyw)” także przed włączeniem motywu (wcześniej „Nieprawidłowy typ treści”).

## 3.8.4
- Import tabel rozmiarów dostępny także przed włączeniem motywu – we wtyczce „FOX – podgląd motywu” 1.1.0 (Narzędzia → Import tabel rozmiarów). Motyw nie dubluje narzędzia, gdy wtyczka jest włączona.

## 3.8.3 – poprawki po porównaniu SEO na fox.sklep.pl
- Dane produktu dla Google (Product, cena, dostępność) zawsze na stronie produktu – w podglądzie na fox.sklep.pl ginęły na części produktów.
- „Jedna karta na model” (kolory) domyślnie wyłączona: lista kategorii ma te same produkty i te same strony /page/N/ co obecny sklep.
- Strona listy poza zakresem (/page/N/ większa niż liczba stron) → 301 do ostatniej strony zamiast 404.

## 3.8.2 – porównanie SEO na działającym sklepie
- Nowa wtyczka „FOX – podgląd motywu i porównanie SEO” (tools/fox-podglad, osobny zip): nowy motyw widoczny na fox.sklep.pl tylko z kluczem podglądu (klienci i Google widzą obecny motyw, podgląd ma noindex i omija cache), a Narzędzia → Porównanie SEO porównuje obie wersje tych samych adresów jako gość. Lista adresów: 71 stron z największym ruchem w Search Console.
- Porównanie SEO w motywie korzysta z trybu „ten sam sklep”, gdy wtyczka jest włączona; sprawdza też, czy podgląd nie został podany z cache.

## 3.8.1 – SEO 1:1 ze sklepem fox.sklep.pl
- Tabele rozmiarów mają własne strony pod starymi adresami CommerceKit: /ckit_size_guide/nazwa/ (40 adresów z ruchem w Google). Import tabel zachowuje adres oraz tytuł i opis SEO z Yoast. Gdy CommerceKit jest włączony, adresy dalej obsługuje on. Stary adres tabeli, której nie ma w motywie → 301 do strony „Tabela rozmiarów”.
- Opis kategorii bez dolnego opisu zostaje w całości nad produktami (jak w obecnym sklepie) – motyw nie przenosi już części tekstu pod listę.
- Produktów na stronę: domyślnie 12, jak w obecnym sklepie (Dostosuj → Narzędzia sklepu).

## 3.8.0 – porównanie SEO przed startem
- Narzędzia → „Porównanie SEO”: dla listy adresów pobiera tę samą podstronę ze starego sklepu i ze strony z nowym motywem i porównuje kod HTTP, tytuł, opis, canonical, robots, H1, nagłówki H2/H3 (które zniknęły, które doszły), ile zdań tekstu ze starej strony jest na nowej, dane strukturalne, okruszki, produkty linkowane z listy, linki w treści i obrazki bez alt. Wynik w tabeli + raport CSV. Nic nie zmienia w sklepie.
- Produktów na stronę w kategoriach tyle co w starym motywie (wiersze × kolumny z ustawień WooCommerce), mimo 3 kolumn w nowym układzie – /page/2/, /page/3/ pokazują te same produkty co dotąd. Można zmienić w Dostosuj → Narzędzia sklepu.
- Kropki kolorów na liście produktów mają opis (alt) „Nazwa produktu – kolor”.

## 3.7.0 – zarządzanie stroną główną w Dostosuj
- Każda sekcja strony głównej ma „Pokaż sekcję”: baner (pojedynczy), Moto / Rower, H1 i wstęp, kategorie Moto / Rower / Casual (osobno), produkty, Odkrywaj, duże kafle, dyscypliny, zawodnik, poradniki, najczęstsze pytania, sklep stacjonarny, „O sklepie”.
- Liczba kafli do ustawienia: Odkrywaj 1–12, duże kafle 1–8, dyscypliny 1–8. Po zmianie liczby od razu pojawiają się pola kolejnych kafli (zbędne są ukryte). Nieparzysty ostatni duży kafel rozciąga się na całą szerokość.
- Wyłączony H1 i wstęp: H1 zostaje w kodzie strony (niewidoczny), żeby nie stracić go dla Google.

## 3.6.3 – czytelne nazwy rozmiarów
- Rozmiar „OS” wyświetlany jako „Uniwersalny”, „YOS” jako „Junior” – na karcie produktu (przyciski rozmiarów), w podglądzie rozmiarów na listingu, w filtrze, w kompletach i w koszyku.
- Lista do edycji w Narzędziach sklepu („OS = Uniwersalny”, jedna para na linię). Tylko wyświetlanie – w produktach, zamówieniach i BaseLinkerze zostają oryginalne wartości.

## 3.6.2
- Etykiety z nazwy – reguły startowe: Dziecięce (kids, dziecięce), Juniorskie (junior, youth, młodzieżowe), Damskie (lady, women, wmn, damskie). Do zmiany lub wyłączenia w WooCommerce → Etykiety z nazwy.

## 3.6.1 – etykiety z nazwy produktu
- WooCommerce → Etykiety z nazwy: reguły „nazwa zawiera: lady|women|damsk → etykieta Damskie, kolor” (jak „Dynamiczne naklejki” z enduro.sklep.pl). Nic nie zapisuje się w produktach.
- Etykiety w stylu motywu (pigułki na zdjęciu, obok promocji i nowości), na listingu i karcie produktu; kolor tekstu (biały/czarny) dobierany automatycznie do tła. Tryb: pierwsza pasująca albo wszystkie (razem najwyżej 4 etykiety).
- Reguły ze starej wtyczki przejmowane automatycznie (przyda się na enduro.sklep.pl).

## 3.6.0 – komplety jak Fox UK, ale z koszykiem
- „Co jest w zestawie?”: duże kafle części (zdjęcie, typ części – Koszulka/Spodnie/Kask…, nazwa, cena z przekreśloną regularną), 3 w rzędzie na stronie kompletu, 2 na telefonie. Etykieta „Do −X% w zestawie”.
- Rozmiar wybierany przyciskami prosto w kaflu (tylko dostępne rozmiary); produkty w jednym rozmiarze bez wyboru. Kółko ✓ na zdjęciu dodaje/odejmuje część.
- Dół: „Razem” z przekreśloną ceną, „Oszczędzasz X zł · w tym −5% za zestaw” (albo podpowiedź, że rabat jest za wszystkie części), przycisk „Dodaj zestaw do koszyka”. Brak rozmiaru → „Wybierz rozmiar: Kask”, przewinięcie do kafla.
- Na telefonie pasek z sumą i przyciskiem przyklejony do dołu ekranu. Strona kompletu ma szerszą kolumnę z kaflami. To samo na kartach części (sekcja „Zbuduj komplet”).

## 3.5.3 – pole „Komplet (zestaw)” w edycji produktu
- Osobne pole „Komplet (zestaw)” pod opisem produktu (zamiast ukrytego w zakładce „Produkty podlinkowane”): przełącznik „To jest strona kompletu”, wybór części (wyszukiwarka po nazwie i SKU, kolejność = kolejność wyświetlania), podgląd „Teraz w komplecie”, tytuł sekcji, zdjęcie całego kompletu.
- Strona kompletu może mieć dowolną nazwę (przełącznik); stare komplety ze Smart Composite są zaznaczone automatycznie – wystarczy wybrać części na nowo i zapisać.

## 3.5.2 – sortowanie „Największa przecena”
- Nowa pozycja w sortowaniu: „Największa przecena” – najpierw produkty z najwyższym % rabatu (dla wariantowych: najwyższy rabat spośród wariantów na stanie), potem pozostałe od najnowszych. Działa z filtrami, Promocjami i doczytywaniem produktów.
- % rabatu liczony przy zapisie produktu i raz dziennie dla całego sklepu (także końce promocji z harmonogramu).

## 3.5.1 – kolory rozpoznawane z nazwy
- Próbka koloru ustawia się sama z nazwy wartości atrybutu koloru (polskie i angielskie nazwy, odcienie: granatowy/navy, grafitowy, fluo yellow/orange/red, khaki, oliwkowy, bordowy, camo…).
- Dwa kolory jako próbka pół na pół: „Czarno-biały”, „Black/White”, „Red & Black”, „Grey Yellow”.
- Działa w filtrze koloru i w przyciskach wariantów na karcie produktu. Ręcznie wpisany kolor ma pierwszeństwo; w panelu atrybutu widać, jaki kolor został rozpoznany.

## 3.5.0 – filtry w kolumnie po lewej
- Filtry (Tylko promocje, Rozmiar, Kolor) w kolumnie po lewej stronie listy produktów, przyklejone przy przewijaniu; produkty nadal w 3 kolumnach. Kafelki podkategorii zostają na górze.
- Rozmiary jako przyciski, kolory jako lista z próbką koloru i nazwą. Liczba wybranych przy nagłówku grupy, „Wyczyść wszystkie filtry”.
- Nad produktami wybrane filtry do szybkiego usunięcia (×).
- Telefon i tablet: przycisk „Filtry (2)” otwiera panel z lewej.
- Gdy filtr nic nie znajdzie, kolumna filtrów zostaje (można zmienić wybór).

## 3.4.0 – nowy koszyk
- Kroki zamówienia: Koszyk → Dane, dostawa i płatność → Potwierdzenie (koszyk, zamówienie, strona podziękowania).
- Układ: lista produktów po lewej, podsumowanie po prawej (przyklejone przy przewijaniu); na telefonie pozycje jako karty.
- Pozycje: nazwa modelu + „Rozmiar: M · Kod: 31372-005”, przekreślona cena regularna przy promocji, przyciski − / + przy ilości, koszyk przelicza się sam (bez „Zaktualizuj koszyk”).
- Pasek „Brakuje Ci X zł do darmowej dostawy” (próg w Narzędziach sklepu, domyślnie 300 zł).
- Podsumowanie: „Przejdź do zamówienia”, „Kontynuuj zakupy” (wraca do ostatnio oglądanej listy), atuty (dostawa, zwroty, płatności).
- Pole kuponu w normalnym rozmiarze; produkty polecane pod koszykiem w 3 kolumnach.

## 3.3.4
- Kod pocztowy sklepu stacjonarnego (55-080) w danych dla Google i w sekcji sklepu na stronie głównej.

## 3.3.3 – telefon: strona nie ucieka na boki
- Naprawione: tabela wyboru wariantów na karcie produktu była szersza niż ekran telefonu (cała strona przesuwała się w bok i po oddaleniu nie wypełniała szerokości). Dodatkowo zabezpieczenie: nic nie może poszerzyć strony poza ekran.
- Polska odmiana: „5 kolorów”, „3 produkty”, „12 komentarzy” (wcześniej „5 kolory”, „3 produktów”).

## 3.3.2 – stare adresy filtrów
- Stare linki filtrów z YITH / WooCommerce (np. /sklep/?product_cat=buty-rowerowe-fox-union&filter_blvariant=37) przekierowują 301 na kategorię z nowym filtrem (?rozmiar=37). Działa dla rozmiaru, koloru i promocji; sortowanie zostaje.

## 3.3.1 – filtry rozmiaru, wstęp kategorii bez zwijania
- Filtry przepisane na własny mechanizm (bez tabeli „lookup” WooCommerce, której import z BaseLinkera nie uzupełnia – stąd pusta lista po wyborze rozmiaru). Rozmiar pasuje, gdy produkt ma wariant w tym rozmiarze NA STANIE; działa też, gdy wariant ma zapisaną nazwę zamiast slugu (np. „M”).
- Kilka atrybutów rozmiaru naraz (np. „wariant” dla odzieży i osobny dla butów) – wykrywane po nazwie: rozmiar / size / blvariant / wielkość.
- Rozmiary w filtrze tylko dostępne w kategorii, w kolejności: dziecięce, S–4XL, potem liczbowe rosnąco.
- Nowe adresy: ?rozmiar=m,l&kolor=czarny&promocja=1 (noindex, także w Yoast).
- Wstęp kategorii nad produktami pokazywany w całości (bez „Pokaż więcej”).

## 3.3.0 – strona główna pod SEO (dane z Search Console)
- H1 na górze strony („Sklep FOX Racing – sprzęt na crossa, enduro i MTB”) + wstęp z frazami „sklep crossowy, enduro i rowerowy”, „odzież MTB”, atuty (wysyłka 48 h, darmowa dostawa, zwroty, sklep pod Wrocławiem).
- Kafle kategorii z nazwami-frazami: „Sklep crossowy i enduro” (kaski Fox na crossa i enduro, stroje na crossa Fox, buty crossowe, zbroje…), „Odzież rowerowa i kaski MTB”, „Odzież FOX na co dzień”. Zdjęcie z kategorii albo z jej najnowszego produktu, liczba produktów, kategorie nieistniejące pomijane.
- Produkty: „Nowości na crossa i enduro” / „Nowości rowerowe Fox MTB”. Nazwy produktów na kartach jako H3 (sekcje H2).
- Najczęstsze pytania (7, z linkami do kategorii) + dane strukturalne FAQPage.
- Sklep stacjonarny: adres, godziny, telefon + dane strukturalne SportingGoodsStore (lokalne wyniki, Mapy).
- Tekst „O sklepie” na dole (H2 + H3, linki do kategorii, zwinięty pod „Czytaj więcej”).
- Tytuł i opis strony głównej w Google z Dostosuj (nadpisują Yoast/Rank Math tylko na stronie głównej; puste = jak dotąd).
- Wszystkie teksty edytowalne: Dostosuj → FOX.SKLEP.PL → Strona główna – H1 i tekst SEO / kategorie / najczęstsze pytania / sklep stacjonarny.

## 3.2.0 – przełącznik Moto / Rower
- Strona główna: baner podzielony na MOTO i ROWER (na telefonie obok siebie, cała połowa klikalna) + przełącznik „Pokazuję sprzęt: Moto | Rower”.
- Wybór przestawia sekcje bez przeładowania: produkty (z kategorii moto albo rowerowej), kafle „Odkrywaj” i duże kafle (ustawienie „pokazuj dla” przy każdym), poradniki (osobna kategoria wpisów dla każdego świata).
- Wybór zapamiętany w przeglądarce; ustawia się też sam, gdy klient ogląda kategorie albo produkty moto lub rowerowe. Bez migania strony, działa z cache.
- SEO: obie wersje sekcji są w HTML strony głównej; kategorie i adresy bez zmian. Zdarzenie fx_world w dataLayer (GA4).
- Ustawienia: Dostosuj → FOX.SKLEP.PL → Strona główna – Moto / Rower (zdjęcia, teksty, kategorie, domyślny świat). Wyłączenie przywraca pojedynczy baner.

## 3.1.1 – bezpieczeństwo
- Formularz „Powiadom o dostępności”: limit 5 zapisów na 10 minut z jednego IP (ochrona przed zalewaniem bazy i wysyłką na cudze adresy).
- Wzmocnienia (Narzędzia sklepu, domyślnie włączone): ukryta wersja WordPressa, blokada wyciągania loginów (?author=1, /wp-json/wp/v2/users i oEmbed dla niezalogowanych), nagłówki bezpieczeństwa (nosniff, X-Frame-Options, Referrer-Policy, Permissions-Policy). REST WooCommerce / BaseLinker bez zmian.

## 3.1.0 – tabele rozmiarów: produkty + import z CommerceKit
- Tabela rozmiarów przypisywana do kategorii (z podkategoriami) i teraz także do konkretnych produktów – pole „Konkretne produkty” na ekranie tabeli (wyszukiwarka produktów). Kolejność: ustawienie w produkcie → tabela przypisana do produktu → najbliższa kategoria.
- Narzędzia → Import tabel rozmiarów: przenosi tabele z CommerceKit (treść, kategorie, produkty). Podgląd przed importem, oryginały nietknięte, ponowny import aktualizuje bez duplikatów. Działa też po wyłączeniu CommerceKit.

## 3.0.0 – komplety bez wtyczki
- Komplety wykrywane automatycznie po nazwie: koszulka, spodnie i rękawice z tą samą grafiką i kolorem (np. „… FOX 180 FRAME RED”) tworzą komplet. Rok, ukośniki i wielkość liter nie mają znaczenia; JUNIOR/KIDS/LADY osobno.
- Strony kompletów („Strój na crossa FOX …”) zostają pod tymi samymi adresami: zamiast „Dodaj do koszyka” wybór części i rozmiarów, cena „Komplet od …”. Do koszyka trafiają osobne produkty (stany i BaseLinker bez zmian).
- Stare komplety ze Smart Composite: części odczytywane z zapisanych danych wtyczki (po jej wyłączeniu też).
- Rabat za komplet (domyślnie 5%, Narzędzia sklepu): gdy w koszyku są wszystkie części, ich ceny spadają; w koszyku przekreślona cena, „w komplecie −5%” i wiersz „Rabat za komplet”.
- Na kartach części sekcja „Zbuduj komplet” z linkiem „Zobacz cały komplet”. Ręczny wybór części w produkcie nadal działa i ma pierwszeństwo; w panelu widać, co wykryto automatycznie.

## 2.9.0 – kolory modelu w listingu
- Rodziny kolorów: produkty jednego modelu w różnych kolorach łączone automatycznie po SKU FOX (31324-170, 31324-002… → model 31324). Każdy kolor zostaje osobnym produktem z własnym adresem.
- Listing: pod kartą miniatury kolorów. Najechanie (telefon: dotknięcie) podmienia zdjęcie, nazwę, cenę, etykiety, rozmiary i serduszko; kliknięcie prowadzi do produktu w tym kolorze. Kolor niedostępny – przekreślony.
- Jedna karta na model w kategorii (Wygląd → Dostosuj → FOX.SKLEP.PL → Narzędzia sklepu, domyślnie włączone): widać kolor dostępny na stanie, najnowszy. Przy filtrach i w wyszukiwarce – każdy pasujący kolor osobno.
- Karta produktu: „Kolor: Pink (4 kolory)” z miniaturami pozostałych kolorów.
- Produkt → Dane produktu → pole „Rodzina kolorów” (obok SKU): ręczne łączenie (ten sam tekst w kilku produktach) albo „-”, żeby nie łączyć.
- Filtr rozmiaru wykrywa też atrybut BaseLinkera „wariant” (pa_blvariant).

## 2.8.0 – włącznik „Promocje”
- W pasku filtrów kategorii włącznik „Promocje” – pokazuje tylko produkty w promocji (także warianty). Działa razem z rozmiarem, kolorem, sortowaniem i nieskończonym przewijaniem.
- Widoczny tylko w kategoriach, w których jest choć jedna promocja. Strony z włączonym filtrem mają noindex (adres ?filter_promocja=1).

## 2.7.1 – wstęp kategorii i nawigacja
- Opis kategorii nad produktami: na całą szerokość, zwinięty do ~3 linii z „Pokaż więcej” (cały tekst zostaje w HTML dla Google), obok „Czytaj pełny opis”.
- Okruszki: wyraźne linki ze strzałkami, większe pola kliknięcia, na telefonie w jednej linii z przewijaniem. Na karcie produktu bez powtarzania nazwy produktu.
- Karta produktu: przycisk „Wróć do: [kategoria]”. Jeśli klient przyszedł z listy (także z filtrami i doczytanymi produktami), wraca dokładnie tam; przy wejściu z Google – do kategorii głównej produktu (Yoast „Ustaw jako główną”) albo najgłębszej.

## 2.7.0 – galeria przewijana, opis kategorii na całą szerokość
- Karta produktu (komputer): zdjęcia jedno pod drugim (pierwsze duże, kolejne po dwa), kolumna z ceną i przyciskiem przyklejona obok. Przewijając, oglądasz zdjęcia; po ostatnim zdjęciu cała sekcja jedzie dalej w dół. Gdy kolumna jest wyższa niż ekran, przykleja się dołem (przycisk koszyka zawsze widoczny).
- Telefon: zdjęcia przesuwane palcem, licznik „3 / 6”. Zmiana wariantu pokazuje jego zdjęcie.
- Bez slidera i lupy WooCommerce (mniej skryptów); klik w zdjęcie otwiera powiększenie.
- Opis kategorii pod produktami: na całą szerokość, bez kolumny „O kategorii”, ta sama typografia co opis produktu.

## 2.6.2 – formatowanie opisów
- Opis produktu: stała, czytelna typografia (tekst 16,5 px, nagłówki 23/19 px, listy, tabele), odporna na style z wtyczek, importów i wklejek z Worda.
- SEO: <h1> w opisie produktu, krótkim opisie i opisach kategorii wyświetlany jako <h2> – na stronie jest jeden H1. Treść w bazie bez zmian.
- Usuwane przy wyświetlaniu: wklejone czcionki, rozmiary, kolory i interlinie w atrybutach style, znaczniki <font> oraz puste akapity (&nbsp;).

## 2.6.1 – poprawka mega menu
- Naprawione: zamknięte (niewidoczne) panele menu łapały kursor, przez co przy zjeżdżaniu w dół lub podjeżdżaniu pod menu wyskakiwał inny panel (np. WYPRZEDAŻ).
- Menu sterowane skryptem z „intencją”: otwiera się po krótkim zatrzymaniu kursora, otwarty panel zostaje przy przejeździe po skosie przez inne pozycje, przełącza się dopiero po ~0,4 s postoju na innej pozycji, zamyka po ~0,4 s od wyjechania. Esc zamyka, Tab otwiera.
- Koszyk i zamówienie: jeśli strona ma blok WooCommerce, motyw pokazuje klasyczną wersję (wymagana przez walidację kasku i polskie teksty).

## 2.6.0 – mega menu
- Rozwijane menu w nagłówku zamienione na panel na całą szerokość: pozycje 2. poziomu (Akcesoria, Buty, Kaski…) to kolumny z nagłówkami, 3. poziom to linki pod nimi, 4. poziom (np. Kaski fullface → Proframe) wcięty.
- Kolumny układają się same – nic nie trzeba ustawiać w Wygląd → Menu; na dole panelu link „Zobacz wszystko: MOTO/ROWER”.
- Panel otwiera się z krótkim opóźnieniem (nie miga przy przesuwaniu myszy), działa też z klawiatury; menu mobilne obsługuje 4 poziomy.

## 2.5.0 – walidacja kasku 1:1 z fox.sklep.pl v3.0
- Moduł obwodu głowy zastąpiony Twoim kodem v3.0 (sekcje 1–8 bez zmian logiki): wykrywanie kasku po nazwie, pole + potwierdzenie w klasycznym checkoucie, format 2 cyfry z opcjonalnym miejscem po przecinku, zakres 40–75 cm.
- Te same pola zamówienia: obwod_glowy, pomiar_glowy_potwierdzony, fox_head_circumference; dopisek do uwag klienta (BaseLinker) i notatka wewnętrzna DOUBLE-CHECK.
- Style z sekcji 9 przeniesione do style.css (kolory motywu); usunięte ustawienia „kategorie kasków” i „zakresy rozmiarów”.

## 2.4.3
- Cena „Od X zł” dla produktów wariantowych w sklepie i kategoriach (gdy warianty mają różne ceny) –
  logika 1:1 z dotychczasowego kodu. Karta produktu bez zmian.

## 2.4.2
- Komunikat o ostatnich sztukach (1–3) zamiast „Na stanie” – teksty 1:1 z dotychczasowego kodu,
  wyróżniony kolorem; działa też dla wybranego wariantu.

## 2.4.1
- Komunikat o oszczędności pod ceną – logika i teksty 1:1 z dotychczasowego kodu fox.sklep.pl
  („Kupujesz taniej o…”, przy wariantach „Oszczędzasz nawet…”). Warianty liczone szybszą metodą,
  wygląd w kolorach motywu.

## 2.4.0
- „Produkty z tej samej serii” – logika 1:1 z dotychczasowego kodu fox.sklep.pl (fox_produkty_z_serii_v13):
  4 słowa od „FOX” w nazwie (bez JUNIOR/LADY/KIDS), produkty z tą frazą w nazwie, najnowsze, max 4,
  tylko widoczne w katalogu. Karty motywu w 4 kolumnach, sekcja nad „Sprawdź podobne produkty”.

## 2.3.1
- „Sprawdź podobne produkty” na karcie produktu – logika przeniesiona 1:1 z dotychczasowego kodu fox.sklep.pl
  (kategoria najniższego rzędu, tylko dostępne, min. 2 wspólne słowa w nazwie, remis = droższy wyżej),
  zastępuje „Z tej serii”. Dodana pamięć podręczna wyników (12 h). 6 produktów (2 rzędy po 3).

## 2.3.0
- Filtry w kategoriach: Rozmiar i Kolor (kółka w kolorze z atrybutu), tylko wartości występujące w danej
  kategorii, łączenie filtrów, aktywne filtry z krzyżykiem i „Wyczyść filtry”. Wbudowane filtrowanie
  WooCommerce – bez wtyczki. Strony z filtrami mają noindex, linki filtrów nofollow.
- Atrybuty filtrów do wyboru w Narzędziach sklepu (domyślnie wykrywane po nazwie).
- Nagłówek w dwóch rzędach: wyszukiwarka – logo – ikony, a pod spodem menu w jednej linii.
- Karty wpisów bloga w układzie jak dotychczas: zdjęcie z kategorią, awatar autora, podkreślony tytuł,
  zajawka, „Czytaj więcej”, data i komentarze.

## 2.2.0
- Karta produktu: zamiast losowych „Podobnych produktów” sekcja „Z tej serii” – produkty z tej samej
  najgłębszej kategorii (np. V1), najpierw dostępne i o najbardziej podobnej nazwie, z linkiem do całej serii.
- Listing: po najechaniu na produkt widać dostępne rozmiary (tylko te na stanie, w kolejności z atrybutu).
- Kategorie: kolejne strony doładowują się same przy przewijaniu; adres zmienia się na /page/N/,
  a zwykła paginacja zostaje w kodzie dla Google.
- Usunięta sekcja i pole „Rozmiar i krój”.
- Domyślnie 3 kolumny × 4 rzędy na stronę.

## 2.1.1
- Karta produktu: opis przeniesiony pod część zakupową, na całą szerokość – pełny opis po lewej,
  szczegóły (informacje dodatkowe, rozmiar i krój, dostawa, opinie) w akordeonie po prawej.
- Kolumna zakupowa i zdjęcia nigdy nie są przyklejane, pływające kolumny zamknięte przed sekcjami poniżej –
  nic nie najeżdża na podobne produkty (sprawdzone pomiarem na komputerze i telefonie).

## 2.1.0 – własne narzędzia zamiast CommerceKit
- Etykiety: automatyczne (−X% / Promocja, Nowość, Ostatnie sztuki, Wyprzedane) i ręczne w produkcie lub kategorii („!” = czarna).
- Tabele rozmiarów: Produkty → Tabele rozmiarów, przypisanie do kategorii lub produktu, okno na karcie produktu.
- Przyciski wariantów dla wszystkich atrybutów, kolory jako kółka (kolor ustawiany przy wartości atrybutu).
- Ulubione: serduszko na kartach i produkcie, licznik w nagłówku, strona /ulubione/ (tworzy się sama, noindex),
  lista gościa w przeglądarce, zalogowanego na koncie.
- Powiadomienia o dostępności: zapis e-maila przy niedostępnym rozmiarze, automatyczny e-mail po powrocie na stan,
  lista w WooCommerce → Powiadomienia o dostępności.
- Walidacja kasku: obowiązkowy obwód głowy przy zamówieniu z kaskiem, porównanie z zakresem rozmiaru,
  zapis w zamówieniu, panelu i e-mailu. Działa w klasycznym i blokowym zamówieniu.
- Ustawienia: Wygląd → Dostosuj → FOX.SKLEP.PL → Narzędzia sklepu.
- Wszystko przetestowane na lokalnym WordPressie z WooCommerce 11.2.

## 2.0.0 – przebudowa części sklepowej
- Motyw nie nadpisuje już żadnych szablonów WooCommerce (listing, kategoria, karta produktu).
  Wszystko działa na standardowym HTML WooCommerce, którego oczekują wtyczki (CommerceKit, YITH, GTM4WP).
- Wygląd sklepu wyłącznie przez CSS, własne elementy przez oficjalne haki WooCommerce:
  wstęp i pełny opis kategorii, podkategorie jako pigułki, akordeon z opisem, Zbuduj komplet.
- Układ siatki robi WooCommerce: 3 produkty w rzędzie, 2 na telefonie.
- Własne przyciski rozmiarów tylko wtedy, gdy wariantami nie zajmuje się wtyczka.
- Przycisk „Dodaj do koszyka” w kolorze motywu także przed wyborem rozmiaru.
- Przetestowane na lokalnym WordPressie z WooCommerce 11.2: kategorie, karta produktu, koszyk, telefon.

## 1.0.8
- Karta w listingu wraca do prostego układu (bez haków, w których CommerceKit otwiera własne opakowania i chowa zdjęcie, nazwę i cenę).
- Etykiety wtyczek pod ceną jako małe plakietki, serduszko ulubionych w prawym górnym rogu.

## 1.0.7
- Listing: elementy wtyczek, które nie są kartą produktu, nie są już ukrywane (ukrywały produkty na fox.sklep.pl) – zajmują cały wiersz, puste znikają.

## 1.0.6
- Listing: 3 produkty w rzędzie (2 na telefonie), siatka odporna na style i elementy wtyczek
  (CommerceKit, YITH, WooCommerce) – koniec pustych komórek i rozjechanych kart.
- Etykiety wtyczek (Promocja!, Nowy!, Ocieplane) jako małe plakietki na zdjęciu, serduszko ulubionych w prawym rogu.
- Ceny w kolorze motywu zamiast oliwkowego z WooCommerce.
- Karta produktu: kolumna z ceną nie jest już przyklejana, galeria nie wychodzi poza swoją kolumnę.
- Strona główna: 6 produktów w sekcji nowości (domyślnie).

## 1.0.5
- Kategorie: gdy nie ma osobnego opisu dolnego, nad produktami zostaje tylko wstęp
  (pierwszy akapit), dalsza część opisu przechodzi pod listing. Tekst bez zmian, w tej samej kolejności.

## 1.0.4
- Próbna aktualizacja przez Git Updater (bez zmian w wyglądzie).
- Dodany ten plik z historią zmian.

## 1.0.3
- Nagłówek dla Git Updater – aktualizacje motywu z GitHuba.

## 1.0.2
- Stopka: każdy widżet to osobna kolumna, na telefonie dwie kolumny.

## 1.0.1
- Ukrywanie niewyrenderowanych kodów WPBakery ([vc_row] itp.).
- Komunikaty WooCommerce w stylu motywu.

## 1.0.0
- Pierwsza wersja: strona główna z Personalizacją, kategorie z opisem nad i pod listingiem,
  karta produktu z akordeonem opisu, moduł Zbuduj komplet.
