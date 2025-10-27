<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php
$nilai=10;
if(($nilai>=0)&&($nilai<30))
{$grade="F";}
if(($nilai>=30)&&($nilai<50))
{$grade="E";}
if(($nilai>=50)&&($nilai<60))
{$grade="D";}
if(($nilai>=60)&&($nilai<75))
{$grade="C";}
if(($nilai>=75)&&($nilai<85))
{$grade="B";}
if(($nilai>=85)&&($nilai<100))
{$grade="A";}
else
{$grade="YAHAHA NILAINYA GADA";}
echo "Nilai Anda : $nilai, dikonversi menjadi $grade";
?>
<body>
    
</body>
</html>