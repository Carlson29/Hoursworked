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
    
     #suggest{
        padding-left: 300px;
        margin-top: 5px;
     }
    #search{
        width:20vw;
          border-radius:2vw
     }
         
     a{
        width:20vw;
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
                let x = $("#companyId").val();

                $.ajax({
                    url: "../model/suggestion2.php",
                    method: 'GET',
                    data: {"name": data.term, "companyId": x},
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


<div>
    <button class="btn btn-dark"><a href="?action=create_employee" class="button"  >create employee</a></button>
    <form  action="../controller/index.php" method="post">
        <input type="hidden" name="action" value="put_time"  />
        <div id="suggest">
        <label id="toLabel">search Employee</label>

        <input id="search" type="text" onblur="checkid()">
        <button type="submit" id="send">OPEN</button>
</div>
        <input id="id" type="hidden" name="id" >

        <input id="userType" type="hidden" value="<?php echo $_SESSION['userType'] ?>" ><!-- comment -->


        <input id="companyId" type="hidden" value="<?php echo $_SESSION['companyId'] ?>">

    </form>
</div>

<br>
<div id="comps">
<?php
foreach ($employees as $employee) {
    echo "<div id=contain class=container><button id=comps2 class='btn btn-outline-secondary'><a href='?action=put_time&employeeId=" . $employee['employeeId'] . "'>" . $employee['employeeName'] . "</a></button>  <button class='btn btn-danger'> <a href='?action=delete_employee&employeeId=" . $employee['employeeId'] . "'> delete</a></button></div>";
    echo "<br>";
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
