 <?php
        include 'header.php';
         ?>
       <form action="../controller/index.php" method="post">
                <input type="hidden" name="action" value="do_login"/><!-- comment -->
                <div >
                    <p id="msg"><?php echo $msg ;?></p>
                    <label for="exampleInputEmail1" class="form-label" >Enter email</label>
                    <input aria-describedby="emailHelp" class="form-control" type="email" required id="email" name="email" />
                    <br><!-- comment -->
                
                    <label  for="exampleInputPassword1" class="form-label"> Enter password </label>
                    <input class="form-control" type="password" required id="password" name="password"  />
                    <br>
                </div>
                    <input type="submit" value="login" id="button"/>
                   
                     </form>
<script>
    const element = document.getElementById("msg");
setInterval( function myFunction() {
  var x = document.getElementById("msg");
  if (x.style.display === "none") {
   /* x.style.display = "block";*/
  } else {
    x.style.display = "none";
  }
}, 5000);
   
    </script>
    <?php
        include 'footer.php';
         ?>
