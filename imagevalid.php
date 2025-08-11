<?php 

$exntension = pathinfo("profile.jpg",PATHINFO_EXTENSION);
$allowedExtensions = ["jpg","jpeg","png","avif","webp"];

$isValidEtension = in_array($exntension,$allowedExtensions);

if($isValidEtension){
    echo "Extension Matched";
}
else{
    echo "Not Matched";
}
?>