<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foreach</title>
</head>
<body>
    <?php
    $array = array('APAA YAA BINGOENGGGG', 'NOA IMOET', 'TAEHYUNG SWAMI');
    foreach($array as $key => $value)
    {
        echo $key . $value.'<br/>';
    }
    ?>
</body>
</html>