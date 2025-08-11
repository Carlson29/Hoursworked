<style>
    #comps{
     /* padding-left:5%;
                padding-right:60%;*/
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
    
     #suggest{
        padding-left: 15vw;
        margin-top: 2vw;
     }
     #search{
        width:20vw;
          border-radius:2vw
     }
         
     a{
        width:20vw;
    }
     #comps3{
        width:5vw;
            height:2vw;
            margin-bottom: 0.5vw;
            border-radius: 2vw;
            font-size:0.5vw;
            text-align: center;
    }
    
    #contain{
        background-color: gray;
    }
    
</style>

<?php
        include 'header.php';
         ?>



        <script type="text/javascript">

            $(document).ready(function () {
                var suggestions = [];
                var id = [];
                $("#search").autocomplete({
                    source: function (data, cb) {
                        let x = $("#userType").val();
                        let y = $("#userId").val();

                        $.ajax({
                            url: "../model/suggestion.php",
                            method: 'GET',
                            data: {"name": data.term, "userType": x, "userId": y},
                            success: function (res) {

                                var r = JSON.parse(res);
                                cb(r);
                                $.each(r, function (i, val) {
                                    suggestions.push(val);
                                    id.push(i);
                                });

                            }
                        });
                    },
                    select: function (e, ui) {
                        $("#search").val(ui.item.value);
                        var name = ui.item.value;
                        for (var q = 0; q < suggestions.length; q++) {
                            if (suggestions[q] == name) {
                                $("#id").val(id[q]);
                                break;
                            }
                        }

                    },
                });
            });
        </script>
        
  
         <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Menu</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
       <?php
        if ($_SESSION['userType'] == 2) {
            echo " <li class='nav-item'> <a  class='nav-link'  href='?action=show_admins&userType=3' >show client admins</a> </li>";
        } else if ($_SESSION['userType'] == 1) {
            echo " <li class='nav-item'> <a  class='nav-link'  href='?action=show_admins&userType=2' >show subordinate admins</a></li>";
            echo " <li class='nav-item'> <a  class='nav-link'  href='?action=show_admins&userType=3' >show client admins</a></li>";
        }
        ?> 
      <li class="nav-item">
        <a class="nav-link" href="?action=create_company">Create company</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="?action=show_signup">Create admin</a>
      </li>
    </ul>
  </div>
</nav>  
        <br>
        <div id="try">

        </div>  
        <div>
            <form  action="../controller/index.php" method="post">
                <input type="hidden" name="action" value="show_employees"  />
                 <div id="suggest">
                <label id="toLabel">search company</label>

                <input  id="search" type="text"  onblur="checkid()" name="search">
                 
                <button type="submit" id="send">OPEN</button>
                </div>

                <input id="id" name="id" type="hidden">

                <input id="userType" type="hidden" value="<?php echo $_SESSION['userType'] ?>" ><!-- comment -->

                <input id="userId" type="hidden" value="<?php echo $_SESSION['userId'] ?> ">

            </form>
        </div>
        
        <div id="comps" class="container">
            <?php
            foreach ($companies as $company) {
                echo "<div id=contain class=container><button type=button id=comps2 class='btn btn-outline-secondary'><a id=comps2 class='link-primary' role='button' href='?action=show_employees&companyId=" . $company['companyId'] . "'>" . $company['companyName'] . "</a></button>  <button class='btn btn-danger'> <a href='?action=delete_company&companyId=" . $company['companyId'] . "'> delete</a></button></div><br>";
            }
            ?>
        </div>   
                
    <script>

        document.getElementById("send").disabled = true;

        function checkid() {
            var id = document.getElementById("id").value;
            var search = document.getElementById("search").value;

            if (search == "") {
                document.getElementById("id").value = "";
                document.getElementById("send").disabled = true;
            } else {
                if (id != "") {
                    document.getElementById("send").disabled = false;
                }
            }
        }

    </script>     
<?php
        include 'footer.php';
         ?>

