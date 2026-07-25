<?php
include("connection.php");
try {

if(isset($_POST["prodbtn"])) {

    $prodName = $_POST["prodName"];
    $prodPrice = $_POST["prodPrice"];
    $prodDesc = $_POST["prodDesc"];
    $prodReviews = $_POST["prodReviews"];

 $insertQuery = "INSERT INTO `products`(`prod_Name`, `prod_Price`, `prod_Desc`, `prod_reviews`) 
    VALUES ('$prodName','$prodPrice','$prodDesc', '$prodReviews')";
       $result = mysqli_query($db, $insertQuery);

    if($result){
        echo "product inserted successfully!";
    }
    else{
        echo "product is not inserted";
    }


}

  }
  catch (\Throwable $th) {
      echo $th->getMessage();
}
?>







<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>products FORM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1 class="text-center">ADD PRODUCTS</h1>
    <div class="container">
<form class="row g-3" method="POST">
  <div class="col-md-12">
    <label for="inputEmail4"
     class="form-label">product Name</label>
    <input type="text" class="form-control" id="inputEmail4" name="prodName">
  </div>
    <div class="col-md-12">
    <label for="inputEmail4"
     class="form-label">product price</label>
    <input type="text" class="form-control" id="inputEmail4" name="prodPrice">
  </div>
      <div class="col-md-12">
    <label for="inputEmail4"
     class="form-label">product description</label>
    <input type="text" class="form-control" id="inputEmail4" name="prodDesc">
  </div>
      <div class="col-md-12">
    <label for="inputEmail4"
     class="form-label">product reviews</label>
    <input type="text" class="form-control" id="inputEmail4" name="prodReviews">
  </div>
     <div class="col-md-12">
    <button type="submit" class="btn btn-primary"
      name="prodbtn">Add product
    </button>
  </div>
  
</form>
<a href="viewproducts.php">Go to Products Page</a>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>