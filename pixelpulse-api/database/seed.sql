-- Date de test (aceleași știri ca în public/data/stiri.json din Angular)
SET NAMES utf8mb4;
USE pixelpulse;
START TRANSACTION;

INSERT INTO categorii (id, slug, nume) VALUES
  (1, 'tech',   'Tech'),
  (2, 'gaming', 'Gaming');

INSERT INTO autori (id, nume) VALUES
  (1, 'Ana Popescu'),
  (2, 'Mihai Rusu'),
  (3, 'Ioana Matei'),
  (4, 'Andrei Lupu');

INSERT INTO stiri (titlu, rezumat, categorie_id, autor_id, data_publicare, minute_citire, vizualizari) VALUES
  ('Laptopurile cu NPU integrat: ce schimbă pentru utilizatorul obișnuit',
   'Procesoarele cu unitate dedicată pentru inteligența artificială promit autonomie mai mare și funcții locale. Ce primești concret și ce rămâne marketing.',
   1, 1, '2026-11-07', 5, 3120),
  ('Cele mai așteptate jocuri independente din iarna aceasta',
   'Șapte titluri create de studiouri mici, care merită puse în lista de dorințe înainte de reducerile de sezon.',
   2, 2, '2026-11-06', 4, 3480),
  ('Cum alegi un telefon care primește actualizări șapte ani',
   'Politica de actualizări a devenit un criteriu de cumpărare la fel de important ca aparatul foto. Iată ce să verifici înainte de achiziție.',
   1, 3, '2026-11-05', 6, 2210),
  ('Turneele de eSports din România: calendarul sezonului',
   'Datele, locațiile și formatul principalelor competiții, plus cum poți urmări meciurile online sau în sală.',
   2, 4, '2026-11-04', 3, 1450),
  ('Baterii cu stare solidă: promisiuni, limite și termene realiste',
   'Tehnologia este prezentată drept viitorul mobilității electrice. Ce au demonstrat laboratoarele și ce mai trebuie rezolvat pentru producția în masă.',
   1, 1, '2026-11-03', 7, 1980),
  ('Cloud gaming în 2026: merită să renunți la consolă?',
   'Am comparat latența, calitatea imaginii și prețurile abonamentelor ca să vedem pentru cine are sens jocul în cloud.',
   2, 2, '2026-11-02', 8, 4050),
  ('Securitate: de ce parolele lasă loc cheilor de acces',
   'Cheile de acces elimină parolele de pe tot mai multe site-uri. Cum le activezi și ce faci dacă pierzi telefonul.',
   1, 3, '2026-11-01', 5, 1320),
  ('Cum au schimbat modurile de joc cooperativ industria în ultimii ani',
   'De la echipe mici la sute de jucători: o privire asupra jocurilor care pun accentul pe colaborare.',
   2, 4, '2026-10-30', 6, 980),
  ('Monitoare cu rată de refresh mare: contează și în afara jocurilor?',
   'Testăm fluiditatea la scrolling, la editare video și la munca de birou, ca să vedem unde se simte diferența.',
   1, 1, '2026-10-28', 4, 1120),
  ('Mod-uri făcute de comunitate care au devenit jocuri de sine stătătoare',
   'Povestea câtorva proiecte care au pornit ca modificări amatoare și au ajuns pe rafturile magazinelor.',
   2, 2, '2026-10-26', 5, 890);

COMMIT;
