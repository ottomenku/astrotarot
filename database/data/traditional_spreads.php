<?php

return array (
  0 => 
  array (
    'slug' => 'mult-jelen-jovo',
    'name_hu' => 'Múlt – Jelen – Jövő',
    'name_en' => 'Past, Present, Future',
    'description_hu' => 'Egy helyzet időbeli ívének gyors áttekintése az okoktól a várható irányig.',
    'description_en' => 'A quick look along a situation\'s timeline, from what started it to where it is heading.',
    'prompt_hu' => 'Rajzolj fel tiszta idővonalat: mutasd meg, miből nőtt ki a helyzet (1), hol tart most (2), és merre halad tovább (3).',
    'prompt_en' => 'Draw a clear timeline: show what the situation grew out of (1), where it stands now (2), and where it is heading (3).',
    'categories' => 
    array (
      0 => 'FORECAST',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
    ),
    'sort_order' => 17,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Múlt',
        'title_en' => 'Past',
        'description_hu' => 'A jelenlegi helyzetet elindító előzmény.',
        'description_en' => 'The event that set the present situation in motion.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 1,
        'place' => 2,
        'title_hu' => 'Jelen',
        'title_en' => 'Present',
        'description_hu' => 'Az aktuális állapot és fő fókuszpont.',
        'description_en' => 'The current state and main point of focus.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 1,
        'place' => 3,
        'title_hu' => 'Jövő',
        'title_en' => 'Future',
        'description_hu' => 'A jelenlegi irány legvalószínűbb kifutása.',
        'description_en' => 'The most likely outcome of the present direction.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
    ),
  ),
  1 => 
  array (
    'slug' => 'mult-jelen-jovo-asztro',
    'name_hu' => 'Múlt – Jelen – Jövő (Asztro)',
    'name_en' => 'Past, Present, Future (Astro)',
    'description_hu' => 'Egy helyzet időbeli ívének áttekintése bolygó-segítőkkel és a személyes képlet dinamikájával.',
    'description_en' => 'A timeline of a situation, read with planetary helpers and the dynamics of the personal chart.',
    'prompt_hu' => 'Kösd össze a múltbeli leckét (1) a jelenlegi fókusszal (2) és a közeljövő bővülési irányával (3) a NOW és a személyes képlet fő dinamikái mentén.',
    'prompt_en' => 'Connect the past lesson (1) with the present focus (2) and the near future\'s direction of growth (3), along the main dynamics of the current sky and the personal chart.',
    'categories' => 
    array (
      0 => 'FORECAST',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
      0 => 'now',
      1 => 'personal',
    ),
    'sort_order' => 18,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Múlt',
        'title_en' => 'Past',
        'description_hu' => 'A jelenlegi helyzetet elindító előzmény.',
        'description_en' => 'The event that set the present situation in motion.',
        'deck' => 'tarot',
        'helper' => 'saturn',
        'light' => 'astro',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 1,
        'place' => 2,
        'title_hu' => 'Jelen',
        'title_en' => 'Present',
        'description_hu' => 'Az aktuális állapot és fő fókuszpont.',
        'description_en' => 'The current state and main point of focus.',
        'deck' => 'tarot',
        'helper' => 'sun',
        'light' => 'astro',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 1,
        'place' => 3,
        'title_hu' => 'Jövő',
        'title_en' => 'Future',
        'description_hu' => 'A jelenlegi irány legvalószínűbb kifutása.',
        'description_en' => 'The most likely outcome of the present direction.',
        'deck' => 'tarot',
        'helper' => 'jupiter',
        'light' => 'astro',
      ),
    ),
  ),
  2 => 
  array (
    'slug' => 'test-elme-lelek',
    'name_hu' => 'Test – Elme – Lélek',
    'name_en' => 'Body, Mind, Soul',
    'description_hu' => 'A kérdező belső egyensúlyának feltérképezése fizikai, mentális és spirituális szinten.',
    'description_en' => 'A map of the querent\'s inner balance on the physical, mental, and spiritual levels.',
    'prompt_hu' => 'Vizsgáld meg külön a fizikai (1), mentális (2) és lelki (3) állapotot, majd mutass rá, hol van az egyensúlytalanság és hogyan hangolható össze a három szint.',
    'prompt_en' => 'Look separately at the physical (1), mental (2), and spiritual (3) state, then show where the balance is off and how the three levels can be brought into tune.',
    'categories' => 
    array (
      0 => 'ANALYSIS',
    ),
    'dimensions' => 
    array (
      0 => 'HLT',
      1 => 'SPL',
    ),
    'astro' => 
    array (
    ),
    'sort_order' => 19,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'Test',
        'title_en' => 'Body',
        'description_hu' => 'Fizikai vitalitás, terheltség és gyakorlati alapok.',
        'description_en' => 'Physical vitality, strain, and practical foundations.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'Elme',
        'title_en' => 'Mind',
        'description_hu' => 'Uralkodó gondolatok, fókusz és mentális zaj.',
        'description_en' => 'The ruling thoughts, focus, and mental noise.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Lélek',
        'title_en' => 'Soul',
        'description_hu' => 'A mélyebb belső igény és szellemi irány.',
        'description_en' => 'The deeper inner need and spiritual direction.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random70',
      ),
    ),
  ),
  3 => 
  array (
    'slug' => 'test-elme-lelek-asztro',
    'name_hu' => 'Test – Elme – Lélek (Asztro)',
    'name_en' => 'Body, Mind, Soul (Astro)',
    'description_hu' => 'A kérdező testi, mentális és lelki egyensúlyának feltérképezése a születési képlet fényében.',
    'description_en' => 'A map of the querent\'s physical, mental, and spiritual balance, read in the light of the birth chart.',
    'prompt_hu' => 'A születési képlet fényében elemezd a testi (1) és gondolati (2) működést az égi segítőkkel, majd a felső csúcsban álló lelki üzenettel (3) zárd az olvasatot.',
    'prompt_en' => 'In the light of the birth chart, read how the body (1) and the mind (2) are working, with the celestial helpers, then close the reading with the spiritual message standing at the top (3).',
    'categories' => 
    array (
      0 => 'ANALYSIS',
    ),
    'dimensions' => 
    array (
      0 => 'HLT',
      1 => 'SPL',
    ),
    'astro' => 
    array (
      0 => 'now',
      1 => 'personal',
    ),
    'sort_order' => 20,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'Test',
        'title_en' => 'Body',
        'description_hu' => 'Fizikai vitalitás, terheltség és gyakorlati alapok.',
        'description_en' => 'Physical vitality, strain, and practical foundations.',
        'deck' => 'tarot',
        'helper' => 'moon',
        'light' => 'astro',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'Elme',
        'title_en' => 'Mind',
        'description_hu' => 'Uralkodó gondolatok, fókusz és mentális zaj.',
        'description_en' => 'The ruling thoughts, focus, and mental noise.',
        'deck' => 'tarot',
        'helper' => 'mercury',
        'light' => 'astro',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Lélek',
        'title_en' => 'Soul',
        'description_hu' => 'A mélyebb belső igény és szellemi irány.',
        'description_en' => 'The deeper inner need and spiritual direction.',
        'deck' => 'oracle',
        'helper' => 'sun',
        'light' => 'none',
      ),
    ),
  ),
  4 => 
  array (
    'slug' => 'otlapos-kereszt',
    'name_hu' => 'Ötlapos Kereszt',
    'name_en' => 'Five-Card Cross',
    'description_hu' => 'Egy konkrét probléma vagy élethelyzet körbejárása a központi magból kiindulva.',
    'description_en' => 'A walk around one concrete problem or life situation, starting from its center.',
    'prompt_hu' => 'Indulj a középpontból (1), fűzd fel rá a múlt (2) és a közeljövő (3) vízszintes tengelyét, majd a tudatos cél (4) és a rejtett alap (5) függőleges tengelyével mutasd meg a megoldást.',
    'prompt_en' => 'Start from the center (1). Lay the past (2) and the near future (3) on the horizontal axis, then use the vertical axis of the conscious aim (4) and the hidden base (5) to show the way through.',
    'categories' => 
    array (
      0 => 'EXPLORATORY',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
    ),
    'sort_order' => 21,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'A jelen magja',
        'title_en' => 'The heart of the present',
        'description_hu' => 'A kérdező és a helyzet középpontja.',
        'description_en' => 'The center of the querent and the situation.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'Múltbeli gyökér',
        'title_en' => 'Root in the past',
        'description_hu' => 'Ami ide vezetett.',
        'description_en' => 'What led here.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 2,
        'place' => 3,
        'title_hu' => 'Közelgő hatás',
        'title_en' => 'Approaching influence',
        'description_hu' => 'A következő esemény vagy fordulat.',
        'description_en' => 'The next event or turn.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Tudatos cél',
        'title_en' => 'Conscious aim',
        'description_hu' => 'Amire a kérdező törekszik, vagy ami felülről vezeti.',
        'description_en' => 'What the querent is reaching for, or what leads from above.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random70',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 3,
        'place' => 1,
        'title_hu' => 'Rejtett alap / Megoldás',
        'title_en' => 'Hidden base / The way through',
        'description_hu' => 'A mélyebb támasz vagy elengedendő blokk.',
        'description_en' => 'The deeper support, or the block that needs releasing.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
    ),
  ),
  5 => 
  array (
    'slug' => 'otlapos-kereszt-asztro',
    'name_hu' => 'Ötlapos Kereszt (Asztro)',
    'name_en' => 'Five-Card Cross (Astro)',
    'description_hu' => 'Egy konkrét probléma körbejárása a központi magból kiindulva, a NOW képlet és bolygó-segítők bevonásával.',
    'description_en' => 'A walk around one concrete problem, starting from its center, with the current sky and planetary helpers.',
    'prompt_hu' => 'A NOW képlet energiáival olvasd össze a központi magot (1) a vízszintes időtengellyel (2, 3), majd a függőleges cél–mélyréteg (4, 5) tengelyen adj gyakorlati szintézist.',
    'prompt_en' => 'Read the central heart (1) together with the current sky, along the horizontal timeline (2, 3), then give a practical synthesis on the vertical axis of aim and depth (4, 5).',
    'categories' => 
    array (
      0 => 'EXPLORATORY',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
      0 => 'now',
    ),
    'sort_order' => 22,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'A jelen magja',
        'title_en' => 'The heart of the present',
        'description_hu' => 'A kérdező és a helyzet középpontja.',
        'description_en' => 'The center of the querent and the situation.',
        'deck' => 'tarot',
        'helper' => 'sun',
        'light' => 'astro',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'Múltbeli gyökér',
        'title_en' => 'Root in the past',
        'description_hu' => 'Ami ide vezetett.',
        'description_en' => 'What led here.',
        'deck' => 'tarot',
        'helper' => 'moon',
        'light' => 'astro',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 2,
        'place' => 3,
        'title_hu' => 'Közelgő hatás',
        'title_en' => 'Approaching influence',
        'description_hu' => 'A következő esemény vagy fordulat.',
        'description_en' => 'The next event or turn.',
        'deck' => 'tarot',
        'helper' => 'mars',
        'light' => 'astro',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Tudatos cél',
        'title_en' => 'Conscious aim',
        'description_hu' => 'Amire a kérdező törekszik, vagy ami felülről vezeti.',
        'description_en' => 'What the querent is reaching for, or what leads from above.',
        'deck' => 'tarot',
        'helper' => 'jupiter',
        'light' => 'astro',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 3,
        'place' => 1,
        'title_hu' => 'Rejtett alap / Megoldás',
        'title_en' => 'Hidden base / The way through',
        'description_hu' => 'A mélyebb támasz vagy elengedendő blokk.',
        'description_en' => 'The deeper support, or the block that needs releasing.',
        'deck' => 'oracle',
        'helper' => 'pluto',
        'light' => 'none',
      ),
    ),
  ),
  6 => 
  array (
    'slug' => 'patko',
    'name_hu' => 'Patkó',
    'name_en' => 'Horseshoe',
    'description_hu' => 'Egy folyamat részletes előrejelzése a rejtett tényezők, akadályok és a javasolt cselekvés bevonásával.',
    'description_en' => 'A detailed forecast of a process, including hidden factors, obstacles, and the step worth taking.',
    'prompt_hu' => 'Kövesd a patkó ívét: a múltból (1) és jelenből (2) ereszkedj le a rejtett hatásokhoz (3) és az akadályhoz (4), vedd számba a környezetet (5), majd emelkedj fel a cselekvésen (6) át a kimenetelig (7).',
    'prompt_en' => 'Follow the horseshoe: from the past (1) and the present (2), descend to the hidden influences (3) and the obstacle (4), take in the surroundings (5), then rise through the action (6) to the outcome (7).',
    'categories' => 
    array (
      0 => 'FORECAST',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
    ),
    'sort_order' => 23,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Múlt',
        'title_en' => 'Past',
        'description_hu' => 'A helyzet kialakulásának alapja.',
        'description_en' => 'The ground the situation grew from.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'Jelen',
        'title_en' => 'Present',
        'description_hu' => 'Az aktuális helyzet és hangulat.',
        'description_en' => 'The current situation and mood.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 3,
        'place' => 1,
        'title_hu' => 'Rejtett hatások',
        'title_en' => 'Hidden influences',
        'description_hu' => 'Nem látott tényezők a háttérben.',
        'description_en' => 'Unseen factors in the background.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 3,
        'place' => 2,
        'title_hu' => 'Fő akadály',
        'title_en' => 'Main obstacle',
        'description_hu' => 'A legnagyobb nehézség a patkó alján.',
        'description_en' => 'The greatest difficulty, at the bottom of the horseshoe.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 3,
        'place' => 3,
        'title_hu' => 'Környezet',
        'title_en' => 'Surroundings',
        'description_hu' => 'Más emberek, külső körülmények hatása.',
        'description_en' => 'The effect of other people and outside circumstances.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      5 => 
      array (
        'draw' => 6,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'Javasolt cselekvés',
        'title_en' => 'Suggested action',
        'description_hu' => 'A legjobb lépés a továbblépéshez.',
        'description_en' => 'The best step for moving forward.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      6 => 
      array (
        'draw' => 7,
        'row' => 1,
        'place' => 2,
        'title_hu' => 'Várható kimenetel',
        'title_en' => 'Likely outcome',
        'description_hu' => 'A folyamat végeredménye.',
        'description_en' => 'Where the process comes out.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random70',
      ),
    ),
  ),
  7 => 
  array (
    'slug' => 'patko-asztro',
    'name_hu' => 'Patkó (Asztro)',
    'name_en' => 'Horseshoe (Astro)',
    'description_hu' => 'Egy folyamat részletes előrejelzése asztrológiai mélyrétegekkel, bolygó-segítőkkel és orákulum zárással.',
    'description_en' => 'A detailed forecast of a process, with astrological depth, planetary helpers, and an oracle close.',
    'prompt_hu' => 'Kövesd a patkó ívét (1→7), a mélyponton (3, 4) a Plútó és Szaturnusz minőségeivel tárd fel a blokkot, majd a cselekvés (6) és a kimenetel (7) lapjait hangold össze a NOW és a személyes képlettel.',
    'prompt_en' => 'Follow the horseshoe (1 to 7). At the low point (3, 4), uncover the block through the qualities of Pluto and Saturn, then tune the action (6) and the outcome (7) to the current sky and the personal chart.',
    'categories' => 
    array (
      0 => 'FORECAST',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
      0 => 'now',
      1 => 'personal',
    ),
    'sort_order' => 24,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Múlt',
        'title_en' => 'Past',
        'description_hu' => 'A helyzet kialakulásának alapja.',
        'description_en' => 'The ground the situation grew from.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'Jelen',
        'title_en' => 'Present',
        'description_hu' => 'Az aktuális helyzet és hangulat.',
        'description_en' => 'The current situation and mood.',
        'deck' => 'tarot',
        'helper' => 'sun',
        'light' => 'astro',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 3,
        'place' => 1,
        'title_hu' => 'Rejtett hatások',
        'title_en' => 'Hidden influences',
        'description_hu' => 'Nem látott tényezők a háttérben.',
        'description_en' => 'Unseen factors in the background.',
        'deck' => 'tarot',
        'helper' => 'pluto',
        'light' => 'astro',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 3,
        'place' => 2,
        'title_hu' => 'Fő akadály',
        'title_en' => 'Main obstacle',
        'description_hu' => 'A legnagyobb nehézség a patkó alján.',
        'description_en' => 'The greatest difficulty, at the bottom of the horseshoe.',
        'deck' => 'tarot',
        'helper' => 'saturn',
        'light' => 'astro',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 3,
        'place' => 3,
        'title_hu' => 'Környezet',
        'title_en' => 'Surroundings',
        'description_hu' => 'Más emberek, külső körülmények hatása.',
        'description_en' => 'The effect of other people and outside circumstances.',
        'deck' => 'tarot',
        'helper' => 'random',
        'light' => 'astro',
      ),
      5 => 
      array (
        'draw' => 6,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'Javasolt cselekvés',
        'title_en' => 'Suggested action',
        'description_hu' => 'A legjobb lépés a továbblépéshez.',
        'description_en' => 'The best step for moving forward.',
        'deck' => 'tarot',
        'helper' => 'mars',
        'light' => 'llm',
      ),
      6 => 
      array (
        'draw' => 7,
        'row' => 1,
        'place' => 2,
        'title_hu' => 'Várható kimenetel',
        'title_en' => 'Likely outcome',
        'description_hu' => 'A folyamat végeredménye.',
        'description_en' => 'Where the process comes out.',
        'deck' => 'oracle',
        'helper' => 'jupiter',
        'light' => 'none',
      ),
    ),
  ),
  8 => 
  array (
    'slug' => 'a-dontes-ket-ut',
    'name_hu' => 'A Döntés – Két Út',
    'name_en' => 'The Decision, Two Paths',
    'description_hu' => 'Két választási lehetőség (A és B) párhuzamos, lépésről lépésre történő összevetése.',
    'description_en' => 'A side-by-side, step-by-step comparison of two choices, path A and path B.',
    'prompt_hu' => 'Tisztázd a döntés hátterét (1), majd mutasd be párhuzamosan az A út (2→4→6) és a B út (3→5→7) ívét, végül emeld ki a kettő közti legfontosabb különbséget.',
    'prompt_en' => 'Clarify the background of the decision (1), then show path A (2, 4, 6) and path B (3, 5, 7) side by side, and finish by naming the most important difference between them.',
    'categories' => 
    array (
      0 => 'CHOICE',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
    ),
    'sort_order' => 25,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'A döntés háttere',
        'title_en' => 'Background of the decision',
        'description_hu' => 'Miért áll fenn ez a választási kényszer.',
        'description_en' => 'Why this choice has to be made.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 1,
        'title_hu' => '"A" út kezdete',
        'title_en' => 'Start of path A',
        'description_hu' => 'Az első lépés élménye az A úton.',
        'description_en' => 'What the first step on path A feels like.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 2,
        'place' => 2,
        'title_hu' => '"B" út kezdete',
        'title_en' => 'Start of path B',
        'description_hu' => 'Az első lépés élménye a B úton.',
        'description_en' => 'What the first step on path B feels like.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 3,
        'place' => 1,
        'title_hu' => '"A" út alakulása',
        'title_en' => 'How path A unfolds',
        'description_hu' => 'Középtávú kihívás vagy lendület az A úton.',
        'description_en' => 'A mid-range challenge or momentum on path A.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 3,
        'place' => 2,
        'title_hu' => '"B" út alakulása',
        'title_en' => 'How path B unfolds',
        'description_hu' => 'Középtávú kihívás vagy lendület a B úton.',
        'description_en' => 'A mid-range challenge or momentum on path B.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      5 => 
      array (
        'draw' => 6,
        'row' => 4,
        'place' => 1,
        'title_hu' => '"A" út eredménye',
        'title_en' => 'Outcome of path A',
        'description_hu' => 'Hova fut ki az A döntés.',
        'description_en' => 'Where choosing A leads.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      6 => 
      array (
        'draw' => 7,
        'row' => 4,
        'place' => 2,
        'title_hu' => '"B" út eredménye',
        'title_en' => 'Outcome of path B',
        'description_hu' => 'Hova fut ki a B döntés.',
        'description_en' => 'Where choosing B leads.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
    ),
  ),
  9 => 
  array (
    'slug' => 'a-dontes-ket-ut-asztro',
    'name_hu' => 'A Döntés – Két Út (Asztro)',
    'name_en' => 'The Decision, Two Paths (Astro)',
    'description_hu' => 'Két választási lehetőség párhuzamos összevetése a személyes képlet és égi segítők tükrében.',
    'description_en' => 'A side-by-side comparison of two choices, read against the personal chart and celestial helpers.',
    'prompt_hu' => 'A személyes képlet és a Merkúr (1) alapján keretezd a dilemmát, vesd össze az A (2, 4, 6) és B (3, 5, 7) utak dinamikáját és égi segítőit, majd mutass rá, melyik illeszkedik jobban a kérdező alkatához.',
    'prompt_en' => 'Frame the dilemma from the personal chart and Mercury (1). Compare the dynamics and celestial helpers of path A (2, 4, 6) and path B (3, 5, 7), then show which one fits the querent\'s nature better.',
    'categories' => 
    array (
      0 => 'CHOICE',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
      0 => 'now',
      1 => 'personal',
    ),
    'sort_order' => 26,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'A döntés háttere',
        'title_en' => 'Background of the decision',
        'description_hu' => 'Miért áll fenn ez a választási kényszer.',
        'description_en' => 'Why this choice has to be made.',
        'deck' => 'tarot',
        'helper' => 'mercury',
        'light' => 'astro',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 1,
        'title_hu' => '"A" út kezdete',
        'title_en' => 'Start of path A',
        'description_hu' => 'Az első lépés élménye az A úton.',
        'description_en' => 'What the first step on path A feels like.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 2,
        'place' => 2,
        'title_hu' => '"B" út kezdete',
        'title_en' => 'Start of path B',
        'description_hu' => 'Az első lépés élménye a B úton.',
        'description_en' => 'What the first step on path B feels like.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 3,
        'place' => 1,
        'title_hu' => '"A" út alakulása',
        'title_en' => 'How path A unfolds',
        'description_hu' => 'Középtávú kihívás vagy lendület az A úton.',
        'description_en' => 'A mid-range challenge or momentum on path A.',
        'deck' => 'tarot',
        'helper' => 'random',
        'light' => 'astro',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 3,
        'place' => 2,
        'title_hu' => '"B" út alakulása',
        'title_en' => 'How path B unfolds',
        'description_hu' => 'Középtávú kihívás vagy lendület a B úton.',
        'description_en' => 'A mid-range challenge or momentum on path B.',
        'deck' => 'tarot',
        'helper' => 'random',
        'light' => 'astro',
      ),
      5 => 
      array (
        'draw' => 6,
        'row' => 4,
        'place' => 1,
        'title_hu' => '"A" út eredménye',
        'title_en' => 'Outcome of path A',
        'description_hu' => 'Hova fut ki az A döntés.',
        'description_en' => 'Where choosing A leads.',
        'deck' => 'tarot',
        'helper' => 'jupiter',
        'light' => 'astro',
      ),
      6 => 
      array (
        'draw' => 7,
        'row' => 4,
        'place' => 2,
        'title_hu' => '"B" út eredménye',
        'title_en' => 'Outcome of path B',
        'description_hu' => 'Hova fut ki a B döntés.',
        'description_en' => 'Where choosing B leads.',
        'deck' => 'tarot',
        'helper' => 'saturn',
        'light' => 'astro',
      ),
    ),
  ),
  10 => 
  array (
    'slug' => 'kapcsolati-jatek',
    'name_hu' => 'Kapcsolati Játék',
    'name_en' => 'Relationship Play',
    'description_hu' => 'Két ember viszonyának tükörszerű elemzése gondolati, érzelmi és viselkedési szinten.',
    'description_en' => 'A mirrored reading of two people\'s relationship, on the levels of thought, feeling, and behavior.',
    'prompt_hu' => 'Indulj a közös magtól (1), majd szintenként hasonlítsd össze a két felet: gondolatok (2–3), érzések (4–5) és külső viselkedés (6–7), végül mutass rá a legnagyobb eltérésre a szándék és a látszat között.',
    'prompt_en' => 'Start from the shared heart (1), then compare the two people level by level: thoughts (2–3), feelings (4–5), and outward behavior (6–7). Finish by naming the widest gap between intention and appearance.',
    'categories' => 
    array (
      0 => 'RELATION',
    ),
    'dimensions' => 
    array (
      0 => 'REL',
      1 => 'SOC',
    ),
    'astro' => 
    array (
    ),
    'sort_order' => 27,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'A kapcsolat magja',
        'title_en' => 'Heart of the relationship',
        'description_hu' => 'A közös téma, amely összeköti őket.',
        'description_en' => 'The shared theme that binds them.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'Kérdező gondolatai',
        'title_en' => 'Querent\'s thoughts',
        'description_hu' => 'Hogyan értékeli fejben a kapcsolatot.',
        'description_en' => 'How they weigh the relationship in their mind.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'Másik fél gondolatai',
        'title_en' => 'The other person\'s thoughts',
        'description_hu' => 'Hogyan látja fejben a helyzetet.',
        'description_en' => 'How they see the situation in their mind.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 3,
        'place' => 1,
        'title_hu' => 'Kérdező érzései',
        'title_en' => 'Querent\'s feelings',
        'description_hu' => 'Mit érez és mire vágyik valójában.',
        'description_en' => 'What they feel and truly want.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 3,
        'place' => 2,
        'title_hu' => 'Másik fél érzései',
        'title_en' => 'The other person\'s feelings',
        'description_hu' => 'Mélyebb érzelmi kötődése vagy félelme.',
        'description_en' => 'A deeper emotional bond, or a fear.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      5 => 
      array (
        'draw' => 6,
        'row' => 4,
        'place' => 1,
        'title_hu' => 'Kérdező fellépése',
        'title_en' => 'Querent\'s manner',
        'description_hu' => 'Amit kifelé mutat a másiknak.',
        'description_en' => 'What they show the other person.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      6 => 
      array (
        'draw' => 7,
        'row' => 4,
        'place' => 2,
        'title_hu' => 'Másik fél fellépése',
        'title_en' => 'The other person\'s manner',
        'description_hu' => 'Amit kifelé mutat és tesz.',
        'description_en' => 'What they show and what they do.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
    ),
  ),
  11 => 
  array (
    'slug' => 'kapcsolati-jatek-asztro',
    'name_hu' => 'Kapcsolati Játék (Asztro)',
    'name_en' => 'Relationship Play (Astro)',
    'description_hu' => 'Két ember viszonyának tükörszerű elemzése mindkét fél képletével és személyes bolygó-segítőkkel.',
    'description_en' => 'A mirrored reading of two people\'s relationship, using both charts and personal planetary helpers.',
    'prompt_hu' => 'A közös mag (1) és a két képlet (Personal + Relations) összevetésével elemezd párhuzamosan a gondolati (2–3), érzelmi (4–5) és cselekvési (6–7) szintet, külön figyelve a belső vágy és a külső fellépés közti feszültségre.',
    'prompt_en' => 'From the shared heart (1) and a comparison of the two charts (personal and relations), read the levels of thought (2–3), feeling (4–5), and action (6–7) side by side, watching the tension between inner desire and outward manner.',
    'categories' => 
    array (
      0 => 'RELATION',
    ),
    'dimensions' => 
    array (
      0 => 'REL',
      1 => 'SOC',
    ),
    'astro' => 
    array (
      0 => 'now',
      1 => 'personal',
      2 => 'relations',
    ),
    'sort_order' => 28,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'A kapcsolat magja',
        'title_en' => 'Heart of the relationship',
        'description_hu' => 'A közös téma, amely összeköti őket.',
        'description_en' => 'The shared theme that binds them.',
        'deck' => 'tarot',
        'helper' => 'venus',
        'light' => 'astro',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'Kérdező gondolatai',
        'title_en' => 'Querent\'s thoughts',
        'description_hu' => 'Hogyan értékeli fejben a kapcsolatot.',
        'description_en' => 'How they weigh the relationship in their mind.',
        'deck' => 'tarot',
        'helper' => 'mercury',
        'light' => 'llm',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'Másik fél gondolatai',
        'title_en' => 'The other person\'s thoughts',
        'description_hu' => 'Hogyan látja fejben a helyzetet.',
        'description_en' => 'How they see the situation in their mind.',
        'deck' => 'tarot',
        'helper' => 'mercury',
        'light' => 'llm',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 3,
        'place' => 1,
        'title_hu' => 'Kérdező érzései',
        'title_en' => 'Querent\'s feelings',
        'description_hu' => 'Mit érez és mire vágyik valójában.',
        'description_en' => 'What they feel and truly want.',
        'deck' => 'tarot',
        'helper' => 'moon',
        'light' => 'astro',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 3,
        'place' => 2,
        'title_hu' => 'Másik fél érzései',
        'title_en' => 'The other person\'s feelings',
        'description_hu' => 'Mélyebb érzelmi kötődése vagy félelme.',
        'description_en' => 'A deeper emotional bond, or a fear.',
        'deck' => 'tarot',
        'helper' => 'moon',
        'light' => 'astro',
      ),
      5 => 
      array (
        'draw' => 6,
        'row' => 4,
        'place' => 1,
        'title_hu' => 'Kérdező fellépése',
        'title_en' => 'Querent\'s manner',
        'description_hu' => 'Amit kifelé mutat a másiknak.',
        'description_en' => 'What they show the other person.',
        'deck' => 'tarot',
        'helper' => 'mars',
        'light' => 'astro',
      ),
      6 => 
      array (
        'draw' => 7,
        'row' => 4,
        'place' => 2,
        'title_hu' => 'Másik fél fellépése',
        'title_en' => 'The other person\'s manner',
        'description_hu' => 'Amit kifelé mutat és tesz.',
        'description_en' => 'What they show and what they do.',
        'deck' => 'tarot',
        'helper' => 'mars',
        'light' => 'astro',
      ),
    ),
  ),
  12 => 
  array (
    'slug' => 'kelta-kereszt',
    'name_hu' => 'Kelta Kereszt',
    'name_en' => 'Celtic Cross',
    'description_hu' => 'A legátfogóbb, mélyreható elemzés összetett élethelyzetekre, belső és külső tényezők teljes feltárásával.',
    'description_en' => 'The fullest, deepest reading for a complex life situation, laying out the inner and outer factors together.',
    'prompt_hu' => 'Haladj két blokkban: először a keresztet (1–6) fűzd össze a jelenlegi feszültségtől (1–2) a gyökéren és célon (3, 5) át az időtengelyig (4, 6), majd a bot lapjaival (7–10) mutasd meg a kérdező mozgásterét, környezetét, belső szűrőit és a végső kimenetelt.',
    'prompt_en' => 'Work in two parts. First weave the cross (1–6) from the present tension (1–2), through the root and the aim (3, 5), to the timeline (4, 6). Then use the staff cards (7–10) to show the querent\'s room to move, their surroundings, their inner filters, and the final outcome.',
    'categories' => 
    array (
      0 => 'EXPLORATORY',
      1 => 'FORECAST',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
    ),
    'sort_order' => 29,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'A helyzet magja',
        'title_en' => 'Heart of the situation',
        'description_hu' => 'A kérdés jelenlegi lényege.',
        'description_en' => 'The present essence of the question.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'Keresztező erő',
        'title_en' => 'Crossing force',
        'description_hu' => 'Ami azonnal segíti vagy gátolja a helyzetet.',
        'description_en' => 'What immediately helps or hinders the situation.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 3,
        'place' => 2,
        'title_hu' => 'Tudattalan alap',
        'title_en' => 'Unconscious base',
        'description_hu' => 'Mélyebb belső gyökér, amiből a helyzet fakad.',
        'description_en' => 'The deeper inner root the situation grows from.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 3,
        'place' => 1,
        'title_hu' => 'Közelmúlt',
        'title_en' => 'Recent past',
        'description_hu' => 'Friss előzmény, ami még hat.',
        'description_en' => 'A fresh event that is still in effect.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Tudatos cél (Korona)',
        'title_en' => 'Conscious aim (Crown)',
        'description_hu' => 'A legjobb elérhető irány vagy tudatos szándék.',
        'description_en' => 'The best available direction, or the conscious intention.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random70',
      ),
      5 => 
      array (
        'draw' => 6,
        'row' => 3,
        'place' => 3,
        'title_hu' => 'Közeljövő',
        'title_en' => 'Near future',
        'description_hu' => 'A következő kézzelfogható lépcsőfok.',
        'description_en' => 'The next concrete step.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      6 => 
      array (
        'draw' => 7,
        'row' => 4,
        'place' => 1,
        'title_hu' => 'A kérdező hozzáállása',
        'title_en' => 'The querent\'s stance',
        'description_hu' => 'Saját belső pozíció és erőforrás.',
        'description_en' => 'Their inner position and resources.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      7 => 
      array (
        'draw' => 8,
        'row' => 4,
        'place' => 2,
        'title_hu' => 'Környezeti hatás',
        'title_en' => 'Outside influence',
        'description_hu' => 'Külső szereplők és körülmények.',
        'description_en' => 'Other people and circumstances.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random60',
      ),
      8 => 
      array (
        'draw' => 9,
        'row' => 5,
        'place' => 1,
        'title_hu' => 'Remények és félelmek',
        'title_en' => 'Hopes and fears',
        'description_hu' => 'Belső elvárás vagy rejtett aggodalom.',
        'description_en' => 'An inner expectation, or a hidden worry.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      9 => 
      array (
        'draw' => 10,
        'row' => 5,
        'place' => 2,
        'title_hu' => 'Végső kimenetel',
        'title_en' => 'Final outcome',
        'description_hu' => 'A folyamat összegzése és távlati eredménye.',
        'description_en' => 'The sum of the process and its longer result.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'random70',
      ),
    ),
  ),
  13 => 
  array (
    'slug' => 'kelta-kereszt-asztro',
    'name_hu' => 'Kelta Kereszt (Asztro)',
    'name_en' => 'Celtic Cross (Astro)',
    'description_hu' => 'A klasszikus 10 lapos Kelta Kereszt asztrológiai továbbfejlesztése teljes bolygó-térképpel és orákulum összegzéssel.',
    'description_en' => 'The classic ten-card Celtic Cross, extended with a full planetary map and an oracle summary.',
    'prompt_hu' => 'Integráld a NOW és a személyes képlet fő hangsúlyait a Kelta Kereszt ívébe: a mag és keresztező erő (1–2) feszültségétől haladj a tudattalan–tudatos tengelyen (3, 5) és az idővonalon (4, 6) át a személyes mozgástérig (7–9), végül a 10. lap és a Szaturnusz minősége alapján adj tiszta, hosszú távú összegzést.',
    'prompt_en' => 'Fold the main emphases of the current sky and the personal chart into the Celtic Cross. Move from the tension of the heart and the crossing force (1–2), along the unconscious-to-conscious axis (3, 5) and the timeline (4, 6), into the querent\'s room to move (7–9). Then give a clear long-range summary from card 10 and the quality of Saturn.',
    'categories' => 
    array (
      0 => 'EXPLORATORY',
      1 => 'FORECAST',
    ),
    'dimensions' => 
    array (
      0 => 'N/A',
    ),
    'astro' => 
    array (
      0 => 'now',
      1 => 'personal',
    ),
    'sort_order' => 30,
    'slots' => 
    array (
      0 => 
      array (
        'draw' => 1,
        'row' => 2,
        'place' => 1,
        'title_hu' => 'A helyzet magja',
        'title_en' => 'Heart of the situation',
        'description_hu' => 'A kérdés jelenlegi lényege.',
        'description_en' => 'The present essence of the question.',
        'deck' => 'tarot',
        'helper' => 'sun',
        'light' => 'astro',
      ),
      1 => 
      array (
        'draw' => 2,
        'row' => 2,
        'place' => 2,
        'title_hu' => 'Keresztező erő',
        'title_en' => 'Crossing force',
        'description_hu' => 'Ami azonnal segíti vagy gátolja a helyzetet.',
        'description_en' => 'What immediately helps or hinders the situation.',
        'deck' => 'tarot',
        'helper' => 'mars',
        'light' => 'astro',
      ),
      2 => 
      array (
        'draw' => 3,
        'row' => 3,
        'place' => 2,
        'title_hu' => 'Tudattalan alap',
        'title_en' => 'Unconscious base',
        'description_hu' => 'Mélyebb belső gyökér, amiből a helyzet fakad.',
        'description_en' => 'The deeper inner root the situation grows from.',
        'deck' => 'tarot',
        'helper' => 'pluto',
        'light' => 'astro',
      ),
      3 => 
      array (
        'draw' => 4,
        'row' => 3,
        'place' => 1,
        'title_hu' => 'Közelmúlt',
        'title_en' => 'Recent past',
        'description_hu' => 'Friss előzmény, ami még hat.',
        'description_en' => 'A fresh event that is still in effect.',
        'deck' => 'tarot',
        'helper' => 'moon',
        'light' => 'astro',
      ),
      4 => 
      array (
        'draw' => 5,
        'row' => 1,
        'place' => 1,
        'title_hu' => 'Tudatos cél (Korona)',
        'title_en' => 'Conscious aim (Crown)',
        'description_hu' => 'A legjobb elérhető irány vagy tudatos szándék.',
        'description_en' => 'The best available direction, or the conscious intention.',
        'deck' => 'tarot',
        'helper' => 'jupiter',
        'light' => 'astro',
      ),
      5 => 
      array (
        'draw' => 6,
        'row' => 3,
        'place' => 3,
        'title_hu' => 'Közeljövő',
        'title_en' => 'Near future',
        'description_hu' => 'A következő kézzelfogható lépcsőfok.',
        'description_en' => 'The next concrete step.',
        'deck' => 'tarot',
        'helper' => 'mercury',
        'light' => 'astro',
      ),
      6 => 
      array (
        'draw' => 7,
        'row' => 4,
        'place' => 1,
        'title_hu' => 'A kérdező hozzáállása',
        'title_en' => 'The querent\'s stance',
        'description_hu' => 'Saját belső pozíció és erőforrás.',
        'description_en' => 'Their inner position and resources.',
        'deck' => 'tarot',
        'helper' => 'none',
        'light' => 'llm',
      ),
      7 => 
      array (
        'draw' => 8,
        'row' => 4,
        'place' => 2,
        'title_hu' => 'Környezeti hatás',
        'title_en' => 'Outside influence',
        'description_hu' => 'Külső szereplők és körülmények.',
        'description_en' => 'Other people and circumstances.',
        'deck' => 'tarot',
        'helper' => 'random',
        'light' => 'astro',
      ),
      8 => 
      array (
        'draw' => 9,
        'row' => 5,
        'place' => 1,
        'title_hu' => 'Remények és félelmek',
        'title_en' => 'Hopes and fears',
        'description_hu' => 'Belső elvárás vagy rejtett aggodalom.',
        'description_en' => 'An inner expectation, or a hidden worry.',
        'deck' => 'tarot',
        'helper' => 'neptune',
        'light' => 'astro',
      ),
      9 => 
      array (
        'draw' => 10,
        'row' => 5,
        'place' => 2,
        'title_hu' => 'Végső kimenetel',
        'title_en' => 'Final outcome',
        'description_hu' => 'A folyamat összegzése és távlati eredménye.',
        'description_en' => 'The sum of the process and its longer result.',
        'deck' => 'oracle',
        'helper' => 'saturn',
        'light' => 'none',
      ),
    ),
  ),
);
