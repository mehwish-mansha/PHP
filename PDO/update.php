<?php

include("connection.php");

if(isset($_GET["upId"])) {

    $upId = $_GET["upId"];

    try {
        $selectQuery = "SELECT * FROM products WHERE prod_id = :upId";
        $selectPrepare = $connection->prepare($selectQuery);
        $selectPrepare->bindParam(":upId", $upId, PDO::PARAM_INT);
        $selectPrepare->execute();

        $product = $selectPrepare->fetch(PDO::FETCH_ASSOC);


    } catch(Throwable $th) {
        echo $th->getMessage();
    }

}


// Update product
if(isset($_POST["updateBtn"])) {

    try {

        $prodName = $_POST["prodName"];
        $prodPrice = $_POST["prodPrice"];
        $prodDesc = $_POST["prodDesc"];
        $prodReviews = $_POST["prodReviews"];


        $updateQuery = "UPDATE products SET 
        prod_name = :prodName,
        prod_price = :prodPrice,
        prod_desc = :prodDesc,
        prod_reviews = :prodReviews
        WHERE prod_id = :upId";


        $updatePrepare = $connection->prepare($updateQuery);

        $updatePrepare->bindParam(":prodName", $prodName);
        $updatePrepare->bindParam(":prodPrice", $prodPrice);
        $updatePrepare->bindParam(":prodDesc", $prodDesc);
        $updatePrepare->bindParam(":prodReviews", $prodReviews);
        $updatePrepare->bindParam(":upId", $upId, PDO::PARAM_INT);


        if($updatePrepare->execute()) {

            echo "<script>
            alert('Product Updated Successfully!');
            location.href='read.php';
            </script>";

        }


    } catch(Throwable $th) {

        echo $th->getMessage();

    }

}

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>


<h1 class="text-center mt-4">UPDATE PRODUCT</h1>


<div class="container">

<form method="POST">


    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input 
        type="text" 
        name="prodName" 
        class="form-control"
        value="<?= htmlspecialchars($product['prod_name']) ?>"
        required>
    </div>


    <div class="mb-3">
        <label class="form-label">Product Price</label>
        <input 
        type="number" 
        name="prodPrice" 
        class="form-control"
        value="<?= htmlspecialchars($product['prod_price']) ?>"
        required>
    </div>


    <div class="mb-3">
        <label class="form-label">Product Description</label>
        <textarea 
        name="prodDesc" 
        class="form-control"
        required><?= htmlspecialchars($product['prod_desc']) ?></textarea>
    </div>


    <div class="mb-3">
        <label class="form-label">Product Reviews</label>
        <textarea 
        name="prodReviews" 
        class="form-control"
        required><?= htmlspecialchars($product['prod_reviews']) ?></textarea>
    </div>


    <button name="updateBtn" class="btn btn-warning">
        Update Product
    </button>


    <a href="read.php" class="btn btn-secondary">
        Back
    </a>


</form>

</div>


</body>
</html>