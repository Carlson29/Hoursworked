<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require_once 'database.php';
//include 'admin_db.php';


$assocArr = array();
$companyId= filter_input(INPUT_GET, "companyId", FILTER_UNSAFE_RAW);
$name= filter_input(INPUT_GET, "name", FILTER_UNSAFE_RAW);
$results ;


if ($name!= null) {
      global $db;    
    $query = "Select * from employee WHERE companyId=:companyId and employeeName LIKE :name";
    $statement = $db->prepare($query);
     $statement->bindValue(':companyId', $companyId);
    $statement->bindValue(":name",$name."%", PDO::PARAM_STR);
    //$statement->bindValue(":region",$region,PDO::PARAM_STR);
    try {
        $statement->execute();
    }
    catch(PharException $e) {
        echo $e->getMessage();
        exit();
    }
    $results = $statement->fetchAll();
    $statement->closeCursor();
    

}


$comp = array();

   foreach ($results as $result){
        $comp[$result[0]] = $result[2];
      /*echo  $result[0] . "yeah" . $result[2];
      echo "<br>";*/
      
    }
    //print_r($comp);
    $response = json_encode($comp);
    echo $response;

