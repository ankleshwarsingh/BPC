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
            <?php include 'cse-sidebar.php'; ?>
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">

                <?php
                if (isset($_GET['cse-vision-mission'])) {
                    include('cse-vision-mission.php');
                }
                if (isset($_GET['cse-peo'])) {
                    include('cse-peo.php');
                }
                if (isset($_GET['cse-pso'])) {
                    include('cse-pso.php');
                }
                if (isset($_GET['cse-pos'])) {
                    include('cse-pos.php');
                }
                if (isset($_GET['cse-hod'])) {
                    include('cse-hod.php');
                }
                if (isset($_GET['cse-faculty'])) {
                    include('cse-faculty.php');
                }
                if (isset($_GET['cse-syllabus'])) {
                    include('cse-syllabus.php');
                }
                if (isset($_GET['cse-newsletter'])) {
                    include('cse-newsletter.php');
                }
                if (isset($_GET['cse-achievements'])) {
                    include('cse-achievements.php');
                }
                if (isset($_GET['cse-departmental-achievements'])) {
                    include('cse-departmental-achievements.php');
                }
                if (isset($_GET['cse-departmental-society'])) {
                    include('cse-departmental-society.php');
                }
                if (isset($_GET['cse-departmental-activities'])) {
                    include('cse-departmental-activities.php');
                }
                if (isset($_GET['cse-society-pinnacle'])) {
                    include('cse-society-pinnacle.php');
                }
                if (isset($_GET['cse-industry-interaction'])) {
                    include('cse-industry-interaction.php');
                }
                if (isset($_GET['cse-labs'])) {
                    include('cse-labs.php');
                }
                if (isset($_GET['cse-placements'])) {
                    include('cse-placements.php');
                }
                
                if (isset($_GET['cse-student-achievements'])) {
                    include('cse-student-achievements.php');
                }
                if (isset($_GET['cse-student-activities'])) {
                    include('cse-student-activities.php');
                }
                ?>
            </div>
        </div>

    </div>

    <?php include('includes/footer.php') ?>

    <?php include 'Includes/body_links.php' ?>
</body>

</html>