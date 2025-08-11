
        <style>
            body{
                /*max-width: 1900px;
                text-align: center;
                padding-left:8%;
                padding-right:5%;*/
                background-color:skyblue;
            }
            form{
                background-color:white;
            }
            #section1{
               /* padding-left:1%;
                padding-right:60%;*/
            }

            input {
                /*width: 100%;*/
                padding: 12px 20px;
                margin: 8px 0;
                display: inline-block;
                border: 1px solid #ccc;
                border-radius: 10px;
                box-sizing: border-box;
            }
        </style>
        <?php
        include 'header.php';
        ?>
    
        <form  action="../controller/index.php" method="post">
            <input type="hidden" name="action" value="do_signup"  />
            <p id="msg"><?php echo $msg ?> </p>
            <div id="section1">
                <label>Enter email</label>
                <br>
                <input type="email" required id="email" name="email"  onblur="checkemail()"/>
                <br><!-- comment -->
                <label for="exampleInputPassword1" class="form-label"> Enter password </label>
                <input class="form-control" type="password" required id="password" name="password"  onblur="checkpassword()" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required>
                <br>
                <lable>Enter Name</lable> 
                <br>
                <input type="text" required id="fName" name="fName"/>
                <br><!-- comment -->
                <label>Last Name </label><!-- comment -->
                <br>
                <input type="text" required id="lastName" name="lastName"/>
                <br><!-- comment -->
                <br><!-- comment -->
                <fieldset><!-- comment -->
                    <legend id="type"> Admin <legend><!-- comment -->
                            <?php
                            if ($_SESSION['userType'] == 1) {
                                echo "<input id='seniorAdmin' type='checkbox' name='admin' value='1'/> Senior Admin
                        <input id='subordinateAdmin' type='checkbox' name='admin'  value='2'/>Subordinate Admin";
                            }
                            ?>    
                            <input id="clientAdmin" type="checkbox" name="admin"  value="3"/>client Admin
                            </fieldset><!-- comment -->
                            <fieldset required id="s" ><!-- comment -->
                                <legend id="gender" class="form-check-label"  required id="s"> Gender <legend><!-- comment -->
                                        <input class="form-check-input" id="male" type="checkbox" name="gender" value="M" /> Male
                                        <input class="form-check-input" id="female" type="checkbox" name="gender"  value="F"/>Female
                                        </fieldset><!-- comment -->

                                        <input type="submit" value="Register" id="button" class="btn btn-primary"/>
                                        </div>
                                        </form>
                                      
                                        
                                        <script>
    const element = document.getElementById("msg")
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
                                     
