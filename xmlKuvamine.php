<?php
$opilased=simplexml_load_file("opilased.xml");

// Õpilase kustutamine
if(isset($_GET['kustuta'])){
    $kustutaIsikukood = $_GET['kustuta'];

    $xmlDoc = new DOMDocument("1.0","UTF-8");
    $xmlDoc->preserveWhiteSpace = false;
    $xmlDoc->load('opilased.xml');
    $xmlDoc->formatOutput = true;

    $xpath = new DOMXPath($xmlDoc);
    $opilased_nodes = $xpath->query("//opilane[isikukood='$kustutaIsikukood']");

    if($opilased_nodes->length > 0){
        $opilane_node = $opilased_nodes->item(0);
        $opilane_node->parentNode->removeChild($opilane_node);
        $xmlDoc->save('opilased.xml');

        // Laadi XML fail uuesti
        $opilased=simplexml_load_file("opilased.xml");

        echo "<script>alert('Õpilane kustutatud!');</script>";
    }
}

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

    // Salvestame spetsiaalsed väljad
    $linn = isset($_POST['linn']) ? $_POST['linn'] : '';
    $maakond = isset($_POST['maakond']) ? $_POST['maakond'] : '';
    $pilt = isset($_POST['pilt']) ? $_POST['pilt'] : '';
    $aine1_nimetus = isset($_POST['aine1_nimetus']) ? $_POST['aine1_nimetus'] : '';
    $aine1_hinne = isset($_POST['aine1_hinne']) ? $_POST['aine1_hinne'] : '';
    $aine2_nimetus = isset($_POST['aine2_nimetus']) ? $_POST['aine2_nimetus'] : '';
    $aine2_hinne = isset($_POST['aine2_hinne']) ? $_POST['aine2_hinne'] : '';

    // Eemaldame spetsiaalsed väljad POST massiivist
    unset($_POST['linn']);
    unset($_POST['maakond']);
    unset($_POST['pilt']);
    unset($_POST['aine1_nimetus']);
    unset($_POST['aine1_hinne']);
    unset($_POST['aine2_nimetus']);
    unset($_POST['aine2_hinne']);

    // Lisa tavalised väljad (nimi, isikukood, eriala)
    foreach($_POST as $voti=>$vaartus){
        $kirje = $xmlDoc->createElement($voti,$vaartus);
        $xml_opilane->appendChild($kirje);
    }

    // Lisa pilt
    if(!empty($pilt)){
        $xml_opilane->appendChild($xmlDoc->createElement('pilt', $pilt));
    }

    // Lisa elukoht eraldi elemendina
    if(!empty($linn) && !empty($maakond)){
        $xml_elukoht = $xmlDoc->createElement("elukoht");
        $xml_elukoht->appendChild($xmlDoc->createElement('linn',$linn));
        $xml_elukoht->appendChild($xmlDoc->createElement('maakond',$maakond));
        $xml_opilane->appendChild($xml_elukoht);
    }

    // Lisa esimene aine
    if(!empty($aine1_nimetus) && !empty($aine1_hinne)){
        $xml_aine1 = $xmlDoc->createElement("aine");
        $xml_aine1->appendChild($xmlDoc->createElement('nimetus', $aine1_nimetus));
        $xml_aine1->appendChild($xmlDoc->createElement('hinne', $aine1_hinne));
        $xml_opilane->appendChild($xml_aine1);
    }

    // Lisa teine aine
    if(!empty($aine2_nimetus) && !empty($aine2_hinne)){
        $xml_aine2 = $xmlDoc->createElement("aine");
        $xml_aine2->appendChild($xmlDoc->createElement('nimetus', $aine2_nimetus));
        $xml_aine2->appendChild($xmlDoc->createElement('hinne', $aine2_hinne));
        $xml_opilane->appendChild($xml_aine2);
    }

    $xmlDoc->save('opilased.xml');

    // Laadi XML fail uuesti, et uus õpilane kohe kuvataks
    $opilased=simplexml_load_file("opilased.xml");
}

