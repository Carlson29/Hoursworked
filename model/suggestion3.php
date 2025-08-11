<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
require_once 'database.php';
include 'admin_db2.php';

$assocArr = array();

$local= $_POST['local'];
if($local!=0){
$adminId= $_POST['adminId'];
$compId= $_POST['compId'];
$userType= $_POST['userType'];
$id= $_POST['id'];
$length=count($adminId);
$state="true";
}
else{
 $id= $_POST['id']; 
 $userType= $_POST['userType'];
 $state="false";
}
$results ;

if($userType==2){
    if($state=="true"){
    update($adminId[0]);
    for ($i=0; $i<$length; $i++){
        if(isPresent3($compId[$i])==true){
            updateComp($adminId[$i], $compId[$i]);
        }
        else {
            insertComp($compId[$i], $adminId[$i]);
        }
    }
}
else {
    update($id); 
}
}
else if($userType==3){
   if($state=="true"){
    update2($adminId[0]);
     for ($i=0; $i<$length; $i++){
        if(isPresent3($compId[$i])==true){
            updateComp2($adminId[$i], $compId[$i]);
        }
        else {
            insertComp2($compId[$i], $adminId[$i]);
        }
    }
}
else{
  update2($id);  
}
}
$comp="Assigned";
$response = json_encode($comp);
    echo $response;


