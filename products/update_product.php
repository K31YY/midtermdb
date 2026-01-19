<?php
include '../functions.php';

$result = array("sussess" => 0, "error" => 0);
if (isset($_POST['id_update']) && isset($_POST['name_update'])) {
    $id = $_POST['id_update'];
    $name = $_POST['name_update'];
    $category = $_POST['category_update'];
    $desc = $_POST['desc_update'];
    $qty = $_POST['qty_update'];
    $price = $_POST['price_update'];
    $status = $_POST['status_update'];

    // creating an instance of functions class
    $func = new functions();
    // calling the method update_data() of class functions
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_name = basename($image);
        $path = "images/" . $image_name;
        $row = $func->show_data_byId('tblproduct', 'product_id', $id);
        $old_image = $row['image'];
        if (move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
            $fields = array("name", "category", "description", "qty", "price", "status", "image");
            $values = array($name, $category, $desc, $qty, $price, $status, $image_name);
            $update = $func->update_data("tblproduct", $fields, $values, "product_id", $id);
            if ($update == true) {
                if ($old_image != "cate_default.png" && file_exists("images/" . $old_image)) {
                    unlink("images/" . $old_image);
                }
                $result['success'] = 1;
                $result["msg_success"] = "Product updated.";
            } else {
                $result['error'] = 3;
                $result["msg_error"] = "Failed to update product.";
            }
        } else {
            $result['error'] = 2;
            $result["msg_error"] = "Failed to upload image.";
        }
    } else {
        $fields = array("name", "category", "description", "qty", "price", "status");
        $values = array($name, $category, $desc, $qty, $price, $status);
        $update = $func->update_data("tblproduct", $fields, $values, "product_id", $id);
        if ($update == true) {
            $result['success'] = 1;
            $result["msg_success"] = "Product has been updated.";
        } else {
            $result['error'] = 3;
            $result["msg_error"] = "Failed to update product.";
        }
    }
} else {
    $result['error'] = 1;
    $result["msg_error"] = "Access denied!";
}
echo json_encode($result);
