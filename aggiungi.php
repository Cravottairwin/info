  <? 
  
  $nome = $_POST["nome"];
  $cognome = $_POST["cognome"];
  $email = $_POST["mail"];
  $login = $_POST["login"];
  $password = $_POST["psw"];


  $nomeFile= "utenti.json";
    if(!file_exists($nomeFile)){
        die("xdffdsfsdf");
    }else{
        $json = file_get_contents($nomeFile);
        $array = json_decode($json, true);
       
        //rappresentazione oggetto
        $nuovoUtente = [
            "nome" => $nome,
            "cognome" => $cognome,
            "email" =>  $email,
            "login" => $login,
            "password" => $password
        ];

        //aggiungere
        $array[] = $nuovoUtente;
       
        //codifica in stringa json
        $json = json_encode($array, JSON_PRETTY_PRINT);
        echo ($json);
        //salva sul files
        file_put_contents($nomeFile, $json);
    }
?>