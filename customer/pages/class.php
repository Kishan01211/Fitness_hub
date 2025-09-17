<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Fitness hub- Gym Website Template</title>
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
            <h4 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase font-weight-bold">Gym Classes</h4>
            <div class="d-inline-flex">
                <p class="m-0 text-white"><a class="text-white" href="">Home</a></p>
                <p class="m-0 text-white px-2">/</p>
                <p class="m-0 text-white">Gym Classes</p>
            </div>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Gym Class Start -->
    <div class="container gym-class mb-5" style="margin-top: 90px;">
        <div class="row px-3">
            <div class="col-md-6 p-0">
                <div class="gym-class-box d-flex flex-column align-items-end justify-content-center bg-primary text-right text-white py-5 px-5">
                    <i class="flaticon-six-pack"></i>
                    <h3 class="display-4 mb-3 text-white font-weight-bold">Body Building</h3>
                    <p>
                        Lorem justo tempor sit aliquyam invidunt, amet vero ea dolor ipsum ut diam sit dolores, dolor
                        sit eos sea sanctus erat lorem nonumy sanctus takimata. Kasd amet sit sadipscing at..
                    </p>
                    <a href="" class="btn btn-lg btn-outline-light mt-4 px-4">Join Now</a>
                </div>
            </div>
            <div class="col-md-6 p-0">
                <div class="gym-class-box d-flex flex-column align-items-start justify-content-center bg-secondary text-left text-white py-5 px-5">
                    <i class="flaticon-bodybuilding"></i>
                    <h3 class="display-4 mb-3 text-white font-weight-bold">Muscle Building</h3>
                    <p>
                        Lorem justo tempor sit aliquyam invidunt, amet vero ea dolor ipsum ut diam sit dolores, dolor
                        sit eos sea sanctus erat lorem nonumy sanctus takimata. Kasd amet sit sadipscing at..
                    </p>
                    <a href="" class="btn btn-lg btn-outline-light mt-4 px-4">Join Now</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Gym Class End -->


        <!-- Class Timetable Start -->
    <div class="container gym-feature py-5 ">
        <div class="d-flex flex-column text-center mb-5">
            <h4 class="text-primary font-weight-bold">Class Timetable</h4>
            <h4 class="display-4 font-weight-bold">Working Hours and Class Time</h4>
        </div>
        <div class="tab-class">
            <ul class="nav nav-pills justify-content-center mb-4">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="pill" href="#class-all">All Classes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#class-cardio">Cardio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#class-crossfit">Crossfit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#class-powerlifting">Powerlifting</a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="class-all" class="container tab-pane p-0 active">
                    <div class="table-responsive">
                        <table class="table table-bordered table-lg m-0">
                            <thead class="bg-secondary text-black text-center">
                                <tr>
                                    <th>Time</th>
                                    <th>Monday</th>
                                    <th>Tuesday</th>
                                    <th>Wednesday</th>
                                    <th>Thursday</th>
                                    <th>Friday</th>
                                    <th>Saturday</th>
                                    <th>Sunday</th>
                                </tr>
                            </thead>
                            <tbody class="text-center ">
                                <tr>
                                    <th class="bg-secondary text-black align-middle">6.00am - 8.00am</th>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">10.00am - 12.00am</th>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">5.00pm - 7.00pm</th>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">7.00pm - 9.00pm</th>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="class-cardio" class="container tab-pane fade p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-lg m-0">
                            <thead class="bg-secondary text-black text-center">
                                <tr>
                                    <th>Time</th>
                                    <th>Monday</th>
                                    <th>Tuesday</th>
                                    <th>Wednesday</th>
                                    <th>Thursday</th>
                                    <th>Friday</th>
                                    <th>Saturday</th>
                                    <th>Sunday</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <tr>
                                    <th class="bg-secondary text-black align-middle">6.00am - 8.00am</th>
                                    <td class="bg-primary text-black"><h5 class="text-white">Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Cardio</h5>Abhishek Rana</td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">10.00am - 12.00am</th>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td> 
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">5.00pm - 7.00pm</th>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">7.00pm - 9.00pm</th>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="class-crossfit" class="container tab-pane fade p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-lg m-0">
                            <thead class="bg-secondary text-black text-center">
                                <tr>
                                    <th>Time</th>
                                    <th>Monday</th>
                                    <th>Tuesday</th>
                                    <th>Wednesday</th>
                                    <th>Thursday</th>
                                    <th>Friday</th>
                                    <th>Saturday</th>
                                    <th>Sunday</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <tr>
                                    <th class="bg-secondary text-black align-middle">6.00am - 8.00am</th>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">10.00am - 12.00am</th>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Crossfit</h5>Smeet Makwana</td>
                                    <td></td> 
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">5.00pm - 7.00pm</th>
                                    <td class="bg-primary text-black"><h5 class="text-white">Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Crossfit</h5>Smeet Makwana</td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">7.00pm - 9.00pm</th>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td><h5>Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="class-powerlifting" class="container tab-pane fade p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-lg m-0">
                            <thead class="bg-secondary text-b text-black text-center">
                                <tr>
                                    <th>Time</th>
                                    <th>Monday</th>
                                    <th>Tuesday</th>
                                    <th>Wednesday</th>
                                    <th>Thursday</th>
                                    <th>Friday</th>
                                    <th>Saturday</th>
                                    <th>Sunday</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <tr>
                                    <th class="bg-secondary  text-black align-middle">6.00am - 8.00am</th>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">10.00am - 12.00am</th>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td> 
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">5.00pm - 7.00pm</th>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                </tr>
                                <tr>
                                    <th class="bg-secondary text-black align-middle">7.00pm - 9.00pm</th>
                                    <td></td>
                                    <td><h5>Cardio</h5>Abhishek Rana</td>
                                    <td></td>
                                    <td><h5>Crossfit</h5>Smeet Makwana</td>
                                    <td></td>
                                    <td class="bg-primary text-black"><h5 class="text-white">Power Lifting</h5>Jainil Simiraya</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Class Timetable End -->

        <!-- Video Lakcher Timetable Start -->
                <!-- Blog Detail Start -->
      <div class="container pt-5">
        <div class="d-flex flex-column text-center mb-5">
            <h4 class="text-primary font-weight-bold">Our videos</h4>
            <h4 class="display-4 font-weight-bold">Latest videos for all equipments</h4>
        </div>
        <div class="cols">
                                            <div class="col-lg-6 mb-5 blog-item">
                                                <?php

                                        include "dbcon.php";
                                      $qry="select * from videopanel ,admin a where a.user_id=1";

                                      $cnt = 1;
                                        $result=mysqli_query($con,$qry);
                                          while($row=mysqli_fetch_array($result))
                                          {


                                ?>
 <div class="embed-responsive embed-responsive-16by9">
    <iframe class="embed-responsive-item" src="../../admin/uploads/<?php echo $row['vname'];?>" ></iframe>
  </div>
                    
                  <p><h3 class="font-weight-bold"><?php echo $row['vtitle']; ?></h3></p>
                    <?php

                }?>

            </div>
    

        <!-- Video Lakcher Timetable End -->

    <!-- footer Detail Start -->
    <?php require 'footer.php'; ?>
    <!-- footer Detail End -->
    
</body>

</html>