<?php 
 define("HOST", "localhost");
 define("DBNAME", "monipur_school");
 define("USERNAME", "root");
 define("PASSWORD", "");
 define("PORT", "3306");
 
 try{
   $db= new mysqli(HOST, USERNAME, PASSWORD, DBNAME,PORT);
//    echo "database connected successfully";
 }catch(Throwable $th){
    echo $th->getMessage();
 }
 
?>