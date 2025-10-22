<?php

$login = $_GET["login"];
$pws = $_GET["pws"];
$path = "utenti.json";
$content = file_get_contents($path);
$dati = json_decode($content, true);
$controllo = 0;

foreach($dati as $valore){
    $controllo = 0;
        foreach($valore as $k => $v){
            if($k === "login" & $v === $login){
                $controllo = 1;
            }
            if($controllo === 1){
                
                if($k === "password" & $v === $pws){
                    foreach($valore as $k => $V){
                        echo("<p> ciccio crips </p>");
                        echo("<p>$k : $v</p></br>");
                    }
                }
            }
        }
    }


?>
