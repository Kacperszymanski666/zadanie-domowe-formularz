<?php

function sprawdz_domene($email){

    $podzielony = explode("@", $email);

    return $podzielony[1];
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Formularz</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

    <h1>Formularz kontaktowy</h1>

    <form method="POST">

        <input type="text" name="imie" placeholder="Podaj imię">

        <input type="email" name="email" placeholder="Podaj email">

        <textarea name="wiadomosc" placeholder="Napisz wiadomość"></textarea>

        <button type="submit">Wyślij</button>

    </form>

<?php

if(isset($_POST['imie'])){

    $imie = $_POST['imie'];
    $email = $_POST['email'];
    $wiadomosc = $_POST['wiadomosc'];

    echo "<h3>Domena:</h3>";

    echo sprawdz_domene($email);

    echo "<br><br>";



    if(preg_match("/dupa|dupek/i", $wiadomosc)){

        echo "W wiadomości wykryto brzydkie słowa";

    }else{

        echo "Wiadomość poprawna";

    }

    echo "<br><br>";



    $dane = array($imie, $email, $wiadomosc);

    $raport = implode(" | ", $dane);

    echo "<h3>Raport:</h3>";

    echo $raport;

}

?>

</div>

</body>
</html>