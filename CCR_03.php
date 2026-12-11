<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php
function se_mueve($p){
    $mueve=false;
    switch($p){
        case 1:
            $mueve=(rand(1,3)<=2);
            break;
        case 2:
            $mueve(rand(1,2)==1);
            break;
        case 3:
            $mueve=(rand(1,3)==1);
            break;
        case 4:
            $mueve=(rand(1,6)==1);
            break;
    }return $mueve;
}

$nombre1=$_POST["nombre1"] ?? "";
$nombre2=$_POST["nombre2"] ?? "";
$apuesta1=$_POST["apuesta1"] ?? "";
$apuesta2=$_POST["apuesta2"] ?? "";
$grillo1="Miguelí";
$grillo2="Chemí";
$grillo3="Setas";
$grillo4="Rufus";
$grillo5="Quegú";
$accion="CCR_03.php";
$deshabilitado="disabled";
for ($i=1;$i<=5;$i++)
{
    $nombre_p="p".$i;
    $$nombre_p="";
    $nombre_pos="pos".$i;
    $$nombre_pos="";
}
if (isset($_POST["go"]))
{
    for ($i=1;$i<=5;$i++)
    {
        $nombre_p="p".$i;
        $$nombre_p=(int)$_POST["p".$i];
        $nombre_pos="pos".$i;
        $$nombre_pos=1;
    }
}
elseif (isset($_POST["paso"]))
{
    for ($i=1;$i<=5;$i++)
    {
        $nombre_p="p".$i;
        $$nombre_p=(int)$_POST["p".$i];
        $nombre_pos="pos".$i;
        $$nombre_pos=(int)$_POST["pos".$i];
        if (se_mueve($$nombre_p))
        {
            $$nombre_pos=$$nombre_pos+1;
        }
        if ($$nombre_pos==5)
        {
            $accion="CCR_04.php";
            $deshabilitado="";
        }
    }
}

?>
<body>
    <h1>CRI CRI RACE</h1>
    <form action="<?php echo $accion?>" method="post">
    <input type="hidden" name="nombre1" value="<?php echo $nombre1?>">
    <input type="hidden" name="nombre2" value="<?php echo $nombre2?>">
    <input type="hidden" name="apuesta1" value="<?php echo $apuesta1?>">
    <input type="hidden" name="apuesta2" value="<?php echo $apuesta2?>">
        <table>
            <tr>
                <td></td>
                <?php
                for ($j=1;$j<=5;$j++)
                {
                    echo "<th>$j</th>";
                }
                ?>
            </tr>
            <?php
            for ($i=1;$i<=5;$i++)
            {
                $nombre_g="grillo".$i;
                $nombre_p="p".$i;
                $nombre_pos="pos".$i;
                echo "<tr><td>".$$nombre_g;
                echo "<input type='hidden' name='p$i' value='".$$nombre_p."'>";
                echo "<input type='hidden' name='pos$i' value='".$$nombre_pos."'></td>";
                for ($j=1;$j<=5;$j++)
                {
                    $asterisco=($$nombre_pos==$j)?"*":"";
                    echo "<td>$asterisco</td>";
                }
                echo "</tr>";
            }
            ?>
        </table>
        <input type="submit" name="fin" value="FIN" <?php echo $deshabilitado?>>
        <input type="submit" name="paso" value="Paso">
    </form>
</body>
</html>