//Õpilase otsing - TÄIENDATUD VERSIOON
function ErialaOtsing($paring){
    global $opilased;
    $tulemus=array();
    foreach ($opilased->opilane as $opilane){
        // Otsing eriala järgi
        if(substr(strtolower($opilane->eriala), 0, strlen($paring)) == strtolower($paring)) {
            array_push($tulemus, $opilane);
        }
        // Otsing nime järgi
        else if (substr(strtolower($opilane->nimi), 0, strlen($paring)) == strtolower($paring)) {
            array_push($tulemus, $opilane);
        }
        // Otsing isikukoodi järgi
        else if (substr(strtolower($opilane->isikukood), 0, strlen($paring)) == strtolower($paring)) {
            array_push($tulemus, $opilane);
        }
        // UUS: Otsing õppeaine järgi
        else {
            foreach($opilane->aine as $aine){
                if(substr(strtolower($aine->nimetus), 0, strlen($paring)) == strtolower($paring)){
                    array_push($tulemus, $opilane);
                    break; // Lisame õpilase ainult üks kord, isegi kui mitu ainet sobib
                }
            }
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

    <label for="pilt">Pildi URL:</label>
    <input type="text" name="pilt" id="pilt" placeholder="https://..."><br>

    <label for="linn">Linn:</label>
    <input type="text" name="linn" id="linn" required><br>

    <label for="maakond">Maakond:</label>
    <input type="text" name="maakond" id="maakond" required><br>

    <h3>Esimene õppeaine</h3>
    <label for="aine1_nimetus">Õppeaine 1 nimetus:</label>
    <input type="text" name="aine1_nimetus" id="aine1_nimetus" required><br>

    <label for="aine1_hinne">Õppeaine 1 hinne (1-5):</label>
    <input type="number" name="aine1_hinne" id="aine1_hinne" min="1" max="5" required><br>

    <h3>Teine õppeaine</h3>
    <label for="aine2_nimetus">Õppeaine 2 nimetus:</label>
    <input type="text" name="aine2_nimetus" id="aine2_nimetus" required><br>

    <label for="aine2_hinne">Õppeaine 2 hinne (1-5):</label>
    <input type="number" name="aine2_hinne" id="aine2_hinne" min="1" max="5" required><br>

    <input type="submit" name="submit" value="Lisa õpilane">
</form>

<?php
//kõik õpilased
?>
<h2>Otsi õpilasi</h2>
<form action="?" method="post">
    <label for="otsing">Otsi:</label>
    <input type="text" name="otsing" id="otsing" placeholder="nimi | eriala | isikukood | õppeaine">
    <input type="submit" value="OK">
</form>
<?php
//otsingu tulemus:
if(!empty($_POST['otsing'])){
    $tulemus=erialaOtsing($_POST['otsing']);

    echo "<table>
    <tr>
        <th>Pilt</th>
        <th>Õpilase nimi</th>
        <th>Isikukood</th>
        <th>Eriala</th>
        <th>Elukoht</th>
        <th>Õppeained ja hinded</th>
        <th>Tegevused</th>
    </tr>";
    foreach($tulemus as $opilane){
        echo "<tr>";

        // Pilt
        echo "<td>";
        if(isset($opilane->pilt)){
            echo "<img src='".$opilane->pilt."' class='opilane-pilt' alt='Õpilase pilt'>";
        }
        echo "</td>";

        echo "<td>".$opilane->nimi."</td>";
        echo "<td>".$opilane->isikukood."</td>";
        echo "<td>".$opilane->eriala."</td>";
        echo "<td>".$opilane->elukoht->linn.", ".$opilane->elukoht->maakond."</td>";

        // Õppeained ja hinded
        echo "<td><div class='ained-list'>";
        if(isset($opilane->aine)){
            foreach($opilane->aine as $aine){
                echo "<div class='aine-item'>";
                echo "<strong>".$aine->nimetus.":</strong> ".$aine->hinne;
                echo "</div>";
            }
        }
        echo "</div></td>";

        // Kustuta nupp
        echo "<td>";
        echo "<a href='?kustuta=".$opilane->isikukood."' class='kustuta-nupp' onclick='return confirm(\"Kas oled kindel, et soovid õpilase kustutada?\")'>Kustuta</a>";
        echo "</td>";

        echo "</tr>";
    }

    echo "</table>";
} else {
?>
<table>
    <tr>
        <th>Pilt</th>
        <th>Õpilase nimi</th>
        <th>Isikukood</th>
        <th>Eriala</th>
        <th>Elukoht</th>
        <th>Õppeained ja hinded</th>
        <th>Tegevused</th>
    </tr>
    <?php
    foreach ($opilased->opilane as $opilane) {
        echo "<tr>";

        // Pilt
        echo "<td>";
        if(isset($opilane->pilt)){
            echo "<img src='".$opilane->pilt."' class='opilane-pilt' alt='Õpilase pilt'>";
        }
        echo "</td>";

        echo "<td>".$opilane->nimi."</td>";
        echo "<td>".$opilane->isikukood."</td>";
        echo "<td>".$opilane->eriala."</td>";
        echo "<td>".$opilane->elukoht->linn.", ".$opilane->elukoht->maakond."</td>";

        // Õppeained ja hinded
        echo "<td><div class='ained-list'>";
        if(isset($opilane->aine)){
            foreach($opilane->aine as $aine){
                echo "<div class='aine-item'>";
                echo "<strong>".$aine->nimetus.":</strong> ".$aine->hinne;
                echo "</div>";
            }
        }
        echo "</div></td>";

        // Kustuta nupp
        echo "<td>";
        echo "<a href='?kustuta=".$opilane->isikukood."' class='kustuta-nupp' onclick='return confirm(\"Kas oled kindel, et soovid õpilase kustutada?\")'>Kustuta</a>";
        echo "</td>";

        echo "</tr>";
    }
    }
    ?>
</table>
</body>
</html>