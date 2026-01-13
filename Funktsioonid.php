<?php
//uudiste lugemise funktsioon
function uudised($url, $kogus)
{
    $feed=simplexml_load_file($url);
    echo "<ul>";
    echo "kuupäev: ".date("d.m.y", strtotime($feed->channel->item->pubDate));
    $loendur=0;
    foreach ($feed->channel->item as $item) {
        if ($loendur <= $kogus) {
            echo "<li>";
            echo "<a href='$item->link' target='_blank'>".$item->title."</a>";
            echo "</li>";
            echo $item->description;
            $imgurl = $item -> enclosure -> attributes() -> url;
            echo "<img src='$imgurl'>";
            echo "</li>";
            $loendur++;
        }
    }
    echo "</ul>";

}
