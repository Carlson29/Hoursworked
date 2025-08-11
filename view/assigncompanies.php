<style>
    #comp{
     /* padding-left:5%;
                padding-right:60%;*/
                height:50vw;
                width: 65vw;
    }
    </style>
           <?php
        include 'header.php';
         ?>
    
    
    <body onload="checkcomps()" >
        <div id="output">

        </div>
        <div id="comp">
            <form  action="../controller/index.php" method="post">
                <input type="hidden" name="action" value="do_signup"  />
                <fieldset><!-- comment -->
                    <legend id="type"> Assign companies <legend><!-- comment -->
                            <?php
                            include '../model/admin_db2.php';
                            if ($_SESSION['NuserType'] == 2) {
                                $count = 0;
                                foreach ($comps as $comp) {

                                    if (isPresent1($_SESSION['adminId'], $comp[0]) == true) {

                                        echo "<input class='form-check-input'  id='comp" . $count . "'type='checkbox' name='comp' value='1," . $comp[0] . "'checked><label for='comp" . $count . "'>" . $comp[1] . "</label><br>";
                                    } else {
                                        echo "<input  class='form-check-input'  id='comp" . $count . "'type='checkbox' name='comp' value='2," . $comp[0] . "'><label for='comp" . $count . "'>" . $comp[1] . "</label><br>";
                                    }
                                    ++$count;
                                }
                            } else {
                                $count = 0;
                                foreach ($comps as $comp) {

                                    if (isPresent2($_SESSION['adminId'], $comp[0]) == true) {

                                        echo "<input class='form-check-input' id='comp" . $count . "'type='checkbox' name='comp' value='1," . $comp[0] . "'checked><label for='comp" . $count . "'>" . $comp[1] . "</label><br>";
                                    } else {
                                        echo "<input class='form-check-input' id='comp" . $count . "'type='checkbox' name='comp' value='2," . $comp[0] . "'><label for='comp" . $count . "'>" . $comp[1] . "</label><br>";
                                    }

                                   ++$count;
                                }
                            }
                            ?>
                            </fieldset><!-- comment -->
                            </form> 
                            <button class="btn btn-dark"><a  class="button" onclick="assigncomps()"  >add companies</a></button>
                            </div>


                            </body>
                             
                            <script>

                                function checkcomps() {

                                    var comps = <?php echo $count; ?>;
                                    localStorage.clear();
                                    for (var i = 0; i < comps; i++) {

                                        const val = document.getElementById("comp" + i).value;
                                        const state = val.split(",");
                                        if (state [0] == 1) {
                                            document.getElementById("comp" + i).checked = true;
                                        }
                                    }
                                }

                                function assigncomps() {
                                    var addComps;
                                    var l = 0;
                                    var comps = <?php echo $count; ?>;
                                    var id = <?php echo $_SESSION['adminId']; ?>;
                                    var userType = <?php echo $_SESSION['NuserType']; ?>;
                                    for (var i = 0; i < comps; i++) {
                                        if (document.getElementById("comp" + i).checked == true) {
                                            const val = document.getElementById("comp" + i).value;
                                            const state = val.split(",");
                                            addComps = [id, state[1]];
                                            localStorage.setItem(l, JSON.stringify(addComps));
                                            l++;
                                        }
                                    }

                                    

                                    var q = 0;
                                    var compId = [];
                                    var adminId = [];
                                    for (var j = 1, len = localStorage.length + 1; j < len; j++) {
                                        var ls = JSON.parse(localStorage.getItem(q));
                                        if (ls !== null) {
                                            adminId [q] = ls[0];
                                            compId [q] = ls[1];


                                            q++;

                                        }
                                    }

                                    $.ajax({
                                        url: "../model/suggestion3.php",
                                        method: 'post',
                                        data: {"adminId": adminId, "compId": compId, "userType": userType, "id":id, "local":localStorage.length },
                                        
                                        success: function (data) {
                                            //  let res = JSON.parse(data);
                                            $("#output").html(data);

                                        },
                                        error: function () {
                                            $("#output").html("Error with ajax");
                                        }
                                    });



                                }

                            </script>
                             <?php
        include 'footer.php';
         ?>
                            
