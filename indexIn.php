<!DOCTYPE html>
<html lang="en">
    <?php include('components/head.html'); ?>
    <body class="primary-light">
        <?php 
        $index = isset($_GET['index']) ? (int)$_GET['index'] : 0;

        include('components/header2.php');
        switch($index){
            case 0:
                include('pages/learn.php');
                break;
            case 1:
                include('pages/certify.php');
                break;
            case 2:
                include('pages/news.php');
                break;
            case 3:
                include('pages/aboutus.php');
                break;
            default:
                include('pages/dummy.php');
        }
        include('components/footerS.html');
        include('components/theme.html');
        include('components/scriptLink.php');
        ?>
    </body>
</html>
