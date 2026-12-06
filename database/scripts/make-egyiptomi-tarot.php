<?php

$root = realpath(__DIR__.'/../../public/card-pack');
if ($root === false) {
    fwrite(STDERR, "card-pack root missing\n");
    exit(1);
}

$raw = (string) file_get_contents($root.DIRECTORY_SEPARATOR.'tarot'.DIRECTORY_SEPARATOR.'deck.json');
$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
$deck = json_decode($raw, true);
if (! is_array($deck) || ! isset($deck['figures'])) {
    fwrite(STDERR, "failed to read tarot deck\n");
    exit(1);
}

$deck['id'] = 'egyiptomi-tarot';
$deck['name'] = ['hu' => 'Egyiptomi tarot', 'en' => 'Egyptian tarot'];
$deck['style'] = 'egyptian-temple';
$deck['polarFigures'] = false;
unset($deck['backgrounds']);
$deck['note'] = 'Ugyanazok a lapnevek és azonosítók, mint a tarot pakliban. A képek egyiptomi isteneket, szent állatokat és jelképeket mutatnak. Egy kép laponként, külön polaritás nélkül.';

$dir = $root.DIRECTORY_SEPARATOR.'egyiptomi-tarot';
foreach (['figures', 'card-back'] as $sub) {
    $path = $dir.DIRECTORY_SEPARATOR.$sub;
    if (! is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

file_put_contents(
    $dir.DIRECTORY_SEPARATOR.'deck.json',
    json_encode($deck, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).PHP_EOL
);

echo 'figures '.count($deck['figures']).PHP_EOL;
