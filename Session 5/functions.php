<?php
function get_cartes(){
    $fichier = __DIR__ . '/data/cartes.json' ;
    if (!file_exists($fichier)) {
        return [];
    }
    $cartes = json_decode(file_get_contents($fichier), true);
    return is_array($cartes) ? $cartes : [] ;
}

?>
