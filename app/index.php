<?php

require_once 'inc/page.inc.php';

CONST ALLUMETTE = '|';

$Allumette = 21;
$Affiche = " ";

#Function

function AfficheAllumette (int $all,string $aff):string{
     return str_pad($aff,$all,ALLUMETTE);
}
function RetireAllummette(int $all):int{
    $Reponse = (int)htmlspecialchars($_POST["value"]);
    if ($Reponse > 3){
        return 0 ;
    }else{
        $all -= $Reponse;
        return $all;
    }
}

$Allumette = RetireAllummette($Allumette);
$Affiche = AfficheAllumette ($Allumette,$Affiche);

# HTML

$html = <<<HTML
    $Affiche
HTML;

$form =<<<HTML
    <form method="post">
        <button name="value" value="1">1</button>
        <button name="value" value="2">2</button>
        <button name="value" value="3">3</button>
        <button type=submit>repond</button>
    </form>
HTML;

$page = new HTMLPage('Le jeu des allumettes');
$page -> addContent($html);
$page -> addContent($form);
// À vous de jouer : le jeu se construit ici.

echo $page->render();
