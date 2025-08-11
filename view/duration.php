<style>
    #comps{
       height:500px;
                width: 60vw;
    }
 </style>   
<?php

include 'header.php';
?>

<div id="comps" >
<p id="msg">&nbsp;</p>
<button class="btn btn-dark"><a href="?action=hours_worked" class="button"  >show work hours</a></button>
<button class="btn btn-dark"><a href="?action=specific_hours" class="button"  >report for past 7 days</a></button>
<form action="../controller/index.php" method="post">
    <input type="hidden" name="action" value="insert_time"/><!-- comment -->
    <div >
        <label  >Enter day</label>
        <input class="form-control" type="date" required id="date" name="date" />
        <br><!-- comment -->
        <label>Enter start time</label>
        <input class="form-control" type="time" required id="startTime" name="startTime" onblur="checkTime()"/>
        <br><!-- comment -->
        <label>Enter end time</label>
        <input class="form-control" type="time" required id="endTime" name="endTime" onblur="checkTime()"/>
        <br><!-- comment --> 
        <input class="form-control" type="hidden" required id="hours" name="hours" />
        <input class="form-control" type="hidden" required id="minutes" name="minutes" />
        <br><!-- comment -->


    </div>
    <input type="submit" value="add" id="button"/>

</form>
</div>
<script>
    document.getElementById("button").disabled = true;
    function checkTime() {
        var start = document.getElementById("startTime").value;
        var end = document.getElementById("endTime").value;
        // var duration = document.getElementById("duration").value;
        var msg = document.getElementById("msg").value;

        if (end <= start) {
            document.querySelector("#msg").innerHTML = "invalid duration";
            document.getElementById("button").disabled = true;
        } else {

            const startArray = start.split(":");
            const endArray = end.split(":");
            // document.querySelector("#msg").innerHTML=parseInt(parseInt(((parseInt(endArray[0])*60)+parseInt(endArray[1]))-((parseInt(startArray[0])*60)+parseInt(startArray[1])))/60) + "yea" +  ((parseInt(((parseInt(endArray[0])*60)+parseInt(endArray[1]))-((parseInt(startArray[0])*60)+parseInt(startArray[1])))/60 - parseInt(parseInt(((parseInt(endArray[0])*60)+parseInt(endArray[1]))-((parseInt(startArray[0])*60)+parseInt(startArray[1])))/60))*60);
            if (parseInt(startArray[1]) > parseInt(endArray[1])) {
                document.getElementById("hours").value = parseInt(parseInt(((parseInt(endArray[0]) * 60) + parseInt(endArray[1])) - ((parseInt(startArray[0]) * 60) + parseInt(startArray[1]))) / 60);
                document.getElementById("minutes").value = (60 - parseInt(parseInt(startArray[1]) - parseInt(endArray[1])));
            } else if (parseInt(startArray[1]) < parseInt(endArray[1])) {
                document.getElementById("hours").value = parseInt(parseInt(((parseInt(endArray[0]) * 60) + parseInt(endArray[1])) - ((parseInt(startArray[0]) * 60) + parseInt(startArray[1]))) / 60);
                document.getElementById("minutes").value = (parseInt(endArray[1]) - parseInt(startArray[1]));
            } else {
                document.getElementById("hours").value = parseInt(parseInt(((parseInt(endArray[0]) * 60) + parseInt(endArray[1])) - ((parseInt(startArray[0]) * 60) + parseInt(startArray[1]))) / 60);
                document.getElementById("minutes").value = "00";
            }
            document.getElementById("button").disabled = false;
            document.querySelector("#msg").innerHTML = " ";
        }

    }
</script>

<?php

include 'footer.php';
?>
