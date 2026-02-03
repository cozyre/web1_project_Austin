<header>
     <nav class="navbar w-auto fixed-top primary-dark pb-0">
        <div id="nav-container" class="container-fluid justify-content-between align-items-center pb-2 px-2 shadow-sm">
            <a class="navbar-brand" href="#" style="color: var(--text-light)">
            <img
                src="additional/logoMain.png"
                alt="Logo"
                width="32"
                height="32"
                class="d-inline-block align-text-top"
            />
            STARCOURSES
            </a>
            
            <form class="d-none d-md-flex w-50 shadow-md" role="search">
                <input class="form-control me-2 rounded-3" type="search" placeholder="Search" aria-label="Search"/>
            </form>
            <div class="d-none d-md-flex gap-2">
                <?php $current_file_name = basename($_SERVER['PHP_SELF']);
                if($current_file_name == "courses.php"){
                    $current_file_name = "indexIn.php";
                }
                else{
                    $current_file_name = "index.php";
                }
                echo <<<EOT
                <button class="btn accent-light" type="button" onclick="location.href='$current_file_name?index=0'">Back</button> 
                EOT;
                ?>
            </div>

            <!-- drop down for small screens -->
            <div class="d-block d-md-none dropstart">
            <a class="d-md-none btn accent-light" href="#"><i class="bi bi-search"></i></a>
            <a class="btn accent-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-list"></i></a>
            <ul class="dropdown-menu primary-light">
                <li><a class="dropdown-item primary-light" href="index.php?index=0">Home</a></li>
                <li><a class="dropdown-item primary-light" href="index.php?index=0">Profile</a></li>
            </ul>
        </div>
        </div>
    </nav>
</header>