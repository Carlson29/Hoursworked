<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php echo $title ;?></title>
      

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
        <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
        <style>
            #start{
                background-color:skyblue;
                border: 4px solid #ffffff;
                margin-top:1vw;
            }
            #details{
                padding-left: 80vw;
            }
        </style>

    </head>
    <body>
        <div class="container-fluid" id="start"> 
            <div id="details"> <?php
           if (isset($_SESSION['userId'])) {
            echo "<button class='btn btn-dark'><a href='?action=log_out' class='button'  >log out</a></button>  <button class='btn btn-dark'><a href='?action=show_companies' class='button'  >Home</a></button>"; }?>
            </div> 
        </div>
        <div class="container">
           
       
      
       
   