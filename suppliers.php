<?php 
include "inc.header.php"; 

$sql = "SELECT * FROM suppliers";
$result = mysqli_query($conn,$sql);
?>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Suppliers</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Suppliers</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Suppliers</h5>                        

                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                             <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">SupplierID</th>
                                    <th scope="col">SupplierName</th>
                                    <th scope="col">ContactName</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">City</th>
                                    <th scope="col">PostalCode</th>
                                    <th scope="col">Country</th>
                                    <th scope="col">Phone</th>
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
                                    <td><?php echo $row['SupplierID'];?></td>
                                    <td><?php echo $row['SupplierName'];?></td>
                                    <td><?php echo $row['ContactName'];?></td>
                                    <td><?php echo $row['Address'];?></td>
                                    <td><?php echo $row['City'];?></td>
                                    <td><?php echo $row['PostalCode'];?></td>
                                    <td><?php echo $row['Country'];?></td>
                                    <td><?php echo $row['Phone'];?></td>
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