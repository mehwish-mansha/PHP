<?php

include("connection.php");

try {
    $viewQuery = "SELECT * FROM `products`";
    $viewQueryPrepare = $connection->prepare($viewQuery);
    $viewQueryPrepare->execute();
    $productData = $viewQueryPrepare->fetchAll(PDO::FETCH_ASSOC);

    // echo "<pre>";
    // print_r($productData);
    // echo "</pre>";

    if ($productData) {
        // echo "Product Updated Successfully!";
    } else {
        // echo "Product is not Updated";
    };

} catch (\Throwable $th) {
    throw $th;
}

if (isset($_GET["delId"])) {


    try {
        $delId = $_GET["delId"];

        $deleteQuery = "DELETE FROM `products` WHERE `prod_id` = :delId";
        $deleteQueryPrepare = $connection->prepare($deleteQuery);
        $deleteQueryPrepare->bindParam(":delId", $delId, PDO::PARAM_INT);

        if ($deleteQueryPrepare->execute()) {
            //    echo "Product Deleted Successfully";
            echo "<script>location.href='read.php'</script>";
        } else {
            "Product could not be Deleted";
        }
    } catch (\Throwable $th) {
        throw $th;
    }
}


?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" integrity="sha512-ApSLB1Pd3/bZN8fWB/RG9YhN/7bd9Hkf3AGaE2mPfebjrxagjuBtx2GcgdqIlJkUzwylBo61r9Xa9NmgBI0swA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <h1 class="text-center">ALL PRODUCTS!</h1>
    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Product Id</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Product Price</th>
                    <th scope="col">Product Description</th>
                    <th scope="col">Product Reviews</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productData as $value) { ?>
                    <tr>
                        <th scope="row"><?php echo $value["prod_id"] ?></th>
                        <td><?php echo $value["prod_name"] ?></td>
                        <td><?php echo $value["prod_price"] ?></td>
                        <!-- '='  can be used instead of php echo to avoid writing acho-->
                        <td><?= $value["prod_desc"] ?></td>
                        <td><?= $value["prod_reviews"] ?></td>
                        <td><a href="read.php?delId=<?= $value["prod_id"] ?>" class="btn btn-danger"> <i class="fa-solid fa-trash"></i> </a>
                            <a href="update.php?upId=<?= $value["prod_id"] ?>" class="btn btn-warning"> <i class="fa-solid fa-pen-to-square"></i> </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <div class="container text-center">
            <a href="create.php" class="btn btn-secondary">GO TO CREATE PAGE</a>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>