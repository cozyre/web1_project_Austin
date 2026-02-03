<!DOCTYPE html>
<html lang="en">
    <?php include('components/head.html'); ?>
    <body class="primary-light">
        <?php $index = isset($_GET['index']) ? (int)$_GET['index'] : 0;
        switch($index){
            case 0:
                include('components/header1.html');
                include('pages/landing.php');
                include('components/footerL.html');
                break;
            case 1:
                include('pages/login.php');
                break;
            case 2:
                include('pages/dummy.php');
                break;
            case 3:
                include('components/header3.php');
                include('pages/aboutus.php');
                break;
            default:
                include('pages/dummy.php');
        }
        include('components/theme.html');
        include('components/scriptLink.php');
        ?>
    </body>
</html>

