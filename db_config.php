<?php
$host="sql212.byethost16.com";
$user="b16_41968318";
$pass="cpanel123";
$db_name="b16_41968318_tostato_db";
$conn =mysqli_connect($host,$user,$pass,$db_name);
if(!$conn){
    echo "errore:  ".mysqli_connect_error();
}
?>