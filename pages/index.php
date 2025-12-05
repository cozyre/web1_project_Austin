<!DOCTYPE html>
<html lang="en">
  <?php include('../components/head.html'); ?>

  <body class="primary-light">
    <?php include('../components/header1.html'); ?>

    <main class="overflow-hidden">
      <?php include('../components/hero.php'); ?>

      <div class="divider container w-100 gx-0 mt-5 border-bottom">
        <h3>Start Learning</h3>
      </div>
      <!-- Section 1 trials ---------------------------------------------------- -->
      <section id="trials" class="row justify-content-center g-3 gap-5 my-3">
        
        <div class="card h-auto primary-dark" style="width: 18rem">
          <img src="../additional/2.jpg" class="card-img-top rounded-3 mt-2" height="200" alt="..." />
          <div class="card-body">
            <h5 class="card-title">Software Development</h5>
            <a href="#" class="btn accent-light" data-href="dummy.php">Start Trial</a>
          </div>
        </div>

        <div class="card primary-dark" style="width: 18rem">
          <img src="../additional/3.jpg" class="card-img-top rounded-3 mt-2" height="200" alt="..." />
          <div class="card-body">
            <h5 class="card-title">Operating Systems</h5>
            <a href="#" class="btn accent-light" data-href="dummy.php">Start Trial</a>
          </div>
        </div>

        <div class="card primary-dark" style="width: 18rem">
          <img src="../additional/4.jpg" class="card-img-top rounded-3 mt-2" height="200" alt="..." />
          <div class="card-body">
            <h5 class="card-title">Data Analytics</h5>
            <a href="#" class="btn accent-light" data-href="dummy.php">Start Trial</a>
          </div>
        </div>
        <div class="d-flex justify-content-center mt-0"><button class="btn accent-light" data-href="login.php">View More</button></div>
      </section>

      <div class="divider container w-100 gx-0 mt-5 border-bottom">
        <h3>Testimonies</h3>
      </div>
      <!-- Section 2  testimonies---------------------------------------------------- -->
      <section
        id="testimony"
        class="justify-content-center my-5 d-flex flex-column align-items-center gap-4"
      >
        <div class="card primary-dark p-3 w-75 h-auto flex-row align-items-center">
          <img class="col-2 img-fluid h-20" src="../additional/man1.jpg"/>
          <div class="col-8 ms-5">
            <p class="row fs-5 fw-bold">Jonathan Reed - Data Analyst</p>
            <p class="fs-6">"After completing the AI courses here, I finally built my first machine learning model. The certification even boosted my credibility at work!"</p>
          </div>
        </div>

        <div class="card primary-dark p-3 w-75 h-auto flex-row align-items-center">
          <img
            class="col-2 img-fluid h-20"
            src="../additional/man2.jpg"
          />
          <div class="col-8 ms-5">
            <p class="row fs-5 fw-bold">Michael Thompson - Full-Stack Engineer</p>
            <p class="row fs-6">
              "The built-in coding practice tools are a game changer. 
              I can test ideas instantly, see results, and get automated feedback. 
              Perfect for beginners and pros alike."
            </p>
          </div>
        </div>

        <div class="card primary-dark p-3 w-75 h-auto flex-row align-items-center">
          <img
            class="col-2 img-fluid h-20"
            src="../additional/man3.jpg"
          />
          <div class="col-8 ms-5">
            <p class="row fs-5 fw-bold">Emily Carter - Junior Software Developer</p>
            <p class="row fs-6">
              "This platform really helped me understand the basics of programming quickly. 
              The courses are well-structured, and the hands-on exercises make every concept stick!"
            </p>
          </div>
        </div>

      </section>
    </main>
    <?php include('../components/footerL.html'); ?>
    <?php include('../components/theme.html'); ?>
    <?php include('../components/scriptLink.php'); ?>
  </body>
</html>