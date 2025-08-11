
<?php

session_start();
//function on requrred pages 
require '../model/database.php';
require '../model/admin_db.php';

if (isset($_SESSION['userId'])) {
    $userId = $_SESSION['userId'];
} else {
    $userId = "";
}

$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
    $action = filter_input(INPUT_GET, 'action');
}
if ($action == NULL && $userId != NULL) {
    $action = 'show_login';
} elseif ($action == NULL && $userId == NULL) {
    $action = 'show_login';
}


switch ($action) {

    case "show_signup":
        $title = "create admin";
        $msg = filter_input(INPUT_GET, "msg", FILTER_UNSAFE_RAW);
        include "../view/signup.php";
        break;

    case "do_signup":
        $fName = filter_input(INPUT_POST, "fName", FILTER_UNSAFE_RAW);
        $lastName = filter_input(INPUT_POST, "lastName", FILTER_UNSAFE_RAW);
        $email = filter_input(INPUT_POST, "email", FILTER_UNSAFE_RAW);
        $password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW);
        $admin = filter_input(INPUT_POST, "admin", FILTER_UNSAFE_RAW);
        $gender = filter_input(INPUT_POST, "gender", FILTER_UNSAFE_RAW);

        if (checkUserExists($email) == false) {

            add_user($fName, $lastName, $email, $password, $gender, $admin);
            header("Location:?action=show_companies");
        } else {
            header("Location:?action=show_signup&msg=Email already in use");
            exit();
        }
        break;

    case "show_login":
        $title = "Login Page";
        $msg = filter_input(INPUT_GET, "msg", FILTER_UNSAFE_RAW);
        include "../view/login.php";
        break;

    case "do_login":
        $email = filter_input(INPUT_POST, "email", FILTER_UNSAFE_RAW);
        $password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW);
        if (!checkCredentials($email, $password)) {
            header("Location:?action=show_login&msg=sorry credentials do not match");
            exit();
        } else {
            if ($_SESSION['userType'] == 3) {
                header("Location:?action=show_employees");
            } else {
                header("Location:?action=show_companies");
            }
            exit();
            break;
        }

    case "show_companies":
        $title = "show companies";
        if ($_SESSION['userType'] == 1) {
            $companies = getCompanies();
        } else if ($_SESSION['userType'] == 2) {
            $companies = getCompanies2($userId);
        } else if ($_SESSION['userType'] == 3) {
            header("Location:?action=show_employees");
        }
        include "../view/showcompanies.php";
        break;

    case "create_company":
        $title = "Create company";
        include "../view/createcompany.php";
        break;

    case "do_createcompany":
        $companyName = filter_input(INPUT_POST, "companyName", FILTER_UNSAFE_RAW);
        createCompany($companyName);
        header("Location:?action=show_companies");
        break;

    case "show_employees":
        $title = "Employees";
        if ($_SESSION['userType'] == 3) {
            $companyId = compId($_SESSION['userId']);
        } else {
            $companyId = filter_input(INPUT_GET, "companyId", FILTER_UNSAFE_RAW);
            if ($companyId == null) {
                $companyId = filter_input(INPUT_POST, "id", FILTER_UNSAFE_RAW);
            }
        }
        $_SESSION['companyId'] = $companyId;
        $employees = getEmployees($companyId);
        include "../view/employees.php";
        break;

    case "create_employee":
        $title = "create employee";
        include "../view/createmployee.php";
        break;

    case "do_createmployee":
        $employeeName = filter_input(INPUT_POST, "employeeName", FILTER_UNSAFE_RAW);
        createEmployee($_SESSION['companyId'], $employeeName,);
        $compId = $_SESSION['companyId'];
        header("Location:?action=show_employees&companyId=$compId");
        break;

    case "put_time":
        $title = "add time";
        $employeeId = filter_input(INPUT_GET, "employeeId", FILTER_UNSAFE_RAW);
        if ($employeeId == null) {
            $employeeId = filter_input(INPUT_POST, "id", FILTER_UNSAFE_RAW);
        }
        $_SESSION['$employeeId'] = $employeeId;
        include "../view/duration.php";
        break;

    case "insert_time":
        $date = filter_input(INPUT_POST, "date", FILTER_UNSAFE_RAW);
        $hours = filter_input(INPUT_POST, "hours", FILTER_UNSAFE_RAW);
        $minutes = filter_input(INPUT_POST, "minutes", FILTER_UNSAFE_RAW);
        insertTime($_SESSION['$employeeId'], $date, $hours, $minutes);
        $employeeId = $_SESSION['$employeeId'];
        header("Location:?action=put_time&employeeId=$employeeId");
        break;

    case "show_admins":
        $title = "show admins";
        $userType = filter_input(INPUT_GET, "userType", FILTER_UNSAFE_RAW);
        $_SESSION['userType2'] = $userType;
        $admins = getAdmins2($userType);
        include "../view/showadmins.php";
        break;

    case "assign_admin":
        $title = "assign admin";
        $_SESSION['adminId'] = filter_input(INPUT_GET, "adminId", FILTER_UNSAFE_RAW);
        $_SESSION['NuserType'] = filter_input(INPUT_GET, "userType", FILTER_UNSAFE_RAW);
        $comps = getCompanies();
        include "../view/assigncompanies.php";
        break;

    case "hours_worked":
        $title = "Hours worked";
        $hours = getHours($_SESSION['$employeeId']);
        include "../view/hours.php";
        break;

    case "specific_hours":
        $title = "pdf";
        $hours = specificHours($_SESSION['$employeeId']);
        $details= empDetails($_SESSION['$employeeId']);
        //echo $details[0] ." ".$details[1] ;
        
        include "../view/pdf.php";
        break;

    case "log_out":
        $title = "Logout";
        session_destroy();
        header("Location:?action=show_login");
        exit();
        break;

    case "delete_company":
        $title = "delete company";
        $compId1 = filter_input(INPUT_GET, "companyId", FILTER_UNSAFE_RAW);
        deleteCompany3($compId1);
        deleteCompany4($compId1);
        deleteCompany2($compId1);
        deleteCompany($compId1);
        header("Location:?action=show_companies");
        break;

    case "delete_employee":
        $title = "delete_employee";
        $empId1 = filter_input(INPUT_GET, "employeeId", FILTER_UNSAFE_RAW);
        deleteEmployee2($empId1);
        deleteEmployee($empId1);
        $compId2 = $_SESSION['companyId'];
        header("Location:?action=show_employees&companyId=$compId2");
        break;

    case "delete_admin":
        $title = "delete admin";
        $adminId1 = filter_input(INPUT_GET, "adminId", FILTER_UNSAFE_RAW);
        deleteAdmin($adminId1);
        $userType3 = $_SESSION['userType2'];
        header("Location:?action=show_admins&userType=$userType3");
        break;

    default:
        echo "No valid action found";
}

  
