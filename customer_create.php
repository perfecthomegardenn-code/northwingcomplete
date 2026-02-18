<?php
include "inc.header.php";
$ContactName = $CustomerName = $Address = $City = $PostalCode = $Country = '';
$CustomerNameErr = $ContactNameErr = '';
$UploadErrors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['CreateCustomerBtn'])) {

        

    $target_dir = "assets/img/";
    $target_file = $target_dir . basename($_FILES["PhotoToUpload"]["name"]);
   
    $PhotoFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if(!empty($_FILES['PhotoToUpload']["tmp_name"])) {
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["PhotoToUpload"]["tmp_name"]);
        if ($check == false) {
            array_push($UploadErrors, "File is not an image.");
        }

        // Check if file already exists
        if (file_exists($target_file)) {
            array_push($UploadErrors,"Sorry, file already exists.");
        }

        // Check file size (15MB = 15 * 1024 * 1024 = 15728640)
        if ($_FILES["PhotoToUpload"]["size"] > 15728640) {
            array_push($UploadErrors,"Sorry, your file is too large. Max file size is 15MB");
        }

        // Allow certain file formats
        if($PhotoFileType != "webp" && $PhotoFileType != "jpg" && $PhotoFileType != "png" && $PhotoFileType != "jpeg" && $PhotoFileType != "gif" ) {
            array_push($UploadErrors,"Sorry, only WEBP, JPG, JPEG, PNG & GIF files are allowed.");
        }
    }

    // pr($_POST);
    // echo $_FILES['PhotoToUpload']['name'] . "</br>";
    // echo $_FILES['PhotoToUpload']['type']. "</br>";
    // prx($_FILES);


    if (empty($_POST['CustomerName'])) {
        $CustomerNameErr = "Customer Name is required!";
    } else {
        $CustomerName = $_POST['CustomerName'];
    }

    if (empty($_POST['ContactName'])) {
        $ContactNameErr = "Contact Name is required!";
    } else {
        $ContactName = $_POST['ContactName'];
        if (!preg_match("/^[a-zA-Z-' ]*$/", $ContactName)) {
            $ContactNameErr = "Must only contain letters and whitespace";
        }
    }

    $CustomerName = test_input($_POST['CustomerName']);
    $ContactName = test_input($_POST['ContactName']);
    $Address = test_input($_POST['Address']);
    $City = test_input($_POST['City']);
    $PostalCode = test_input($_POST['PostalCode']);
    $Country = test_input($_POST['Country']);


    if (empty($CustomerNameErr) && empty($ContactNameErr) && empty($UploadErrors)) {

        if(move_uploaded_file($_FILES['PhotoToUpload']['tmp_name'],$target_file)) {

            $sql_query = "INSERT INTO customers (CustomerName,ContactName,Address,City,PostalCode,Country,Photo) VALUES ('$CustomerName','$ContactName','$Address','$City','$PostalCode','$Country','$target_file')";
    
            if (mysqli_query($conn, $sql_query)) {
                header("Location:customers.php");
                exit();
            }
        }else {

            array_push($UploadErrors, "Sorry, there was an error uploading your file.");
        }


    }
}
?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Add New Customer</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="customers.php">Customers</a></li>
                <li class="breadcrumb-item active">Add New Customer</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Customer Details</h5>
                        <?php if(!empty($UploadErrors)) {?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h4 class="alert-heading">Upload Errors</h4>
                            <ul>
                                <?php foreach($UploadErrors as $UploadError) {?>
                                <li><?php echo $UploadError;?></li>
                                <?php }?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php }?>                        

                        <!-- Customer Form -->
                        <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <label for="customerName" class="col-sm-2 col-form-label"><strong>Customer Name</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="customerName" name="CustomerName" value="<?php echo $CustomerName; ?>">
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger">* <?php echo $CustomerNameErr; ?></span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="contactName" class="col-sm-2 col-form-label"><strong>Contact Name</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="contactName" name="ContactName" value="<?php echo $ContactName; ?>">
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger">* <?php echo $ContactNameErr; ?></span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="address" class="col-sm-2 col-form-label"><strong>Address</strong></label>
                                <div class="col-sm-6">
                                    <textarea class="form-control" name="Address" id="address" style="height: 100px"><?php echo $Address; ?></textarea>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="city" class="col-sm-2 col-form-label"><strong>City</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="city" name="City" value="<?php echo $City; ?>">
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="postalCode" class="col-sm-2 col-form-label"><strong>Postal Code</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="postalCode" name="PostalCode" value="<?php echo $PostalCode; ?>">
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger"></span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="country" class="col-sm-2 col-form-label"><strong>Country</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="country" name="Country" value="<?php echo $Country; ?>">
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-danger"></span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="photoToUpload" class="col-sm-2 col-form-label"><strong>Upload Photo</strong></label>
                                <div class="col-sm-6">
                                    <input type="file" class="form-control" id="photoToUpload" name="PhotoToUpload">
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label"><strong>Action</strong></label>
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary" name="CreateCustomerBtn">Create</button>
                                </div>
                            </div>

                        </form><!-- End Customer Form -->

                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- End #main -->
<?php
include "inc.footer.php";
?>