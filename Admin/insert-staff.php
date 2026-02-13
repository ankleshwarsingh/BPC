<?php
// Database connection
include 'db.php';

// Insert details if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $phd = $_POST['phd'];
    $pg = $_POST['pg'];
    $ug = $_POST['ug'];
    $national_journal = $_POST['national_journal'];
    $international_journal = $_POST['international_journal'];
    $phd_national_details = $_POST['phd_national_details'];
    $phd_international_details = $_POST['phd_international_details'];
    $papers = $_POST['papers'];
    $projects = $_POST['projects'];
    $patents = $_POST['patents'];
    $memberships = $_POST['memberships'];
    $consultancy = $_POST['consultancy'];
    $awards = $_POST['awards'];
    $grants = $_POST['grants'];

    $sql = "INSERT INTO mba_faculty_details (name, designation, department, phd_qualification, pg_qualification, ug_qualification, national_journal_papers, international_journal_papers, phd_national_details, phd_international_details, papers_published, projects_guided, patents, memberships, consultancy, awards, research_grants) 
    VALUES ('$name', '$designation', '$department', '$phd', '$pg', '$ug', '$national_journal', '$international_journal', '$phd_national_details', '$phd_international_details', '$papers', '$projects', '$patents', '$memberships', '$consultancy', '$awards', '$grants')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('New record inserted successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            /* padding: 20px; */
        }
        .container {
            max-width: 600px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin: auto;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Insert Faculty Details</h2>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="designation" placeholder="Designation" required>
            <input type="text" name="department" placeholder="Department" required>
            <input type="text" name="phd" placeholder="Ph.D Qualification" required>
            <input type="text" name="pg" placeholder="PG Qualification" required>
            <input type="text" name="ug" placeholder="UG Qualification" required>
            <textarea name="national_journal" placeholder="National Journal Papers" required></textarea>
            <textarea name="international_journal" placeholder="International Journal Papers" required></textarea>
            <textarea name="phd_national_details" placeholder="Ph.D National Details" required></textarea>
            <textarea name="phd_international_details" placeholder="Ph.D International Details" required></textarea>
            <textarea name="papers" placeholder="Papers Published" required></textarea>
            <textarea name="projects" placeholder="Projects Guided" required></textarea>
            <textarea name="patents" placeholder="Patents" required></textarea>
            <textarea name="memberships" placeholder="Memberships" required></textarea>
            <textarea name="consultancy" placeholder="Consultancy Activities" required></textarea>
            <textarea name="awards" placeholder="Awards" required></textarea>
            <textarea name="grants" placeholder="Research Grants" required></textarea>
            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>
