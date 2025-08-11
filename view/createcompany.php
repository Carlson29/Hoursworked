<style>
    #comps{
       height:50vw;
                width: 65vw;
    }
 </style> 
          <?php
        include 'header.php';
         ?>
   <div id="comps">
       <form action="../controller/index.php" method="post">
                <input type="hidden" name="action" value="do_createcompany"/><!-- comment -->
                <div >
                    <label  >Enter company Name</label>
                    <input class="form-control" required id="companyName" name="companyName" />
                    <br><!-- comment -->
                
                    
                </div>
                    <input type="submit" value="create" id="button" class="btn btn-dark"/>
                   
                     </form>
 </div>
     <?php
        include 'footer.php';
         ?>

