<?php
class Visibility{
    public $public = 'public';
    protected $protected = 'protected';
    private $private = 'private';

    function CetakProperti()
    {
        echo "Akses dari dalam class <br>";
        echo "public : ".$this->public."<br>";
        echo "protected : ".$this->protected."<br>";
        echo "private : ".$this->private."<br>";
    }
}

$obj = new Visibility();
$obj->CetakProperti();

echo "<br> Pengaksesan dari luar class <br>";
echo "public : ".$obj->public."<br>"; //OK
echo "protected : ".$obj->protected."<br>"; //ERROR
echo "private : ".$obj->private."<br>"; //ERROR
?>