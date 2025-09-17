<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Fitness hub - Gym Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free Website Template" name="keywords">
    <meta content="Free Website Template" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Flaticon Font -->
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.min.css" rel="stylesheet">
    <link href="css/diff_personal.css" rel="stylesheet">
</head>

<body class="bg-white">
    <!-- Navbar Start -->
    <?php require 'header.php'; ?>
    <!-- Navbar End -->


    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center pt-0 pt-lg-5" style="min-height: 400px">
            <h4 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase font-weight-bold">Detail Page</h4>
            <div class="d-inline-flex">
                <p class="m-0 text-white"><a class="text-white" href="">Home</a></details>
                <p class="m-0 text-white px-2">/</details>
                <p class="m-0 text-white">Detail</details>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

                                                    
    <!-- Blog Detail Start -->
      <div class="container pt-5">
        <div class="d-flex flex-column text-center mb-5">
            <h4 class="text-primary font-weight-bold">Our Blog</h4>
            <h4 class="display-4 font-weight-bold">Latest Article From Blog</h4>
        </div>
        <div class="row">       
            <div class="col-lg-6 mb-5 blog-item">
                <?php

        include "dbcon.php";
      $qry="select * from blogread ,admin a where a.user_id=1";

      $cnt = 1;
        $result=mysqli_query($con,$qry);
          while($row=mysqli_fetch_array($result))
          {


?>

               <img src="../../admin/uploads/<?php echo $row['2'];?>" alt="Image" style="width:450px; height: 400px;" > 
                 <div class="d-flex align-items-center mb-4">
                   
                    <div class="pl-3">
                        <h3 class="font-weight-bold"><?php echo $row['btitle']; ?></h3>
                        <div class="d-flex">
                            <small class="mr-2 text-muted"><i class="fa fa-user"></i><?php echo $row['username']; ?> </small>
                            <small class="mr-2 text-muted"><i class="fa fa-folder"></i> GYMS Tainer</small>
                           
                        </div>
                    </div>
                </div>
                <details class="btn btn-outline-primary mt-2 px-3" ><?php echo $row['content']; ?>
                     <i class="fa fa-angle-right"></i>
                </details>
                     
<?php
        }
?>
            </div>
 
     <!-- Blog Detail End -->
    <?php require 'footer.php'; ?>
    <!-- footer Detail End -->
</body>

</html>