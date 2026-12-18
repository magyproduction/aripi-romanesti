-- Aripi românești — date de test: 4 secțiuni, 12 exponate cu descriere, fișă tehnică,
-- imagine, persoane și surse. Datele sunt verificate în sursele trecute în tabelul surse.
SET NAMES utf8mb4;  -- fișierul este UTF-8, indiferent de setarea clientului
USE aripi_romanesti;

INSERT INTO categorii (id_categorie, nume, slug, descriere, ordine) VALUES
  (1, 'Pionierii zborului', 'pionierii-zborului', 'Primele aparate de zbor create de români.', 1),
  (2, 'Rachete și cosmos',  'rachete-si-cosmos',  'De la teoria rachetei la primul român în spațiu.', 2),
  (3, 'Aviație militară',   'aviatie-militara',   'Avioane proiectate și construite în România.', 3),
  (4, 'Transport aerian',   'transport-aerian',   'Elicoptere și avioane de pasageri produse sub licență.', 4);

INSERT INTO exponate (id_exponat, id_categorie, titlu, slug, an, datare, tip, rezumat, descriere, imagine_principala, recomandat) VALUES
  (1, 2, 'Manuscrisul lui Conrad Haas', 'manuscrisul-haas', 1529, '1529–1556, Sibiu', 'document',
   'Una dintre cele mai vechi descrieri cunoscute ale rachetei în trepte.',
   'Manuscrisul cunoscut sub numele Varia II 374 a fost scris la Sibiu de Conrad Haas, șeful arsenalului orașului, între anii 1529 și 1556. Pe lângă texte de pirotehnie, conține descrieri ale rachetelor cu două și trei trepte și ale bateriilor de rachete.\n\nRachetele desenate de Haas au stabilizatoare de formă triunghiulară, asemănătoare aripii delta de mai târziu. Manuscrisul a fost descoperit în 1961 în Arhivele Statului din Sibiu și a fost studiat de istoricul Doru Todericiu.',
   'img/exponate/manuscrisul-haas.svg', 0),
  (2, 1, 'Vuia I', 'vuia-i', 1906, '18 martie 1906', 'aeronava',
   'Aparat care a decolat de pe sol prin mijloace proprii, la Montesson.',
   'Vuia I, poreclit „Liliacul”, a fost proiectat și construit de Traian Vuia în Franța și terminat în decembrie 1905. Pe 18 martie 1906, la Montesson, aparatul s-a desprins de sol fără catapultă sau alt ajutor exterior și a zburat aproximativ 12 metri, la circa un metru înălțime.\n\nMotorul era un Serpollet modificat de Vuia, care funcționa cu dioxid de carbon. Zborul s-a încheiat când motorul s-a oprit, iar aparatul a lovit un copac la coborâre.',
   'img/exponate/vuia-i.svg', 1),
  (3, 1, 'Coandă-1910', 'coanda-1910', 1910, 'noiembrie–decembrie 1910', 'aeronava',
   'Aparat cu propulsie fără elice, prezentat la Salonul de la Paris.',
   'Coandă-1910 a fost un biplan cu două locuri proiectat și construit de Henri Coandă la 24 de ani. A fost expus la al II-lea Salon Aeronautic de la Paris, în noiembrie–decembrie 1910.\n\nÎn locul elicei, aparatul avea o suflantă centrifugă montată într-un carenaj și antrenată de un motor cu piston Clerget de 50 CP. Coandă a declarat mai târziu că a zburat cu el în decembrie 1910, dar presa vremii nu confirmă zborul, iar sursele consideră că avionul nu a putut decola.',
   'img/exponate/coanda-1910.svg', 0),
  (4, 1, 'Vlaicu I', 'vlaicu-i', 1910, '17 iunie 1910', 'aeronava',
   'Primul avion cu motor construit de Aurel Vlaicu, încercat la Cotroceni.',
   'Aurel Vlaicu a început construcția avionului pe 1 noiembrie 1909, la Arsenalul Armatei din București, cu o subvenție de la Ministerul de Război. Vlaicu I a zburat prima dată pe 17 iunie 1910, deasupra aerodromului Cotroceni.\n\nPe 28 septembrie 1910, în timpul manevrelor militare de toamnă, Vlaicu a zburat de la Slatina la Piatra Olt ducând un mesaj, una dintre primele folosiri ale avionului în scop militar.',
   'img/exponate/vlaicu-i.svg', 0),
  (5, 2, '„Die Rakete zu den Planetenräumen”', 'die-rakete-oberth', 1923, '1923', 'document',
   'Prima carte a lui Hermann Oberth despre zborul rachetei în spațiu.',
   '„Die Rakete zu den Planetenräumen” (Racheta spre spațiile planetare) este prima carte a lui Hermann Oberth, apărută în 1923. Oberth, născut la Sibiu în 1894, este considerat unul dintre părinții fondatori ai rachetei și ai astronauticii.\n\nCartea a stârnit discuții aprinse la apariție. A treia ediție, revizuită complet, a apărut sub titlul „Wege zur Raumschiffahrt”.',
   'img/exponate/die-rakete-oberth.svg', 0),
  (6, 3, 'IAR-37', 'iar-37', 1937, 'primăvara 1937', 'aeronava',
   'Biplan de recunoaștere și bombardament ușor, construit la IAR Brașov.',
   'IAR-37 este un biplan cu trei locuri pentru recunoaștere și bombardament ușor, construit de Industria Aeronautică Română (IAR) la Brașov. Prototipul a fost încercat în primăvara anului 1937, iar până la sfârșitul anului fuseseră livrate 50 de avioane.\n\nAvionul a fost echipat inițial cu motorul IAR 14K, un Gnome-Rhône Mistral Major produs sub licență. Din el au derivat variantele IAR-38 și IAR-39.',
   'img/exponate/iar-37.svg', 0),
  (7, 3, 'IAR-80', 'iar-80', 1939, 'aprilie 1939', 'aeronava',
   'Avion de vânătoare proiectat și construit în România.',
   'IAR 80 este un avion monoplan de vânătoare proiectat și construit la IAR Brașov de o echipă din care au făcut parte Ion Grosu, Ion Coșereanu și Gheorghe Zotta. A zburat prima dată în aprilie 1939 și era comparabil cu Hawker Hurricane și Bf 109E.\n\nAvionul a intrat în serviciu în 1941 și a rămas în prima linie până la sfârșitul celui de-al Doilea Război Mondial. În 1955 aparatele rămase au fost dezmembrate, iar niciunul nu s-a păstrat întreg.',
   'img/exponate/iar-80.svg', 1),
  (8, 3, 'IAR-93 Vultur', 'iar-93-vultur', 1974, '31 octombrie 1974', 'aeronava',
   'Primul avion militar cu reacție fabricat în România, program româno-iugoslav.',
   'IAR-93 Vultur este primul avion militar cu reacție fabricat în România, dezvoltat împreună cu Iugoslavia în programul YuRom. În Iugoslavia același avion s-a produs sub numele Soko J-22 Orao.\n\nPrototipul românesc a zburat prima dată pe 31 octombrie 1974, pe aerodromul Bacău, în aceeași zi cu prototipul iugoslav. Producția de serie s-a făcut la Avioane Craiova.',
   'img/exponate/iar-93-vultur.svg', 0),
  (9, 4, 'IAR-330 Puma', 'iar-330-puma', 1975, '22 octombrie 1975', 'aeronava',
   'Elicopter produs la Brașov sub licență Aérospatiale.',
   'IAR 330 este varianta produsă în România a elicopterului Aérospatiale SA 330 Puma, pe baza unei licențe semnate la 30 iulie 1974. Primul Puma construit în România a zburat pe 22 octombrie 1975.\n\nAu fost produse peste 163 de exemplare, dintre care aproximativ 57 au fost exportate. Cel mai mare utilizator al elicopterului sunt Forțele Aeriene Române.',
   'img/exponate/iar-330-puma.svg', 0),
  (10, 2, 'Soiuz 40', 'soiuz-40', 1981, '14–22 mai 1981', 'misiune',
   'Misiunea primului român în spațiu, Dumitru Prunariu.',
   'Soiuz 40 a fost misiunea în care Dumitru Prunariu a devenit primul român care a zburat în spațiu. Zborul a avut loc între 14 și 22 mai 1981, în programul Interkosmos, și a durat 7 zile, 20 de ore și 41 de minute.\n\nEchipajul a fost format din Leonid Popov, comandant, și Dumitru Prunariu, cosmonaut cercetător. La rezervă au fost Iuri Romanenko și Dumitru Dediu.',
   'img/exponate/soiuz-40.svg', 1),
  (11, 4, 'Rombac 1-11', 'rombac-1-11', 1982, '27 august 1982', 'aeronava',
   'Primul avion de pasageri cu reacție produs în România, sub licență BAC One-Eleven.',
   'ROMBAC 1-11 este primul avion de pasageri cu reacție produs în România, construit la Întreprinderea de Avioane București sub licența britanică BAC One-Eleven. Primul exemplar, YR-BRA, a fost prezentat pe 27 august 1982.\n\nPrimul zbor cu pasageri a avut loc pe 28 ianuarie 1983, pe ruta București–Timișoara. Până în 1989 au fost construite 9 avioane, folosite de Tarom și Romavia.',
   'img/exponate/rombac-1-11.svg', 0),
  (12, 3, 'IAR-99 Șoim', 'iar-99-soim', 1985, '21 decembrie 1985', 'aeronava',
   'Avion de antrenament și atac ușor, Avioane Craiova.',
   'IAR 99 Șoim este un avion de antrenament avansat, capabil de misiuni de atac la sol și de recunoaștere, produs de Avioane Craiova. Studiile au început în 1975 la INCREST, pentru a înlocui avionul L-29.\n\nPrimul prototip a zburat pe 21 decembrie 1985, iar producția de serie a început în 1987. Motorul este un Rolls-Royce Viper Mk.632-41M, produs sub licență la Turbomecanica București.',
   'img/exponate/iar-99-soim.svg', 0);

