       <?php
       
       if($_SERVER['HTTP_HOST'] == "localhost"){
       // loocalhost
       $dsn = "mysql:host=localhost;dbname=workhours";
       $username = "root";
       $password = "";
       }
       else{
         //online
        $hostname="mysql06host.comp.dkit.ie";
        $dbname= "D00243400";
        $username = "D00243400";
        $password = "Dh17CZtF";
           
        $dsn = "mysql:host=" . $hostname . ";dbname=" . $dbname;
       }
       
       try{
           $db = new PDO($dsn, $username, $password);
           //set up error reporting on server
           $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, FALSE);
           $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
           error_reporting(E_ALL);
         
       } catch (PDOException $ex) {
         //ECHO "Connection Failure Error is " . $ex->getMesssage();
         //redirect to an error page passing the error message
           header("Location:../view/error.php?msg=" . $ex->getMessage());
       }
        ?>

  
