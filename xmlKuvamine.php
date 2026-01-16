<?php
$opilased=simplexml_load_file("opilased.xml");
//õpilase otsing
function ErialaOtsing($paring){
    global $opilased;
    $tulemus=array();
    foreach ($opilased->opilane as $opilane){
        if(substr($opilane->eriala, 0, strlen($paring)) ==
            strtolower($paring)) {
            array_push($tulemus, $opilane);
        }  else if (substr(strtolower($opilane->nimi), 0, strlen($paring))
            == strtolower($paring)) {
                array_push($tulemus, $opilane);
            } else if (substr(strtolower($opilane->isikukood), 0, strlen($paring))
                    == strtolower($paring)) {
                    array_push($tulemus, $opilane);



        };
    }
    return $tulemus;
}


?>
<!DOCTYPE html>
<html>
<head>
    <title>XML faili kuvamine - opilased.xml</title>
</head>
<body>
<h1>XML faili kuvamine - opilased.xml</h1>
<?php
//1.õpilase nimi
echo "1.õpilase nimi: ".$opilased->opilane[0]->nimi
//kõik õpilased
?>
<form action="?" method="post">
    <label for="otsing">Otsi:</label>
    <input type="text" name="otsing" id="otsing" placeholder="nimi | eriala | isikukood">
    <input type="submit" value="OK">
</form>
<?php
//otsingu tulemus:
if(!empty($_POST['otsing'])){
    $tulemus=erialaOtsing($_POST['otsing']);
    foreach($tulemus as $opilane){
    echo $opilane->nimi." - ".$opilane->eriala."<br>";
    }
}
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
        echo "<td>".$opilased->elukoht->linn.",";
         $opilased->elukoht->maakond."</td>";
         echo "</tr>";
        }
    ?>
</table>
</body>
</html>
