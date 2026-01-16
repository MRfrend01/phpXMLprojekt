<?php
$opilased=simplexml_load_file("opilased.xml");

// XML faili täiendamine uue õpilasega
if(isset($_POST['submit'])){
    $xmlDoc = new DOMDocument("1.0","UTF-8");
    $xmlDoc->preserveWhiteSpace = false;
    $xmlDoc->load('opilased.xml');
    $xmlDoc->formatOutput = true;

    $xml_root = $xmlDoc->documentElement;
    $xmlDoc->appendChild($xml_root);

    $xml_opilane = $xmlDoc->createElement("opilane");
    $xmlDoc->appendChild($xml_opilane);

    $xml_root->appendChild($xml_opilane);

    unset($_POST['submit']);

    // Elukoht on eraldi element, mida tuleb käsitleda teistmoodi
    if(isset($_POST['linn']) && isset($_POST['maakond'])){
        $linn = $_POST['linn'];
        $maakond = $_POST['maakond'];
        unset($_POST['linn']);
        unset($_POST['maakond']);

        // Lisa tavalised väljad
        foreach($_POST as $voti=>$vaartus){
            $kirje = $xmlDoc->createElement($voti,$vaartus);
            $xml_opilane->appendChild($kirje);
        }

        // Lisa elukoht eraldi elemendina
        $xml_elukoht = $xmlDoc->createElement("elukoht");
        $xml_elukoht->appendChild($xmlDoc->createElement('linn',$linn));
        $xml_elukoht->appendChild($xmlDoc->createElement('maakond',$maakond));
        $xml_opilane->appendChild($xml_elukoht);
    } else {
        foreach($_POST as $voti=>$vaartus){
            $kirje = $xmlDoc->createElement($voti,$vaartus);
            $xml_opilane->appendChild($kirje);
        }
    }

    $xmlDoc->save('opilased.xml');

    // Laadi XML fail uuesti, et uus õpilane kohe kuvataks
    $opilased=simplexml_load_file("opilased.xml");
}

//Õpilase otsing
function ErialaOtsing($paring){
    global $opilased;
    $tulemus=array();
    foreach ($opilased->opilane as $opilane){
        if(substr($opilane->eriala, 0, strlen($paring))
            ==  strtolower($paring)) {
            array_push($tulemus, $opilane);
        }  else if (substr(strtolower($opilane->nimi), 0, strlen($paring))
            == strtolower($paring)) {
            array_push($tulemus, $opilane);
        } else if (substr(strtolower($opilane->isikukood), 0, strlen($paring))
            == strtolower($paring)) {
            array_push($tulemus, $opilane);
        }
    }
    return $tulemus;
}


?>
<!DOCTYPE html>
<html>
<head>
    <title>XML faili kuvamine - opilased.xml</title>
    <link rel="stylesheet" href="kujndus.css">
</head>
<body>
<h1>XML faili kuvamine - opilased.xml</h1>

<!-- Vorm uue õpilase lisamiseks -->
<h2>Lisa uus õpilane</h2>
<form action="?" method="post">
    <label for="nimi">Nimi:</label>
    <input type="text" name="nimi" id="nimi" required><br>

    <label for="isikukood">Isikukood:</label>
    <input type="text" name="isikukood" id="isikukood" required><br>

    <label for="eriala">Eriala:</label>
    <input type="text" name="eriala" id="eriala" required><br>

    <label for="linn">Linn:</label>
    <input type="text" name="linn" id="linn" required><br>

    <label for="maakond">Maakond:</label>
    <input type="text" name="maakond" id="maakond" required><br>

    <input type="submit" name="submit" value="Lisa õpilane">
</form>

<?php
//kõik õpilased
?>
<h2>Otsi õpilasi</h2>
<form action="?" method="post">
    <label for="otsing">Otsi:</label>
    <input type="text" name="otsing" id="otsing" placeholder="nimi | eriala | isikukood">
    <input type="submit" value="OK">
</form>
<?php
//otsingu tulemus:
if(!empty($_POST['otsing'])){
    $tulemus=erialaOtsing($_POST['otsing']);

    echo "<table>
    <tr>
        <th>õpilase nimi</th>
        <th>isikukood</th>
        <th>eriala</th>
        <th>elukoht</th>
    </tr>";
    foreach($tulemus as $opilane){
        echo "<tr>";
        echo "<tr>";
        echo "<td>".$opilane->nimi."</td>";
        echo "<td>".$opilane->isikukood."</td>";
        echo "<td>".$opilane->eriala."</td>";
        echo "<td>".$opilane->elukoht->linn.",";
        $opilased->elukoht->maakond."</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
?>
<table>
    <tr>
        <th>õpilase nimi</th>
        <th>isikukood</th>
        <th>eriala</th>
        <th>elukoht</th>
    </tr>
    <?php
    foreach ($opilased->opilane as $opilased) {
        echo "<tr>";
        echo "<td>".$opilased->nimi."</td>";
        echo "<td>".$opilased->isikukood."</td>";
        echo "<td>".$opilased->eriala."</td>";
        echo "<td>".$opilased->elukoht->linn.",".
            $opilased->elukoht->maakond."</td>";
        echo "</tr>";
    }
    }
    ?>
</table>
</body>
</html>