<?php
include("database.php");
if(isset($_POST["btnsubmit"]))
    {   
        $userid = $_POST["id"];
        $userFullname = $_POST["txtfullname"]  ;
        $useremail= $_POST["txtemail"] ;
        $userpasword=$_POST["password"];
        echo  $userid;
        $insertyqry="INSERT INTO userdata(student_id,student_name,Email,pasword)
        VALUES ('$userid','$userFullname','$useremail','$userpasword'); ";

        $result = mysqli_query($db_connection,$insertyqry);
        if($result){
             echo "Record inserted";
        }
        else{
              echo "record failed". mysqli_error($db_connection);
        }

    }