INSERT INTO imagini (id_exponat, fisier, text_alternativ, credit, ordine)
SELECT id_exponat, imagine_principala,
       CONCAT('Planșă grafică: ', titlu, ', ', datare),
       'Ilustrație originală de autor, Aripi românești (CC BY 4.0)', 1
  FROM exponate;

INSERT INTO imagini (id_exponat, fisier, text_alternativ, credit, ordine)
SELECT id_exponat, REPLACE(imagine_principala, '.svg', '-plan.svg'),
       CONCAT('Fișă tehnică de detaliu: ', titlu, ', ', datare),
       'Schemă tehnică originală de autor, Aripi românești (CC BY 4.0)', 2
  FROM exponate;

INSERT INTO specificatii (id_exponat, eticheta, valoare, ordine) VALUES
  (1, 'Autor', 'Conrad Haas', 1),
  (1, 'Redactare', '1529–1556', 2),
  (1, 'Loc', 'Sibiu', 3),
  (1, 'Cotă de arhivă', 'Varia II 374', 4),
  (1, 'Descoperit', '1961, Arhivele Statului din Sibiu', 5),
  (2, 'Constructor', 'Traian Vuia', 1),
  (2, 'Primul zbor', '18 martie 1906, Montesson (Franța)', 2),
  (2, 'Distanță', 'aproximativ 12 m', 3),
  (2, 'Motor', 'Serpollet modificat, cu dioxid de carbon, 20 CP', 4),
  (2, 'Elice', 'Victor Tatin, diametru 2,20 m', 5),
  (3, 'Constructor', 'Henri Coandă', 1),
  (3, 'Tip', 'biplan cu două locuri', 2),
  (3, 'Propulsie', 'suflantă centrifugă, fără elice', 3),
  (3, 'Motor', 'Clerget, 50 CP', 4),
  (3, 'Expus', 'al II-lea Salon Aeronautic, Paris, 1910', 5),
  (4, 'Constructor', 'Aurel Vlaicu', 1),
  (4, 'Primul zbor', '17 iunie 1910, Cotroceni', 2),
  (4, 'Motor', 'Gnome Omega, 50 CP', 3),
  (4, 'Elice', 'două, coaxiale, contrarotative', 4),
  (4, 'Anvergură', '10 m', 5),
  (5, 'Autor', 'Hermann Oberth', 1),
  (5, 'Prima ediție', '1923', 2),
  (5, 'Limba', 'germană', 3),
  (5, 'Ediția a 3-a', '„Wege zur Raumschiffahrt”', 4),
  (6, 'Constructor', 'IAR Brașov', 1),
  (6, 'Prototip', 'încercat în primăvara 1937', 2),
  (6, 'Rol', 'recunoaștere și bombardament ușor', 3),
  (6, 'Echipaj', '3', 4),
  (6, 'Motor', 'IAR 14K (licență Gnome-Rhône)', 5),
  (7, 'Constructor', 'IAR Brașov', 1),
  (7, 'Primul zbor', 'aprilie 1939', 2),
  (7, 'Rol', 'avion de vânătoare', 3),
  (7, 'Motor', 'IAR K14-III C32, 870 CP', 4),
  (7, 'Viteză maximă', '510 km/h la 4000 m', 5),
  (7, 'Anvergură', '10 m', 6),
  (8, 'Constructor', 'Avioane Craiova', 1),
  (8, 'Primul zbor', '31 octombrie 1974, Bacău', 2),
  (8, 'Rol', 'atac la sol și recunoaștere', 3),
  (8, 'Motoare', '2 × Rolls-Royce Viper', 4),
  (8, 'Program', 'YuRom (România–Iugoslavia)', 5),
  (9, 'Constructor', 'IAR Brașov', 1),
  (9, 'Licență', 'Aérospatiale SA 330 Puma', 2),
  (9, 'Primul zbor', '22 octombrie 1975', 3),
  (9, 'Exemplare', 'peste 163', 4),
  (9, 'Rol', 'elicopter de transport', 5),
  (10, 'Lansare', '14 mai 1981', 1),
  (10, 'Aterizare', '22 mai 1981', 2),
  (10, 'Durată', '7 zile, 20 ore, 41 minute', 3),
  (10, 'Program', 'Interkosmos', 4),
  (10, 'Echipaj', 'Leonid Popov, Dumitru Prunariu', 5),
  (11, 'Constructor', 'Întreprinderea de Avioane București', 1),
  (11, 'Licență', 'BAC One-Eleven 500', 2),
  (11, 'Prezentare', '27 august 1982', 3),
  (11, 'Locuri', '119', 4),
  (11, 'Motoare', '2 × Rolls-Royce Spey', 5),
  (11, 'Exemplare', '9', 6),
  (12, 'Constructor', 'Avioane Craiova', 1),
  (12, 'Primul zbor', '21 decembrie 1985', 2),
  (12, 'Rol', 'antrenament avansat și atac ușor', 3),
  (12, 'Motor', 'Rolls-Royce Viper Mk.632-41M', 4),
  (12, 'Producție de serie', 'din 1987', 5);

