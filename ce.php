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
            <?php include 'ce-sidebar.php'; ?>
            <div class="col-lg-9 ms-auto p-4 overflow-hidden">

                <?php
                if (isset($_GET['ce-vision-mission'])) {
                    include('ce-vision-mission.php');
                }
                if (isset($_GET['ce-peo'])) {
                    include('ce-peo.php');
                }
                if (isset($_GET['ce-pos'])) {
                    include('ce-pos.php');
                }
                if (isset($_GET['ce-pso'])) {
                    include('ce-pso.php');
                }
                if (isset($_GET['ce-hod'])) {
                    include('ce-hod.php');
                }
                if (isset($_GET['ce-faculty'])) {
                    include('ce-faculty.php');
                }
                if (isset($_GET['ce-syllabus'])) {
                    include('ce-syllabus.php');
                }
                if (isset($_GET['ce-newsletter'])) {
                    include('ce-newsletter.php');
                }
                if (isset($_GET['ce-achievements'])) {
                    include('ce-achievements.php');
                }
                if (isset($_GET['ce-departmental-achievements'])) {
                    include('ce-departmental-achievements.php');
                }
                if (isset($_GET['ce-departmental-society'])) {
                    include('ce-departmental-society.php');
                }
                if (isset($_GET['ce-departmental-activities'])) {
                    include('ce-departmental-activities.php');
                }
                if (isset($_GET['ce-society-pinnacle'])) {
                    include('ce-society-pinnacle.php');
                }
                if (isset($_GET['ce-industry-interaction'])) {
                    include('ce-industry-interaction.php');
                }
                if (isset($_GET['ce-labs'])) {
                    include('ce-labs.php');
                }
                if (isset($_GET['ce-placements'])) {
                    include('ce-placements.php');
                }
                
                if (isset($_GET['ce-student-achievements'])) {
                    include('ce-student-achievements.php');
                }
                if (isset($_GET['ce-student-activities'])) {
                    include('ce-student-activities.php');
                }
                ?>
            </div>
        </div>

    </div>

    <?php include('includes/footer.php') ?>

    <?php include 'Includes/body_links.php' ?>
</body>

</html>