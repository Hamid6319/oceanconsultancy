<?php
 session_start();
 unset($_SESSION["username"]); 
 header("Location: ../AdminLogin.php");
 ?>