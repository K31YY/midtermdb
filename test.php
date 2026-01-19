<?php
include 'functions.php';

$fields = array('name', 'category', 'description', 'qty', 'price', 'status');
$values = array('Tea', 'Drinks', 'This is a test product.', 5, 3, 'Active');

// creating an instance/object of class Functions
$func = new functions();

// calling the method insert_data() of class Functions
$test = $func->update_data('tblproduct', $fields, $values, 'product_id', 1);
echo $test ? "Data updated successfully." : "Data update failed.";