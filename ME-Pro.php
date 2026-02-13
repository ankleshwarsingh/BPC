<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ME - BCP</title>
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
            <?php include 'ME-pro-sidebar.php'; ?>
            <div class="col-lg-9 ms-auto p-4 overflow-hidden">

                <?php
                
                if (isset($_GET['ME-vision-mission'])) {
                    include('ME-vision-mission.php');
                }
                if (isset($_GET['ME-peo'])) {
                    include('ME-peo.php');
                }
                if (isset($_GET['ME-pso'])) {
                    include('ME-pso.php');
                }
                if (isset($_GET['ME-pos'])) {
                    include('ME-pos.php');
                }
                if (isset($_GET['ME-hod'])) {
                    include('ME-hod.php');
                }
                if (isset($_GET['ME-faculty'])) {
                    include('ME-faculty.php');
                }
                if (isset($_GET['ME-syllabus'])) {
                    include('ME-syllabus.php');
                }
                if (isset($_GET['ME-newsletter'])) {
                    include('ME-newsletter.php');
                }
                if (isset($_GET['ME-achievements'])) {
                    include('ME-achievements.php');
                }
                if (isset($_GET['ME-departmental-achievements'])) {
                    include('ME-departmental-achievements.php');
                }
                if (isset($_GET['ME-departmental-society'])) {
                    include('ME-departmental-society.php');
                }
                if (isset($_GET['ME-departmental-activities'])) {
                    include('ME-departmental-activities.php');
                }
                if (isset($_GET['ME-society-pinnacle'])) {
                    include('ME-society-pinnacle.php');
                }
                if (isset($_GET['ME-industry-interaction'])) {
                    include('ME-industry-interaction.php');
                }
                if (isset($_GET['ME-labs'])) {
                    include('ME-labs.php');
                }
                if (isset($_GET['ME-placements'])) {
                    include('ME-placements.php');
                }
                
                if (isset($_GET['ME-student-achievements'])) {
                    include('ME-student-achievements.php');
                }
                if (isset($_GET['ME-student-activities'])) {
                    include('ME-student-activities.php');
                }
                ?>
            </div>
        </div>

    </div>

    <?php include('includes/footer.php') ?>

    <?php include 'Includes/body_links.php' ?>

</body>

</html>