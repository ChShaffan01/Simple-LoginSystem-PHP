<?php


 $db_username ="shaffan";
 $db_email = "choudharyshaffan@gmail.com";
 $db_password = "shaffan2327";

 $name=$_POST['username'];
 $email=$_POST['email'];
 $password=$_POST['password'];

if ($db_username == $name  && $db_email == $email && $db_password == $password) {
    echo "<h1> Wellcome Back</h1><br><h2>" .$db_username. " </h2><p> Now you have a home";
}else{
    echo "plz type coorect information";
}




?>