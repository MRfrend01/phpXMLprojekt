<?php
$opilased=simplexml_load_file("opilased.xml");
$feed=simplexml_load_file("https://www.err.ee/rss");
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
<h1>RSS uudiste lugemine</h1>
<?php
echo "<ul>";
foreach ($feed->channel->item as $item) {
    echo "<li>
<a href='$item->link' target='_blank'>".$item->title."</a>";
    echo $item->description;
    echo "kuupäev".$item->pubDate."</li>";
    echo "</li>";
    }
    echo "</ul>";
?>
</body>
</html>
