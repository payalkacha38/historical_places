<?php
#Connection to the db
$server="localhost";
$uname="root";
$password="";
$dbname="hplaces";
$con=mysqli_connect($server, $uname ,$password,$dbname);
#$con=mysqli_connect("localhost","root"," ","student");
if(!$con){
    die("connection to the database failed due to ". mysqli_connect_error());
  }
  else{
   // echo "success connecting to db";
  }
?>