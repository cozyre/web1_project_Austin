<!DOCTYPE html>
<html lang="en">
    <?php include("../components/head.html"); ?>

    <body class="primary-dark">
        <div class="container-md mx-auto my-4 p-4 shadow-lg rounded-4 primary-light">
            <div class="card-body">
            <div class="row flex align-items-center mb-4">
                <a class="col-1 btn primary-light" href="index.php"><i class=" det bi bi-chevron-left"></i></a>
                <h5 class="col-10 card-title text-center">Sign Up</h5>
                <div class="col-1"></div>
            </div>
                
                <form>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" placeholder="name@email.com" aria-describedby="emailHelp" />
                        <div id="emailHelp" class="form-text primary-light">We'll never share your email with anyone else.</div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" class="form-control" id="exampleInputPassword1" />
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="me-1 accent-light" id="exampleCheck1" />
                        <label class="form-check-label" for="exampleCheck1">Remember Me</label>
                    </div>
                    <button type="submit" class="btn accent-light w-100" onclick="location.href='learn.php'">Submit</button>
                </form>
            </div>
        </div>
        <?php include('../components/theme.html'); ?>
        <?php include('../components/scriptLink.php'); ?>
    </body>
</html>