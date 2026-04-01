<?php 

    $url = "http://thejewellersassociation.org/api/mjdtarates.php";   
    $ch = curl_init();   
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);   
    curl_setopt($ch, CURLOPT_URL, $url);   
    $res = curl_exec($ch);   
    echo json_encode($res);
    
?>