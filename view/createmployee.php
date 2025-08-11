<style>
    #comps{
       height:500px;
                width: 60vw;
    }
 </style> 
          <?php
        include 'header.php';
         ?>
    </head>
    <body>
        <form action="../controller/index.php" method="post">
                <input type="hidden" name="action" value="do_createmployee"/><!-- comment -->
                <div >
                    <label  >Enter Employee Name</label>
                    <input class="form-control" required id="employeeName" name="employeeName" />
                    <br><!-- comment -->
                
                    
                </div>
                    <input type="submit" value="create" id="button"/>
                   
                     </form>
    </body>
     <?php
        include 'footer.php';
         ?>
</html>
