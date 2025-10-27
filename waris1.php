<?php
 class Orang{
 protected $nama;
 function __construct($nama){
 $this->nama=$nama;
 }
 function UcapSalam(){
 echo "Hola. Aku ".$this->nama."<br>";
 }
 }
 ?>