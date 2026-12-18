<?php

require_once 'inc/page.inc.php';

CONST ALLUMETTE = '|';

$Allumette = 21;
$Affiche =" ";

function AfficheAllumette (int $all,string $aff):string{
     return str_pad($aff,$all,ALLUMETTE);
}

$Affiche = AfficheAllumette ($Allumette,$Affiche);

$html = <<<HTML
    $Affiche
HTML;

$form =<<<HTML
    <form method="post">
        <button>1</button>
        <button>2</button>
        <button>3</button>
    </form>
HTML;

$page = new HTMLPage('Le jeu des allumettes');
$page -> addContent($html);
$page -> addContent($form);
// À vous de jouer : le jeu se construit ici.

echo $page->render();
