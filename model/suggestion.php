<?php

require_once 'database.php';
//include 'admin_db.php';


$assocArr = array();
$userId= filter_input(INPUT_GET, "userId", FILTER_UNSAFE_RAW);
$userType =filter_input(INPUT_GET, "userType", FILTER_UNSAFE_RAW);
$name= filter_input(INPUT_GET,"name", FILTER_UNSAFE_RAW);
$results ;


if ($name!= null) {
    if ($userType == 1) {
      global $db;    
    $query = "Select * from company WHERE companyName LIKE :name";
    $statement = $db->prepare($query);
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
    
   else if ($userType == 2) {
         global $db;
       $query = "Select * from company,admincompany where subordinateId=:userId and company.companyId=admincompany.companyId and companyName LIKE :name";
    //Select * from company,admincompany where subordinateId=1 and company.companyId=admincompany.companyId and companyName LIKE 'g%';
       $statement = $db->prepare($query);
    $statement->bindValue(":name",$name."%", PDO::PARAM_STR);
     $statement->bindValue(':userId',$userId);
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

}


$comp = array();

   foreach ($results as $result){
        $comp[$result[0]] = $result[1];
     /* echo  $result[0] . "yeah" . $result[1];
      echo "<br>";*/
      
    }
    //print_r($comp);
    $response = json_encode($comp);
    echo $response;

