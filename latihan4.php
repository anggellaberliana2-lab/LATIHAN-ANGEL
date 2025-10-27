<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BEASISWA</title>
    <script type="text/javascript">
        function myfunction()
        {
            alert(txt)
        }
        </script>
</head>
<body>
    <h1>DATA PENERIMAAN BEASISWA</h1>
    <form action="beasiswa_output.php" method="post">
        <!-- <pre> -->
        Nama: <input type="text" name="Nama"><br>
        NIS: <input type="text" name="NIS"><br>
        Kelas: <input type="text" name="Kelas"><br>
        Jurusan:
        <select name=jurusan>
            <option value="RPL">RPL</option>
            <option value="AKT">AKT</option>
            <option value="BDP">BDP</option>
            <option value="DKV">DKV</option>
            <option value="ANM">ANM</option>
</select>
<br>
        Jenis Kelamin:<input type="radio" value=Perempuan name="Gender">Perempuan
        <input type="radio" value=Laki-laki name="gender" value="Laki-laki">Laki-laki<br>

        Nilai:<input type="text" name="Nilai"><br>
        <input type="SUBMIT" onclick="myfunction('ANNYEONGGG')" value="SEND">
        <input type="SUBMIT" onclick="myfunction('YAREUUUUU')" value="RESET">
        
        <?php
        $Nama= $_POST['Nama'];
        $NIS= $_POST['NIS'];
        $Kelas= $_POST['Kelas'];
        $Jurusan= $_POST['Jurusan'];
        $Gender= $_POST['Gender'];
        $Nilai= $_POST['Nilai'];

        if (!empty($Nama)) {
            echo "Nama: $Nama <br>"
        }
        if (!empty($NIS)) {
            echo "NIS: $NIS <br>"
        }
        if (!empty($Kelas)) {
            echo "Kelas: $Kelas <br>"
        }
        if (!empty($Jurusan)) {
            echo "Jurusan: $Jurusan <br>"
        }
        if (!empty($Gender)) {
            echo "Gender: $Gender <br>"
        }
        if (!empty($Nilai)) {
            echo "Nilai: $Nilai <br>"
        }

        if(($Nilai>=0))
</form>
</body>
</html>