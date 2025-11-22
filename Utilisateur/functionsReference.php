<?php
function generateReference($length = 10) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $reference = '';
    for ($i = 0; $i < $length; $i++) {
        $reference .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $reference;
}
?>