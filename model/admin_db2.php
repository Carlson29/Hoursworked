<?php
function isPresent1($adminId, $companyId) {
    global $db;

    $query = "Select count(*) from admincompany where companyId=:companyId and subordinateId=:adminId;";
    $statement = $db->prepare($query);
      $statement->bindValue(':adminId',$adminId);
      $statement->bindValue(':companyId',$companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $count = $statement->fetchColumn();
    if ($count > 0) {
        return true;
    }
   $statement->closeCursor();
    return false;
}

function isPresent2($adminId, $companyId) {
    global $db;

    $query = "Select count(*) from admincompany where companyId=:companyId and clientAdminId=:adminId ;";
    $statement = $db->prepare($query);
      $statement->bindValue(':adminId',$adminId);
      $statement->bindValue(':companyId',$companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $count = $statement->fetchColumn();
    if ($count > 0) {
        return true;
    }
   $statement->closeCursor();
    return false;
}


function update2($adminId) {
    global $db;

    $query = "Update adminCompany set clientAdminId = 0 where clientAdminId=:adminId;";
    $statement = $db->prepare($query);
      $statement->bindValue(':adminId',$adminId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
   
}

function update($adminId) {
    global $db;

    $query = "UPDATE admincompany SET subordinateId = 0 WHERE subordinateId=:adminId";
    $statement = $db->prepare($query);
      $statement->bindValue(':adminId',$adminId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
   
}


function updateComp($adminId, $companyId) {
    global $db;

    $query = "UPDATE admincompany SET subordinateId=:adminId WHERE companyId=:companyId";
    $statement = $db->prepare($query);
      $statement->bindValue(':adminId',$adminId);
      $statement->bindValue(':companyId',$companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
   
}

function updateComp2($adminId, $companyId) {
    global $db;

    $query = "UPDATE admincompany SET clientAdminId=:adminId WHERE companyId =:companyId";
    $statement = $db->prepare($query);
      $statement->bindValue(':adminId',$adminId);
      $statement->bindValue(':companyId',$companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
   
}

function insertComp($companyId, $adminId) {
    global $db;

    $query = "INSERT INTO admincompany (companyId,subordinateId) VALUES (:companyId,:subordinateId);";
    $statement = $db->prepare($query);
    $statement->bindValue(':companyId', $companyId);
    $statement->bindValue(':subordinateId', $adminId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }

}

function insertComp2($companyId, $adminId) {
    global $db;

    $query = "INSERT INTO admincompany (companyId,clientAdminId) VALUES (:companyId,:clientAdminId);";
    $statement = $db->prepare($query);
    $statement->bindValue(':companyId', $companyId);
    $statement->bindValue(':clientAdminId', $adminId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }

}

function isPresent3($companyId) {
    global $db;

    $query = "Select count(*) from admincompany where companyId=:companyId;";
    $statement = $db->prepare($query);
      $statement->bindValue(':companyId',$companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $count = $statement->fetchColumn();
    if ($count > 0) {
        return true;
    }
   $statement->closeCursor();
    return false;
}