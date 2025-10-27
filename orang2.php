<?php
class Orang{
    private $nama;
    function __construct($nama){
        $this->nama=$nama;
        echo "Constructor: $this->nama dilahirkan<br>";
    }
function UcapSalam(){
    echo "Hallo. Kenalin Gua ". $this->nama. "<br>";
}
function __destruct(){
    echo "Destructor: $this->nama meninggal dunia<br>";
}
}
?>