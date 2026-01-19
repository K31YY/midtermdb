<?php
include '../functions.php';
$respone = array("success" => 0, "error" => 0);
if (isset($_POST['name_new'])) {
    $name = $_POST['name_new'];
    $category = $_POST['category_new'];
    $desc = $_POST['desc_new'];
    $qty = $_POST['qty_new'];
    $price = $_POST['price_new'];
    $status = $_POST['status_new'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_name = basename($image);
        $path = "images/" . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
            $fields = array("name", "category", "description", "qty", "price", "image", "status");
            $values = array($name, $category, $desc, $qty, $price, $image_name, $status);
        } else {
            $respone['error'] = 2;
            $respone["msg_error"] = "Image upload failed!";
            // echo json_encode($respone);
        }
    } else {
        $fields = array("name", "category", "description", "qty", "price", "status");
        $values = array($name, $category, $desc, $qty, $price, $status);
    }

    // creating an instance/object of class functions
    $func = new functions();
    $insert = $func->insert_data('tblproduct', $fields, $values);
    if ($insert == true) {
        $respone['success'] = 1;
        $respone["msg_success"] = "Product added successfully!";
    } else {
        $respone['error'] = 3;
        $respone["msg_error"] = "Failed to add product!";
    }
} else {
    $respone['error'] = 1;
    $respone["msg_error"] = "Access Denied!";
}
echo json_encode($respone);
