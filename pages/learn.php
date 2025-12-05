<!DOCTYPE html>
<html lang="en">
<?php include("../components/head.html"); ?>

<body class="primary-light">
    <?php include('../components/header2.php'); ?>
    <main class="overflow-hidden">
        <div class="d-block d-md-flex justify-content-center px-2">
            <div class="d-none d-md-block card primary-dark my-auto p-2"><img src="../additional/badge.webp" alt="Badge" style="height: 9rem;width:9rem;" class="img-fluid rounded-3"></div>

            <div class="card px-4 py-4 m-4 primary-dark">
                <h4 class="card-title">Responsive Web Design</h4>
                <p class="card-text">Learn how to build responsive websites with HTML, CSS and Javascript</p>
                <div class="d-flex align-items-center">
                    <div class="progress my-2 w-75" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar w-50 accent-light"></div>
                    </div>
                    <div class="w-25 my-2 mx-2">50/100 <i class="bi bi-award"></i></div>
                </div>
            </div>
        </div>

        <div class="divider container w-100 mt-4 border-bottom">
            <h4>Continue Your Course</h4>
        </div>
        <section>
            <div class="d-md-flex row px-5 m-4">
                <?php
                // data from json into multiple cards
                $jsonData = file_get_contents('../scripts/courseData.json');
                $data = json_decode($jsonData, true);

                for($i =0; $i<5; $i++){
                    echo '<div class="col-md-4">';
                    echo '<div class="primary-dark card overflow-x-auto flex-row align-items-center justify-content-between p-3 m-3" role="button" data-href="dummy.php">';
                    echo '<i class="' . htmlspecialchars($data[$i]['logo']) . '" style="font-size:2.5rem;"></i>';
                    echo '<h5 class="card-title mx-4 my-3">' . htmlspecialchars($data[$i]['title']) . '</h4>';
                    echo '<i class="bi bi-chevron-right" style="font-size:1.5rem;"></i> </div></div>';
                }
                ?>

            </div>
        </section>

        <div class="divider container w-100 mt-5 border-bottom">
            <h4>Get back to Practice</h4>
        </div>
        <!-- carousel -->
       <?php include('../components/carousel.php'); ?>

    </main>
    <?php include('../components/footerS.html'); ?>
    <?php include('../components/theme.html'); ?>
    <?php include('../components/scriptLink.php'); ?>
</body>
</html>