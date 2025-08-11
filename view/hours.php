<style>
    #comps{
       height:500px;
                width: 60vw;
    }
 </style> 

          <?php
        include 'header.php';
         ?>
     <div id="comps">
         <table class="table"><tr><th scope="col">Date</th><th scope="col">Duration</th></tr>
            <tbody>
        <?php
        
         foreach ($hours as $hour) {
           echo "<tr scope='row'><td>" . $hour[1] . "</td><td>" .$hour[2]. "Hrs" . $hour[3]. "Min" . "</td></tr>";  
         }
        ?>
                 </tbody>
            </table>
     </div>
     <?php
        include 'footer.php';
         ?>

