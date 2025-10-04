<?php
#Connection to the db
$server="localhost";
$uname="root";
$password="";
$database="hplaces";
$con=mysqli_connect($server, $uname ,$password,$database);

if(!$con){
    die("connection to the database failed due to ". mysqli_connect_error());
  }
  else{
    //echo "success connecting to db";
  }
?>