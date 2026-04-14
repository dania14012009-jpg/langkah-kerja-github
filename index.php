<?php
    //Lengkapkan sambungan ke db
include ('db_conn.php');
?>

<html>
<head>
    <title>Kelab E-Sport</title>
    <link rel="stylesheet" type="text/css" href="style.css">

    </body>
</head>

<body>
    <h2>REKOD AHLI KELAB E-SPORT</h2>
    
    <center>
    <table>
        <thead>
            <tr>
                <th rowspan="2">ID PEMAIN</th>
                <th rowspan="2">NAMA PENUH</th>
                <th rowspan="2">NAMA GELARAN</th>
                <th rowspan="2">PERANAN</th>
                <th colspan="2">SELENGGARA</th>
            </tr>
            <tr>
                <th>KEMASKINI</th>
                <th>PADAM</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Memaparkan rekod ahli daripada pangkalan data 
            $papar = mysqli_query($conn, "SELECT * FROM ahli");
            while($row = mysqli_fetch_assoc($papar)){
                //Lengkapkan kod berikut
                echo "<tr>";

                    echo "<td>".$row['id_pemain']."</td>";
                    echo "<td>".$row['nama_penuh']."</td>";
                    echo "<td>".$row['nama_gelaran']."</td>";
                    echo "<td>".$row['peranan']."</td>";
                    echo "<td> <a href='update.php?id_pemain=".$row['id_pemain']."' style='color: #ffca28;' >Kemaskini</a>
                         </td>";
                    echo "<td> <a  href='remove.php?id_pemain=".$row['id_pemain']."'onclick=\"return confirm('Rekod ini akan dihapuskan')\"style='color: #ff4d4d;'>Padam </a></td>";
                     echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <a href="add_member.php">
        <button class="btn-tambah">+ TAMBAH AHLI BAHARU</button>
    </a>
    </center>
</body>
</html>