<!DOCTYPE html>
<html lang="en">
    <?php include("../components/head.html"); ?>

    <body class="primary-light text-light">
    <?php include('../components/header2.php'); ?>
        <main>
            <!-- first section -->
            <section class="w-100 accent-dark p-4 gap-3 d-md-flex justify-content-center text-center">
                <div class="col mx-2 mt-2">
                    <i class="bi bi-trophy" style="font-size: 4rem;"></i>
                    <h2 class="mb-4">Our Latest Achivement</h2>
                    <p class="text-start">StarCourses has officially surpassed <b>1.000.000</b> active learners worldwide, marking the company's biggest milestone since its launch. 
                        With rapid growth in course enrollments, international partnerships, and student certifications, StarCourses is positioning itself 
                        as one of the most trusted online learning hubs in the tech industry.</p>
                </div>
                <div class="col mx-2 mt-2">
                    <i class="bi bi-people" style="font-size: 4rem;"></i>
                    <h2 class="mb-4">Our Community</h2>
                    <p class="text-start">The StarCourses community has been more active than ever, with learners participating in weekly discussions, coding challenges, and group projects 
                        across various tech fields. The platform's built-in community spaces now serve as a collaborative hub where 
                        students help each other troubleshoot problems, share career advice, and showcase their personal projects.</p>
                </div>
                <div class="col mx-2 mt-2">
                    <i class="bi bi-file-text" style="font-size: 4rem;"></i>
                    <h2 class="mb-4">Latest Courses</h2>
                    <p class="text-start">StarCourses has just released a brand-new lineup of courses designed to match the latest industry demands. Among the newest additions are 
                        <b>“Introduction to Cybersecurity”, “AI for Beginners,” and “Building Apps with React Native.”</b> 
                        These new courses feature project-based learning, real-world scenarios, and updated tools aligned with current tech trends.</p>
                </div>
            </section>

            <!-- second section -->
            <section class="w-100 my-5 px-4 d-flex flex-column justify-content-center primary-light text-center">
                <div id="carouselExampleRide" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner p-3">
                        <?php
                        $jsonData = file_get_contents('../scripts/newsData.json');
                        $data = json_decode($jsonData, true);

                        for($i=0; $i<3; $i++){
                            echo '<div class="carousel-item active"><div class="card mx-auto primary-dark" style="width: 60vw; height: 75vh;">';
                            echo '<img src="'. htmlspecialchars($data[$i]["image"]) .'" class="d-block w-100 card-img rounded-4" alt="" height="300px">';
                            echo '<div class="card-body"><h4 class="card-title mb-3">' . htmlspecialchars($data[$i]["title"]) .'</h4>';
                            echo '<p class="card-text">'. htmlspecialchars($data[$i]["story"]) .'</p></div></div></div>';
                        }
                        ?>

                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="false"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="false"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </section>

            <!-- third section -->
             <section class="mb-5 row text-center">

                <?php
                for($i=3; $i<6; $i++){
                    echo '<div class="col-md-6 py-3 px-4"><div class="card p-0 primary-dark">';
                    echo '<img src="'. htmlspecialchars($data[$i]["image"]) .'" class="d-block w-100 card-img rounded-4" alt="" height="300px">';
                    echo '<div class="card-body"><h4 class="card-title mb-3">' . htmlspecialchars($data[$i]["title"]) .'</h4>';
                    echo '<p class="card-text">'. htmlspecialchars($data[$i]["story"]) .'</p></div></div></div>';
                }
                ?>

             </section>
        </main>
    <?php include("../components/footerS.html"); ?>
    <?php include('../components/theme.html'); ?>
    <?php include('../components/scriptLink.php'); ?>
    </body>
</html>