INSERT INTO persoane (id_persoana, nume, an_nastere, an_deces) VALUES
  (1, 'Conrad Haas',      1509, 1576),
  (2, 'Traian Vuia',      1872, 1950),
  (3, 'Henri Coandă',     1886, 1972),
  (4, 'Aurel Vlaicu',     1882, 1913),
  (5, 'Hermann Oberth',   1894, 1989),
  (6, 'Dumitru Prunariu', 1952, NULL),
  (7, 'Leonid Popov',     1945, NULL),
  (8, 'Ion Grosu',        NULL, NULL);

INSERT INTO exponat_persoana (id_exponat, id_persoana, rol) VALUES
  ( 1, 1, 'autor'),
  ( 2, 2, 'constructor și pilot'),
  ( 3, 3, 'constructor'),
  ( 4, 4, 'constructor și pilot'),
  ( 5, 5, 'autor'),
  ( 7, 8, 'proiectant'),
  (10, 6, 'cosmonaut cercetător'),
  (10, 7, 'comandant');

INSERT INTO surse (id_exponat, titlu, autor, url, an_publicare) VALUES
  ( 1, 'Conrad Haas', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/Conrad_Haas', NULL),
  ( 1, 'Preistoria rachetei moderne. Manuscrisul de la Sibiu (1400–1569)', 'Doru Todericiu', NULL, 1969),
  ( 2, 'Vuia 1', 'Wikipedia în limba engleză', 'https://en.wikipedia.org/wiki/Vuia_1', NULL),
  ( 2, 'Traian Vuia', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/Traian_Vuia', NULL),
  ( 3, 'Coandă-1910', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/Coand%C4%83-1910', NULL),
  ( 4, 'Vlaicu I', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/Vlaicu_I', NULL),
  ( 4, 'Aurel Vlaicu, un precursor al aviației românești', 'Constantin C. Gheorghiu', NULL, 1960),
  ( 5, 'Hermann Oberth', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/Hermann_Oberth', NULL),
  ( 5, 'Wege zur Raumschiffahrt', 'Wikipedia în limba germană', 'https://de.wikipedia.org/wiki/Wege_zur_Raumschiffahrt', NULL),
  ( 6, 'IAR-37', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/IAR-37', NULL),
  ( 7, 'IAR 80', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/IAR_80', NULL),
  ( 7, 'IAR 80', 'Dan Antoniu', NULL, 2008),
  ( 8, 'IAR-93', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/IAR-93', NULL),
  ( 9, 'IAR 330', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/IAR_330', NULL),
  ( 9, 'IAR 330', 'Wikipedia în limba engleză', 'https://en.wikipedia.org/wiki/IAR_330', NULL),
  (10, 'Soiuz 40', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/Soiuz_40', NULL),
  (10, 'Dumitru Prunariu', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/Dumitru_Prunariu', NULL),
  (11, 'ROMBAC 1-11', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/ROMBAC_1-11', NULL),
  (12, 'IAR-99', 'Wikipedia în limba română', 'https://ro.wikipedia.org/wiki/IAR-99', NULL),
  (12, 'IAR 99', 'Wikipedia în limba engleză', 'https://en.wikipedia.org/wiki/IAR_99', NULL);

-- Cont implicit pentru zona de administrare (parolă de test documentată în README: Aripi2026!)
INSERT INTO utilizatori (email, parola_hash, nume, rol) VALUES
  ('admin@aripi-romanesti.local', '$2y$10$Pjj.PWV601LsHtnnHsF8U.O3Rpj6RxRRYg2ep9x0ZnykMYV2lbpb.', 'Marius Gabriel Ion', 'admin');

-- Mesaje inițiale în cartea de oaspeți
INSERT INTO mesaje (nume, email, subiect, mesaj, citit) VALUES
  ('Andrei Popescu', 'andrei.popescu@exemplu.ro', 'Felicitări pentru expoziție',
   'Foarte interesantă selecția de exponate, în special secțiunea despre manuscrisul lui Conrad Haas și IAR-80.', 1),
  ('Elena Ionescu', 'elena.ionescu@exemplu.ro', 'Sugestie exponat',
   'Mi-ar plăcea să văd pe viitor și o fișă dedicată aparatelor de zbor experimentale ale lui Henri Coandă de după 1910.', 0);
