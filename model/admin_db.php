<?php

function checkUserExists($email) {
    global $db;

    $query = "Select count(*) from admins where email = :email ";
    $statement = $db->prepare($query);
    $statement->bindValue(':email', $email);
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

function add_user($fName, $lastName, $email, $password, $gender, $admin) {
    global $db;
    $password = password_hash($password, PASSWORD_BCRYPT);

    $query = "INSERT INTO admins (firstName, lastName, email, password, gender, userType) VALUES (:fName, :lastName, :email, :password,:gender, :userType ) ";
    $statement = $db->prepare($query);
    $statement->bindValue(':fName', $fName);
    $statement->bindValue(':lastName', $lastName);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':password', $password);
    $statement->bindValue(':gender', $gender);
    $statement->bindValue(':userType', $admin);
    try {
        $statement->execute();
        $userId = $db->lastInsertId();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }

    $statement->closeCursor();
    return $userId;
}

function checkCredentials($email, $password) {
    global $db;

    $query = "Select * from admins where email=:email";
    $statement = $db->prepare($query);
    $statement->bindValue(':email', $email);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $users = $statement->fetch();
    $statement->closeCursor();
    $dbPass = $users['password'];
    if (!password_verify($password, $dbPass)) {
        return false;
    }
    $_SESSION['userId'] = $users['adminId'];
    $_SESSION['userType'] = $users['userType'];
    $_SESSION['userName'] = $users['firstName'] . " " . $users['LastName'];
    return true;
}

function getCompanies() {
    global $db;

    $query = "Select * from company;";
    $statement = $db->prepare($query);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $companies = $statement->fetchAll();
    $statement->closeCursor();
    return $companies;
}

function getCompanies2($userId) {
    global $db;

    $query = "Select * from company,admincompany where subordinateId=:userId and company.companyId=admincompany.companyId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':userId', $userId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $companies = $statement->fetchAll();
    $statement->closeCursor();
    return $companies;
}

function createCompany($companyName) {
    global $db;

    $query = "INSERT INTO company (companyName) VALUES ( :companyName) ";
    $statement = $db->prepare($query);
    $statement->bindValue(':companyName', $companyName);
    try {
        $statement->execute();
        $compId = $db->lastInsertId();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }

    $statement->closeCursor();
    return $compId;
}

function getEmployees($compId) {
    global $db;

    $query = "Select * from employee where companyId=:compId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':compId', $compId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $employees = $statement->fetchAll();
    $statement->closeCursor();
    return $employees;
}

function createEmployee($companyId, $employeeName) {
    global $db;

    $query = "INSERT INTO employee (companyId, employeeName) VALUES (:companyId,:employeeName) ;";
    $statement = $db->prepare($query);
    $statement->bindValue(':companyId', $companyId);
    $statement->bindValue(':employeeName', $employeeName);
    try {
        $statement->execute();
        $empId = $db->lastInsertId();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }

    $statement->closeCursor();
    return $empId;
}

function insertTime($employeeId, $date, $hours, $minutes) {
    global $db;

    $query = "INSERT INTO employeeanddate (employeeId, date, hours, minutes) VALUES (:employeeId,:date,:hours,:minutes );";
    $statement = $db->prepare($query);
    $statement->bindValue(':employeeId', $employeeId);
    $statement->bindValue(':date', $date);
    $statement->bindValue(':hours', $hours);
    $statement->bindValue(':minutes', $minutes);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
}

function getAdmins() {
    global $db;

    $query = "Select * from admins ;";
    $statement = $db->prepare($query);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $admins = $statement->fetchAll();
    $statement->closeCursor();
    return $admins;
}

function getAdmins2($userType) {
    global $db;
    $query = "Select * from admins where userType=:userType;";
    $statement = $db->prepare($query);
    $statement->bindValue(':userType', $userType);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $admins = $statement->fetchAll();
    $statement->closeCursor();
    return $admins;
}

function getSubordComp() {
    global $db;

    $query = "Select company.companyId, admincompany.subordinateId, admins.userType, company.companyName  from company,admincompany,admins where admins.adminId=admincompany.subordinateId and admincompany.companyId=company.companyId ;";
    $statement = $db->prepare($query);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $admins = $statement->fetchAll();
    $statement->closeCursor();
    return $admins;
}

function getClientComp() {
    global $db;

    $query = "Select company.companyId, admincompany.clientAdminId, admins.userType, company.companyName  from company,admincompany,admins where admins.adminId=admincompany.subordinateId and admincompany.companyId=company.companyId ;";
    $statement = $db->prepare($query);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $admins = $statement->fetchAll();
    $statement->closeCursor();
    return $admins;
}

function getHours($employeeId) {
    global $db;

    $query = "Select * from employeeanddate where employeeId=:employeeId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':employeeId', $employeeId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $admins = $statement->fetchAll();
    $statement->closeCursor();
    return $admins;
}

function specificHours($employeeId) {
    global $db;

    $query = "SELECT * FROM employeeanddate WHERE employeeId=:employeeId and date >= now() - INTERVAL 7 day ;";
    $statement = $db->prepare($query);
    $statement->bindValue(':employeeId', $employeeId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $admins = $statement->fetchAll();
    $statement->closeCursor();
    return $admins;
}

function compId($userId) {
    global $db;
    $query = "Select companyId from admincompany where clientAdminId=:userId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':userId', $userId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $compId = $statement->fetch();
    $statement->closeCursor();
     return $compId[0];
}

function deleteCompany($companyId){
     global $db;
    $query = "delete from company where companyId=:companyId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':companyId', $companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
}

function deleteCompany2($companyId){
     global $db;
    $query = "delete from employee where companyId=:companyId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':companyId', $companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
}

function deleteCompany3($companyId){
     global $db;
    $query = "delete from admincompany where companyId=:companyId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':companyId', $companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
}

function deleteCompany4($companyId){
     global $db;
    $query = "delete from employeeanddate where employeeId= (select employeeId from employee where employee.companyId=:companyId and employee.employeeId=employeeanddate.employeeId) ;";
    $statement = $db->prepare($query);
    $statement->bindValue(':companyId', $companyId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
}

function deleteAdmin($adminId){
     global $db;
    $query = "delete from admins where adminId=:adminId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':adminId', $adminId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
}
    
    function deleteEmployee($empId){
     global $db;
    $query = "delete from employee where employeeId=:empId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':empId',$empId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
}


   function deleteEmployee2($empId){
     global $db;
    $query = "delete from employeeanddate where employeeId=:empId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':empId',$empId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
   
}

function empDetails($employeeId) {
    global $db;
    $query = "Select company.companyName, employeeName from company, employee where employeeId=:employeeId and company.companyId=employee.companyId;";
    $statement = $db->prepare($query);
    $statement->bindValue(':employeeId', $employeeId);
    try {
        $statement->execute();
    } catch (PDOException $ex) {
        //ECHO "Connection Failure Error is " . $ex->getMesssage();
        //redirect to an error page passing the error message
        header("Location:../view/error.php?msg=" . $ex->getMessage());
        exit();
    }
    $details = $statement->fetch();
    $statement->closeCursor();
     return $details;
}



