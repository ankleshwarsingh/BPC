<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AICTE EOA 2024-2025 - BPC</title>
    <link href="Includes/styles.css" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="Images/logo.png">
    <?php include 'Includes/head_links.php' ?>
    <style>
        /* Style for the logo container with background color */
        .logo-container {
            background-color: #ffffff; /* White background */
            padding: 20px; /* Optional padding */
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            box-sizing: border-box;
        }

        /* Responsive styling for the embedded logo */
        .logo-container img {
            width: 100%;
            max-width: 800px; /* Maximum width for larger screens */
            height: auto; /* Keeps the aspect ratio of the image */
        }

        /* Adjust padding and container width for smaller screens */
        @media (max-width: 768px) {
            .logo-container {
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <?php include 'Includes/navbar.php' ?>

    <div class="logo-container">
        <img src="Images/logo.png" alt="Logo Image" />
    </div>

    <?php include 'Includes/footer.php' ?>
    <?php include 'Includes/body_links.php' ?>
</body>

</html>
