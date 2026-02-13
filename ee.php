<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPC</title>
    <link rel="stylesheet" href="Includes/styles.css">
    
    <?php include 'Includes/head_links.php' ?>
    <link rel="icon" type="image/x-icon" href="Images/logo.png">

</head>

<body>

    <?php 
    
    include('Includes/Navbar.php') 
    
    ?>
    <div class="container-fluid" id='main-content'>

        <div class="row">
            <?php include 'ee-sidebar.php'; ?>
            <div class="col-lg-9 ms-auto p-4 overflow-hidden">

                <?php
                if (isset($_GET['ee-vision-mission'])) {
                    include('ee-vision-mission.php');
                }
                if (isset($_GET['ee-peo'])) {
                    include('ee-peo.php');
                }
                if (isset($_GET['ee-pso'])) {
                    include('ee-pso.php');
                }
                if (isset($_GET['ee-pos'])) {
                    include('ee-pos.php');
                }
                if (isset($_GET['ee-hod'])) {
                    include('ee-hod.php');
                }
                if (isset($_GET['ee-faculty'])) {
                    include('ee-faculty.php');
                }
                if (isset($_GET['ee-syllabus'])) {
                    include('ee-syllabus.php');
                }
                if (isset($_GET['ee-newsletter'])) {
                    include('ee-newsletter.php');
                }
                if (isset($_GET['ee-achievements'])) {
                    include('ee-achievements.php');
                }
                if (isset($_GET['ee-departmental-achievements'])) {
                    include('ee-departmental-achievements.php');
                }
                if (isset($_GET['ee-departmental-society'])) {
                    include('ee-departmental-society.php');
                }
                if (isset($_GET['ee-departmental-activities'])) {
                    include('ee-departmental-activities.php');
                }
                if (isset($_GET['ee-society-pinnacle'])) {
                    include('ee-society-pinnacle.php');
                }
                if (isset($_GET['ee-industry-interaction'])) {
                    include('ee-industry-interaction.php');
                }
                if (isset($_GET['ee-labs'])) {
                    include('ee-labs.php');
                }
                if (isset($_GET['ee-placements'])) {
                    include('ee-placements.php');
                }
                
                if (isset($_GET['ee-student-achievements'])) {
                    include('ee-student-achievements.php');
                }
                if (isset($_GET['ee-student-activities'])) {
                    include('ee-student-activities.php');
                }
                ?>
            </div>
        </div>

    </div>

    <?php include('includes/footer.php') ?>

    <?php include 'Includes/body_links.php' ?>

</body>

</html>