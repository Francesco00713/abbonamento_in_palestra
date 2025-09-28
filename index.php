<?php
    $nome = $_GET["nome"];
    $eta = $_GET["eta"];
    $frequenza = $_GET["frequenza"];

    $prezzo = 0;
    $totale = 0;
    $tScontato = 0;

    if($eta < 18 || $eta > 64){
        $prezzo = 35;
        echo "Buongiorno " . $nome . ", la sua tariffa mensile sarà di €" . $prezzo . ".";
        echo "<br>";
        if($frequenza == "mensile") {
            echo "Siccome ha scelto di pagare mensilmente, non ha diritto a nessuno sconto.";
            echo "<br><br>";
            $totale = $prezzo * 12;
            echo "Tariffa annua da pagare: €" . $totale;
        } else if($frequenza == "bimestrale") {
            echo "Siccome ha scelto di pagare ogni 2 mesi, ha diritto al 10% sconto.";
            echo "<br><br>";
            $totale = $prezzo * 12;
            $tScontato = $totale - ($totale * 0.1);
            echo "Tariffa annua da pagare: €" . $tScontato;
        } else if($frequenza == "trimestrale") {
            echo "Siccome ha scelto di pagare ogni 3 mesi, ha diritto al 15% sconto.";
            echo "<br><br>";
            $totale = $prezzo * 12;
            $tScontato = $totale - ($totale * 0.15);
            echo "Tariffa annua da pagare: €" . $tScontato;
        } else if($frequenza == "annuale") {
            echo "Siccome ha scelto di pagare annualmente, ha diritto al 20% sconto.";
            echo "<br><br>";
            $totale = $prezzo * 12;
            $tScontato = $totale - ($totale * 0.20);
            echo "Tariffa annua da pagare: €" . $tScontato;
        }
    } else{
        $prezzo = 45;
        echo "Buongiorno " . $nome . ", la sua tariffa mensile sarà di €" . $prezzo . ".";
        echo "<br>";
        if($frequenza == "mensile") {
            echo "Siccome ha scelto di pagare mensilmente, non ha diritto a nessuno sconto.";
            echo "<br><br>";
            $totale = $prezzo * 12;
            echo "Tariffa annua da pagare: €" . $totale;
        } else if($frequenza == "bimestrale") {
            echo "Siccome ha scelto di pagare ogni 2 mesi, ha diritto al 10% sconto.";
            echo "<br><br>";
            $totale = $prezzo * 12;
            $tScontato = $totale - ($totale * 0.1);
            echo "Tariffa annua da pagare: €" . $tScontato;
        } else if($frequenza == "trimestrale") {
            echo "Siccome ha scelto di pagare ogni 3 mesi, ha diritto al 15% sconto.";
            echo "<br><br>";
            $totale = $prezzo * 12;
            $tScontato = $totale - ($totale * 0.15);
            echo "Tariffa annua da pagare: €" . $tScontato;
        } else if($frequenza == "annuale") {
            echo "Siccome ha scelto di pagare annualmente, ha diritto al 20% sconto.";
            echo "<br><br>";
            $totale = $prezzo * 12;
            $tScontato = $totale - ($totale * 0.20);
            echo "Tariffa annua da pagare: €" . $tScontato;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>abbonamento_palestra</title>
</head>
<body>
    
</body>
</html>