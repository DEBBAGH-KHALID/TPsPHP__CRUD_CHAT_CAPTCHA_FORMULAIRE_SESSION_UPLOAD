<?php
session_start();

// Code aléatoire de 5 caractères
$code = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 5);
$_SESSION['code'] = $code;

// Création de l'image
$image = imagecreatetruecolor(120, 40);
$fond = imagecolorallocate($image, 230, 230, 230);
$noir = imagecolorallocate($image, 0, 0, 0);
$gris = imagecolorallocate($image, 150, 150, 150);
imagefill($image, 0, 0, $fond);

// Quelques lignes pour gêner les robots
for ($i = 0; $i < 5; $i++) {
    imageline($image, rand(0, 120), rand(0, 40), rand(0, 120), rand(0, 40), $gris);
}
imagestring($image, 5, 38, 12, $code, $noir);

header('Content-Type: image/png');
imagepng($image);
