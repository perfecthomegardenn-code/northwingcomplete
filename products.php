
<?php 
include "inc.header.php"; 

$sql = "SELECT * FROM products 
LEFT JOIN suppliers ON products.SupplierID = suppliers.SupplierID
LEFT JOIN categories ON products.CategoryID = categories.CategoryID";
$result = mysqli_query($conn,$sql);
?>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Products</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Products</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Products</h5>
                        
                        <a href="product_create.php" type="button" class="btn btn-primary">+Add Product</a>

                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                             <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">ProductID</th>
                                    <th scope="col">ProductName</th>
                                    <th scope="col">SupplierID </th>
                                    <th scope="col">SupplierName </th>
                                    <th scope="col">CategoryID </th>
                                    <th scope="col">CategoryName </th>
                                    <th scope="col">Unit</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Photo</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $srno = 1;
                                while($row = mysqli_fetch_assoc($result)) {
                                ?>
                                <tr>
                                    <th scope="row"><?php echo $srno;?></th>
                                    <td><?php echo $row['ProductID'];?></td>
                                    <td><?php echo $row['ProductName'];?></td>
                                    <td><?php echo $row['SupplierID'];?></td>
                                    <td><?php echo $row['SupplierName'];?></td>
                                    <td><?php echo $row['CategoryID'];?></td>
                                    <td><?php echo $row['CategoryName'];?></td>
                                    <td><?php echo $row['Unit'];?></td>
                                    <td><?php echo $row['Price'];?></td>
                                    <td><?php echo $row['Photo'];?></td>
                                    <td></td>                                    
                                </tr>                                
                                <?php
                                $srno++;
                                }
                                ?>
                            </tbody>
                        </table>
                        </div>                       
                        <!-- End Table with stripped rows -->

                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- End #main -->

<?php include "inc.footer.php"; ?>