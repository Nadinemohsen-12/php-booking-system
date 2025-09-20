<?php
function get_db_connect(){
$hostname="localhost";
$username="root";
$password="";
$dbname="hr3";
try{
    $con = new mysqli($hostname,$username,$password,$dbname);
    if($con->connect_error){
        echo "connection faild :".$con->connect_error;
    }else{
        $con->set_charset("utf8");
        return $con;
    }
    
}catch(Exception $e){
    echo "erorr".$e->getMessage();
}
}
?>