<?php
 include("waris1.php");
 // Pewarisan tanpa perubahan
 class OrangAussie extends Orang{
 }
 // Pewarisan dengan meng-override function UcapSalam
 // dan Penambahan Method
 class OrangSeoul extends Orang{
 protected $asal="Seoul"; // penambahan properti baru
 function UcapSalam(){
 echo "Hola. Gua ".$this->nama."<br>";
 }
 function UcapNegara(){  // penambahan method baru
 echo "Gua Dari ".$this->asal."<br>";
 }
 }
 $abel=new OrangAussie("Abel");
 $abel->UcapSalam();
 $taehyung=new OrangSeoul("Taehyung");
 $taehyung->UcapSalam();
 $taehyung->UcapNegara();
 ?>