<!DOCTYPE html> 
<html lang="en">
    <?php include('../components/head.html'); ?>

    <body class="primary-light">
        <?php include('../components/header3.html'); ?>

        <main class="overflow-hidden">
            <!-- copy of hero -->
            <section class="space-grad mt-5">
                <div class="row flex-lg-row-reverse align-items-center g-5 py-5 px-5 w-100">
                    <div class="col-9 col-sm-8 col-lg-6">
                        <img src="../additional/image.jpeg" class="profile d-block mx-lg-auto img-fluid rounded-circle" alt="image" width="300" height="300" loading="lazy">
                    </div>
                    <div class="col-lg-6">
                        <p class="lead fw-semibold">Meet The Creator</p>
                        <h1 class="display-6 fw-bold lh-1 mb-3">Austin Jeremiah Kendrick H.</h1>
                        <p class="lead">Aspiring web developer currently studying in Krisden Krida Wacana University. Relentlessly learning and ready for anything.</p>
                    </div>
                </div>
            </section>

            <!-- projects section -->
            <section class="primary-light p-5">
                <h1 class="display-6 fw-bold lh-1 mb-3">Other Projects</h1>
                <p class="lead">Some other projects that I've worked on!</p>
                <div class="row">

                    <div class="col-md-4 d-flex justify-content-center">
                        <a href="https://u-reserve.vercel.app/">
                        <div class="card primary-dark" style="width: 18rem;">
                            <img src="https://u-reserve.vercel.app/favicon.ico" class="card-img-top object-fit-cover" height="200">
                            <div class="card-body">
                                <h5 class="card-title">U-Reserve</h5>
                                <p class="card-text">Web application to reserve rooms/facilities in campus. Group project.</p>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col-md-4 d-flex justify-content-center">
                        <a href="https://codepen.io/collection/xegwdg">
                        <div class="card primary-dark" style="width: 18rem;">
                            <img src="https://shots.codepen.io/username/pen/vEBpqvp-512.jpg?version=1736309424" class="card-img-top object-fit-cover" height="200">
                            <div class="card-body">
                                <h5 class="card-title">FreeCodeCamp Project</h5>
                                <p class="card-text">Certified in responsive web design with freecodecamp.org project.</p>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col-md-4 d-flex justify-content-center">
                        <a href="https://www.greenfoot.org/scenarios/35724">
                        <div class="card primary-dark" style="width: 18rem;">
                            <img src="https://www.greenfoot.org/files/translations/Indonesian/tutorial-files/greenfoot.jpg" class="card-img-top object-fit-cover" height="200">
                            <div class="card-body">
                                <h5 class="card-title">Kelas Pak Ian</h5>
                                <p class="card-text">Object oriented programming project using Greenfoot IDE.</p>
                            </div>
                        </div>
                        </a>
                    </div>
                </div>
            </section>
            
            <!-- contacts sectiton -->
            <section class="space-grad-rev p-5">
                <h4 class="display-6 fw-bold lh-1 mb-3">Contacts</h4>
                <div class="row text-center py-4">
                    <div class="col-md-4 p-2"><i class="det bi bi-github"> cozyre</i></div>
                    <div class="col-md-4 p-2"><i class="det bi bi-envelope-at"> austinjkhalim@gmail.com</i></div>
                    <div class="col-md-4 p-2"><i class="det bi bi-telephone"> 0853-4097-4407</i></div>
                </div>
            </section>
            
        </main>
        <?php include('../components/theme.html'); ?>
        <?php include('../components/scriptLink.php'); ?>
    </body>
</html>