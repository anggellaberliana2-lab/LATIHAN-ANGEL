<?php
include("orang.php");

echo "<br>";
$dhika=new Orang(); // intantsiasi
$dhika->nama="Dhika Noviansyah";
$dhika->UcapSalam();

echo "<br>";
$shelly=new Orang();
$shelly->nama="Shelly Septiani";
$shelly->UcapSalam();

echo "<br>";
$waluh=new Orang();
$waluh->nama="waluh gagah";
$waluh->UcapSalam();