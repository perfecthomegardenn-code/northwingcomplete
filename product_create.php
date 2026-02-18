<?php
include "inc.header.php";
$ProductName = $SupplierID  = $CategoryID  = $Unit = $Price = $Photo = '';
$ProductNameErr = $SupplierIDErr = $CategoryIDErr  ='';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['CreateproductBtn'])) {

    // prx($_POST);

    if (empty($_POST['ProductName'])) {
        $ProductNameErr = "Product Name is required!";
    } else {
        $ProductName = $_POST['ProductName'];
    }
    
    if(empty($_POST['SupplierID']) || $_POST['SupplierID'] == 0) {
        $SupplierIDErr = "Supplier is Required";
    }else {
        $SupplierID = test_input($_POST['SupplierID']);
    }

    if(empty($_POST['CategoryID']) || $_POST['CategoryID'] == 0) {
        $CategoryIDErr = "Select a Category";
    }else {
        $CategoryID = test_input($_POST['CategoryID']);
    }
    $Unit = test_input($_POST['Unit']);
    $Price = test_input($_POST['Price']);
    $Photo = test_input($_POST['Photo']);


    if (empty($ProductNameErr)) {

        $sql_query = "INSERT INTO products (ProductName,SupplierID,CategoryID,Unit,Price,Photo) VALUES ('$ProductName','$SupplierID','$CategoryID','$Unit','$Price','$Photo')";

        if (mysqli_query($conn, $sql_query)) {
            header("Location:products.php");
            exit();
        }
    }
}
$sql_suppliers = "SELECT * FROM suppliers";
$suppliers = mysqli_query($conn, $sql_suppliers);

$sql_categories = "SELECT * FROM categories";
$categories = mysqli_query($conn, $sql_categories);
?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Add New Product</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <li class="breadcrumb-item active">Add New Product</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Product Details</h5>

                        <!-- product Form -->
                        <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                            <div class="row mb-3">
                                <label for="productName" class="col-sm-2 col-form-label"><strong>Product Name</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="productName" name="ProductName" value="<?php echo $ProductName; ?>">
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger">* <?php echo $ProductNameErr; ?></span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="supplierID" class="col-sm-2 col-form-label"><strong>Select Supplier</strong></label>
                                <div class="col-sm-6">
                                    <select class="form-select" aria-label="Default select example" name="SupplierID" id="supplierID">
                                        <option value="0" <?php if($SupplierID == 0 || $SupplierID == ""){echo "selected";}?>>Select Supplier</option>
                                        <?php
                                        while($supplier = mysqli_fetch_assoc($suppliers)) {
                                        ?>
                                        <option value="<?php echo $supplier['SupplierID']?>" <?php if($SupplierID == $supplier['SupplierID']){echo "selected";}?>><?php echo $supplier['SupplierName']?></option>
                                        <?php
                                        }
                                        ?>                                        
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger">* <?php echo $SupplierIDErr; ?></span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="categoryID" class="col-sm-2 col-form-label"><strong>Select Category</strong></label>
                                <div class="col-sm-6">
                                    <select class="form-select" aria-label="Default select example" name="CategoryID" id="categoryID">
                                        <option value="0" <?php if($CategoryID == 0 || $CategoryID == ""){echo "selected";}?>>Select Category</option>
                                        <?php
                                        while($category = mysqli_fetch_assoc($categories)) {
                                        ?>
                                        <option value="<?php echo $category['CategoryID']?>"<?php if($CategoryID == $category['CategoryID']){echo "selected";}?>><?php echo $category['CategoryName']?></option>
                                        <?php
                                        }
                                        ?>                                        
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger">* <?php echo $CategoryIDErr; ?></span>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <label for="unit" class="col-sm-2 col-form-label"><strong>Unit</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="unit" name="Unit" value="<?php echo $Unit; ?>">
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger"></span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="price" class="col-sm-2 col-form-label"><strong>Price</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="price" name="Price" value="<?php echo $Price; ?>">
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger"></span>
                                </div>
                            </div>                            

                            <div class="row mb-3">
                                <label for="photoToUpload" class="col-sm-2 col-form-label"><strong>Upload Photo</strong></label>
                                <div class="col-sm-6">
                                    <input class="form-control" type="file" id="photoToUpload" name="PhotoToUpload">
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label"><strong>Action</strong></label>
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary" name="CreateproductBtn">Create</button>
                                </div>
                            </div>

                        </form><!-- End product Form -->

                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- End #main -->
<?php
include "inc.footer.php";
?>