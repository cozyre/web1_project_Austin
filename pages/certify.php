<!DOCTYPE html>
<html lang="en">
    <?php include("../components/head.html"); ?>

    <body class="primary-light">
    <?php include('../components/header2.php'); ?>
        
    <main>
        <!--title part with aurora effect -->
        <section class="p-4 primary-light aurora-box">
            <h6>Go proffesional</h6>
            <h2>Get Certified</h2>
        </section>

        <!-- 3 paragraph text of benifits -->
        <section class="accent-dark px-4 py-5 d-md-flex justify-content-center text-center">
            <div class="col-md-4 m-2">
                <h2 class="mb-4">Industry-Recognized Credentials</h2>
                <p class="text-start">
                    StarCourses offers certifications built with industry experts, ensuring every exam reflects real hiring standards. 
                    These credentials help learners stand out in competitive tech roles and showcase proven, job-ready skills.
                </p>
            </div>
            <div class="col-md-4 m-2">
                <h2 class="mb-4">Smart, Exam-Ready Preparation</h2>
                <p class="text-start">
                    With practice tests, performance tracking, and targeted study materials, learners can prepare efficiently and confidently. 
                    The platform's exam-focused tools make passing on the first attempt far more achievable.
                </p>
            </div>
            <div class="col-md-4 m-2">
                <h2 class="mb-4">Instant Results and Shareable Certificates</h2>
                <p class="text-start">
                    After completing an exam, learners receive instant results, a digital certificate, and a shareable badge. 
                    Credentials can be verified by employers with one click, making it easier to highlight skills across portfolios 
                    and resumes.
                </p>
            </div>
        </section>

        <!-- first certificate section -->
        <section class="p-4">
            <div><h2>Get a Certified Role</h2></div>
            <div class="row">
            
            <?php
            // take data certificate from json to generate multiple cards
            $jsonData = file_get_contents('../scripts/certifData.json');
            $data = json_decode($jsonData, true);
            for($i=0; $i<6; $i++){
                echo '<div class="col-md-4 col-sm-6 p-3 my-2"><div class="card primary-dark rounded-4 p-3"><div class="card-body row">';
                echo '<h5 class="card-title pb-2 col-10">' . htmlspecialchars($data[$i]["title"]) . '</h5>';
                echo '<a class="pb-2 col-2" data-bs-placement="left" data-bs-toggle="tooltip" title="'. htmlspecialchars($data[$i]["description"]) .'">';
                echo '<i class="bi bi-info-circle" style="font-size:1.2rem" role="button"></i></a><a href="#" class="btn accent-light py-2 mt-2">Get Certified</a></div></div></div>';
            }
            ?>
             
            </div>
        </section>
        
        <!-- second certificate section -->
        <section class="p-4">
            <div><h2>Get Certified Skills</h2></div>
            <div class="row">

            <?php
            // take data from json like before
            for($i=7; $i<10; $i++){
                echo '<div class="col-md-4 col-sm-6 p-3 my-2"><div class="card primary-dark rounded-4 p-3"><div class="card-body row">';
                echo '<h5 class="card-title pb-2 col-10">' . htmlspecialchars($data[$i]["title"]) . '</h5>';
                echo '<a class="pb-2 col-2" data-bs-placement="left" data-bs-toggle="tooltip" title="'. htmlspecialchars($data[$i]["description"]) .'">';
                echo '<i class="bi bi-info-circle" style="font-size:1.2rem" role="button"></i></a><a href="#" class="btn accent-light py-2 mt-2">Get Certified</a></div></div></div>';
            }
            ?>
 
            </div>
        </section>
    </main>

    <?php include('../components/footerS.html'); ?>
    <?php include('../components/theme.html'); ?>
    <?php include('../components/scriptLink.php'); ?>
    </body>
</html>