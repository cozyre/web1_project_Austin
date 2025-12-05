<!DOCTYPE html>
<html lang="en">
    <?php include("../components/head.html"); ?>

    <body class="primary-light text-light">
    <?php include('../components/header3.html'); ?>

    <main class="row">
        <div id="empty-div" class="m-4"></div>

        <!-- small device view -->
        <div class="flex-row d-md-none mt-2">
        <a class="row accent-dark tab" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
            <i class="bi bi-funnel"> Filters</i>
        </a>
        <div class="collapse accent-dark py-2" id="collapseExample">
            <div id="type" class="m-3">
                <h4 class="mb-2">Course Type</h4>
                <input class="accent-light" type="checkbox"> Machine Learning<br>
                <input class="accent-light" type="checkbox"> Software Engineering<br>
                <input class="accent-light" type="checkbox"> Mobile Applications<br>
                <input class="accent-light" type="checkbox"> Game Development<br>
            </div>
            <div id="status" class="m-3">
                <h4 class="mb-2">Status</h4>
                <input class="accent-light" type="checkbox"> Purchased<br>
                <input class="accent-light" type="checkbox"> Not Purchased<br>
                <input class="accent-light" type="checkbox"> Free<br>
            </div>
            <div id="progress" class="m-3">
                <h4 class="mb-2">Progress</h4>
                <input class="accent-light" type="checkbox"> None<br>
                <input class="accent-light" type="checkbox"> Ongoing<br>
                <input class="accent-light" type="checkbox"> Completed<br>
            </div>
        </div>
        </div>

        <!-- contents -->
        <div class="col-md-9 px-4 primary-light">
            <section id="recommended">
                <h3 class="m-3">Recommended</h3>
                
                <div class="card px-3 py-4 m-3 primary-dark overflow-x-auto">
                    <div class="row">
                        <div class="col-10">
                            <h4 class="card-title">Responsive Web Design</h4>
                            <p class="card-text">Learn how to build responsive websites with HTML, CSS and Javascript</p>
                        </div>
                        <div class="col-2 mt-4 text-center align-items-center">
                            <i class="bi bi-arrow-right-circle" role="button" style="font-size:2.5rem;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="progress my-2 w-75" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar w-50 accent-light"></div>
                        </div>
                        <div class="w-25 my-2 mx-2">50/100 <i class="bi bi-award"></i></div>
                    </div>
                </div>
            </section>

            <section id="Your Courses">
                <h3 class="m-3">Your Courses</h3>
                
                <?php
                // cards from JSON file
                $jsonData = file_get_contents('../scripts/courseData.json');
                $data = json_decode($jsonData, true);

                foreach($data as $item){
                    echo '<div class="card px-3 pt-4 pb-5 m-3 primary-dark overflow-x-auto">';
                    echo '<p class="text-end px-2" style="opacity:0.5">Progress: '. rand(5,100) .'% Completed</p>';
                    echo '<div class="row"> <div class="col-10"> <h4 class="card-title">' . htmlspecialchars($item['title']) . '</h4>';
                    echo '<p class="card-text">' . htmlspecialchars($item['description']) . '</p> </div>';
                    echo '<div class="col-2 text-center"><i class="bi bi-arrow-right-circle" role="button" style="font-size:2.5rem;"></i></div></div></div>';
                }
                ?>
            </section>
        </div>
        
        <!-- sidebar filter on medium and above screens-->
        <aside class="d-none d-md-block sidebar col-md-3 accent-dark">
            <div id="type" class="my-3">
                <h4 class="mb-2">Course Type</h4>
                <input class="accent-light" type="checkbox"> Machine Learning<br>
                <input class="accent-light" type="checkbox"> Software Engineering<br>
                <input class="accent-light" type="checkbox"> Mobile Applications<br>
                <input class="accent-light" type="checkbox"> Game Development<br>
            </div>
            <div id="status" class="my-3">
                <h4 class="mb-2">Status</h4>
                <input class="accent-light" type="checkbox"> Purchased<br>
                <input class="accent-light" type="checkbox"> Not Purchased<br>
                <input class="accent-light" type="checkbox"> Free<br>
            </div>
            <div id="progress" class="my-3">
                <h4 class="mb-2">Progress</h4>
                <input class="accent-light" type="checkbox"> None<br>
                <input class="accent-light" type="checkbox"> Ongoing<br>
                <input class="accent-light" type="checkbox"> Completed<br>
            </div>
        </aside>
    </main>
    <?php include('../components/theme.html'); ?>
    <?php include('../components/scriptLink.php'); ?>
    </body>
</html>