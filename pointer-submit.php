<?php
session_start();
$_SESSION['msg']="Feedback submitted successfully";
header("location: index.php");