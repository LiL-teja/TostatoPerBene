<?php
// Lista parole vietate — aggiungine quante vuoi
// Usata sia in filter_words.php (server) che esportata in JSON per il client
$parole_vietate = [
    // Italiano — volgare
    'cazzo', 'cazza', 'cazzi', 'cazzone', 'cazzata', 'cazzate',
    'vaffanculo', 'fanculo', 'vaffan', 'affanculo',
    'stronzo', 'stronza', 'stronzi', 'stronze', 'stronzata', 'stronzate',
    'merda', 'merde', 'merdoso', 'merdosa',
    'coglione', 'cogliona', 'coglioni', 'coglione',
    'figlio di puttana', 'figlia di puttana', 'puttana', 'puttane', 'puttaniere',
    'troia', 'troie', 'troione',
    'bastardo', 'bastarda', 'bastardi', 'bastarde',
    'idiota', 'idioti', 'imbecille', 'imbecilli',
    'deficiente', 'deficienti', 'ritardato', 'ritardata', 'ritardati',
    'minchia', 'minchione', 'minchioni',
    'porco', 'porcodio', 'porcovaffanculo',
    'dio cane', 'mannaggia',
    'sborra', 'sborrone',
    'frocio', 'froci', 'finocchio', 'finocchi',
    'negro', 'negra', 'negri', 'negre',
    // Inglese — comune
    'fuck', 'fucker', 'fucking', 'fucked',
    'shit', 'shitty', 'bullshit',
    'bitch', 'bitches',
    'asshole', 'ass',
    'dick', 'cock', 'pussy',
    'nigger', 'nigga',
    'whore', 'slut',
    'bastard', 'motherfucker',
    'cunt', 'twat',
    'damn', 'hell',
];
?>
