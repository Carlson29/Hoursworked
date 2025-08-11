 <style>
   #comps{
       height:50vw;
                width: 65vw;
    }
    
    #comps2{
        width:25vw;
            height:4vw;
            margin-bottom: 0.5vw;
            border-radius: 10vw;
            font-size:1.5vw;
            text-align: center;
    }
    
    #contain{
        background-color: gray;
    }
    
</style>
          <?php
        include 'header.php';
         ?>
<div id="comps">
        <?php
        foreach ($admins as $admin){
            if($_SESSION['userType']==2){
            if($admin['userType']==3 && $_SESSION['userId']!=$admin[0] ){
            echo"<div id=contain class=container><button id=comps2><a href='?action=assign_admin&adminId=". $admin[0] ."&userType=".$admin[5]."'>".$admin[1] ." " . $admin[2] . "</a></button><button class='btn btn-danger'> <a href='?action=delete_admin&adminId=" . $admin[0] . "'> delete</a></button></div>";
            }
            }
            else {
               if($_SESSION['userId']!=$admin[0] || $admin['userType']!=1 ){
            echo"<div id=contain class=container><button id=comps2><a href='?action=assign_admin&adminId=". $admin[0] ."&userType=".$admin[5]. "'>".$admin[1] ." " . $admin[2] . "</a></button> <button class='btn btn-danger'> <a href='?action=delete_admin&adminId=" . $admin[0]. "'> delete</a></button></div>";
            } 
            }
            
            }
        ?>
    </div>
   
     <?php
        include 'footer.php';
         ?>
