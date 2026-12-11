<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<?php
$nombre1="";
$nombre2="";
$grillo1="Migueli";
$grillo2="Chemi";
$grillo3="Setas";
$grillo4="Rufus";
$grillo5="Quegu";

if(isset($_POST["empezar"]))
    {
        $nombre1=$_POST["nombre1"];
        $nombre2=$_POST["nombre2"];
    }
for($i=1; $i<=5; $i++)
    {
        $nombre_p="p".$i;
        $$nombre_p=rand(1,4);
    }
?>
<body>
    <h1>CRI CRI RACE</h1>
    <form action="CCR_03.php" method="post">
        <input type="hidden" name="nombre1" value="<?php echo $nombre1?>">
        <input type="hidden" name="nombre2" value="<?php echo $nombre2?>">
        <table border="1">
            <tr>
                <th>GRILLOS</th>
                <th>P</th>
                <th><?php echo $nombre1?></th>
                <th><?php echo $nombre2?></th>
            </tr>
            <?php
            for ($i=1;$i<=5;$i++)
            {
                $nombre_g="grillo".$i;
                $nombre_p="p".$i;
                echo "<tr><td>".$$nombre_g."</td>";
                echo "<td>x".$$nombre_p."<input type='hidden' name='p$i' value='".$$nombre_p."'></td>";
                echo "<td><input type='radio' name='apuesta1' value='$i'></td>";
                echo "<td><input type='radio' name='apuesta2' value='$i'></td></tr>";
            }
            ?>
        </table>
        <input type="submit" name="go" value="GO">
    </form>
</body>
</html>
