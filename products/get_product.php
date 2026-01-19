<?php
include '../functions.php';

// creating an instance of functions class
$func = new functions();

// calling the method show_data() of class functions
$data = $func->show_data("tblproduct");
echo json_encode($data);
