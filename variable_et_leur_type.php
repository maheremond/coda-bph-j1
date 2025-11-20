<?php
    $nb = 42;
    echo "Le nombre est : " . $nb;
    echo "$nb <br>";
    $str = "la vie l'univers et tout le reste";
    echo "variable str : " . $str;
    echo "$nb <br>";
    $ns = $nb . $str;
    echo "Le nombre + la chaine de caractere : " . $ns;
    echo "$nb <br>";
?>

<?php
$nb_tab = array();
$int = (int) "42";
$int = (int) 3.14;
$float = (float) 42.0;
$float = (float) "3,14";
print_r($nb_tab);
echo "$nb <br>";
$str_tab = array();
$string= (string) "hello";
$string = (string) "world";
print_r($str_tab);
echo "$nb <br>";
?>

<?php
$animal = [
    "nom chien" => "jazz",
    "age chien" => "12 ans"
];
print_r($animal);
echo "$nb <br>";
?>

<?php
$data = 42.0;
echo $data;
echo "$nb <br>";
$int = (int) $data;
echo $int;
echo "$nb <br>";
$str = (string) $int;
echo $str;
echo "$nb <br>";
?>
