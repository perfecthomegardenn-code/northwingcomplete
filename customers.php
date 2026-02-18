<?php
include "inc.header.php";
$CustomerID = '';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['deleteBtn'])) {    
    $CustomerID = test_input($_POST['CustomerID']);

    $sql = "DELETE FROM customers WHERE CustomerID = $CustomerID";

    if(mysqli_query($conn,$sql)) {
       header("Location:customers.php");
       exit(); 
    }
}
$sql = "SELECT * FROM customers ORDER BY CustomerID DESC";
$result = mysqli_query($conn,$sql); 
?>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Customers</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Customers</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Customers</h5>
                        <a href="customer_create.php" type="button" class="btn btn-primary">+Add Customer</a>

                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">photo</th>
                                        <th scope="col">Customer ID</th>
                                        <th scope="col">Customer Name</th>
                                        <th scope="col">Contact Name</th>
                                        <th scope="col">Address</th>
                                        <th scope="col">City</th>
                                        <th scope="col">Postal Code</th>
                                        <th scope="col">Country</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                              $srno = 1;
                              while($row = mysqli_fetch_assoc($result)) {
                              ?>
                                    <tr>
                                        <th scope="row"><?php echo $srno; ?></th>
                                        <td><img src="<?php echo $row['Photo']?>" alt="<?php echo $row['CustomerName']?>" class="rounded-circle" height="75" width="75"></td>
                                        <td><?php echo $row['CustomerID']?></td>
                                        <td><?php echo $row['CustomerName']?></td>
                                        <td><?php echo $row['ContactName']?></td>
                                        <td><?php echo $row['Address']?></td>
                                        <td><?php echo $row['City']?></td>
                                        <td><?php echo $row['PostalCode']?></td>
                                        <td><?php echo $row['Country']?></td>
                                        <td>
                                            <div class="d-flex">
                                                <!-- Edit Button -->
                                                <div>
                                                    <a href="customer_edit.php?CustomerID=<?php echo $row['CustomerID'];?>"
                                                        class="btn btn-warning">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </a>
                                                </div>

                                                <!-- Delete Button -->
                                                <div>
                                                    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post"
                                                        onsubmit="return confirm('Do you want to delete this customer(Name: <?php echo $row['CustomerName'].', ID: '.$row['CustomerID'].')';?>?');">
                                                        <input type="hidden" name="CustomerID"
                                                            value="<?php echo $row['CustomerID'];?>">
                                                        <button type="submit" name="deleteBtn" class="btn btn-danger">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                        </td>

                                    </tr>
                                    <?php
                              $srno ++;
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