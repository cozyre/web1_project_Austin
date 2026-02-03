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
        <form class="d-none d-md-flex w-50 shadow-lg" role="search">
            <input class="form-control me-2 rounded-3" type="search" placeholder="Search" aria-label="Search"/>
        </form>
        <div class="d-none d-md-flex gap-2">
            <button class="btn accent-light" type="button" onclick="location.href='courses.php'">My Courses</button>
            <button class="btn accent-light" type="button" data-href="index.php"><i class="bi bi-person-fill"></i></button>
            <button class="btn accent-light" type="button" onclick="location.href='index.php'"><i class="bi bi-escape"></i></button>
        </div>

        <!-- dropdown for small screens -->
        <div class="d-block d-md-none dropstart">
            <a class="d-md-none btn accent-light" href="#"><i class="bi bi-search"></i></a>
            <a class="btn accent-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-list"></i></a>
            <ul class="dropdown-menu primary-light">
                <li><a class="dropdown-item primary-light" href="indexIn.php?index=4">My Courses</a></li>
                <li><a class="dropdown-item primary-light" href="indexIn.php?index=0">Profile</a></li>
                <li><a class="dropdown-item primary-light" href="index.php">Logout</a></li>
            </ul>
        </div>
    </div>
    </nav>

    <!-- tabs section -->
    <div class="navbar tab-bar overflow-x-auto overflow-md-hidden flex-nowrap justify-content-center accent-dark mt-5 pt-3">
        <?php
        switch($index){
            case 0:
                echo '<i class="d-none d-md-block bi bi-book mx-3 px-2 border rounded-4"></i>';
                break;
            case 1:
                echo '<i class="d-none d-md-block bi bi-patch-check mx-3 px-2 border rounded-4"></i>';
                break;
            case 2:
                echo '<i class="d-none d-md-block bi bi-newspaper mx-3 px-2 border rounded-4"></i>';
                break;
        }
        ?>
        <a href="indexIn.php?index=0" class="tab <?php echo ($index == 0) ? 'active-tab' : ''; ?>">
            <div class="border-start px-5">Learn/Practice</div>
        </a>
        <a href="indexIn.php?index=1" class="tab <?php echo ($index == 1) ? 'active-tab' : ''; ?>">
            <div class="border border-top-0 border-bottom-0 px-5">Certify</div>
        </a>
        <a href="indexIn.php?index=2" class="tab <?php echo ($index == 2) ? 'active-tab' : ''; ?>">
            <div class="border-end px-5">News</div>
        </a>
    </div>
</header>