<?php

            $servername = "localhost";
            $username = "u913997673_vishnu";
            $password = "Ko%a/2klklcoj]@o";
            $dbname = "u913997673_vishnu";


            $conn = new mysqli($servername,$username,$password,$dbname);

            if($conn->connect_error){
                die("connection failed:".$conn->connect_error);
            }
?>