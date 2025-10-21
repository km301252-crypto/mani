<?php
session_start();
session_destroy();
header( 'Location: http://localhost:8070/bnk/exams/index.php' ) ;
?>

