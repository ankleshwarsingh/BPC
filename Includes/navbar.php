<style>
    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        width: 100%;
        min-height: 100vh;
        background: #eee;
    }

    #header {
        background: linear-gradient(120deg,
                rgba(28, 28, 28, 1) 0%,
                rgba(28, 28, 28, 1) 13%,
                rgba(183, 0, 0, 1) 13%,
                rgba(183, 0, 0, 1) 100%);
        z-index: 999;
        transition: all 0.5s;
    }

    #header.fixed-top {
        position: fixed;
        top: 0;
        width: 100%;
        background: linear-gradient(120deg,
                rgba(28, 28, 28, 0.95) 0%,
                rgba(28, 28, 28, 0.95) 13%,
                rgba(183, 0, 0, 0.95) 13%,
                rgba(183, 0, 0, 0.95) 100%);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    }

    .navbar {
        padding: 0;
    }

    .navbar ul {
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex;
        flex-wrap: wrap;
        text-transform: uppercase;
    }

    .navbar a {
        display: flex;
        align-items: center;
        padding: 15px 10px;
        font-size: 14px !important;
        color: #fff;
        text-decoration: none;
        transition: 0.3s;
    }

    .navbar a:hover,
    .navbar .active {
        background: #cc1616;
        color: #fff;
    }

    .navbar .dropdown ul {
        display: block;
        position: absolute;
        top: calc(100% + 30px);
        left: 0;
        padding: 10px 0;
        background: #fff;
        opacity: 0;
        visibility: hidden;
        transition: 0.3s;
        box-shadow: 0 0 30px rgba(127, 137, 161, 0.25);
        z-index: 999;
    }

    .navbar .dropdown:hover>ul {
        opacity: 1;
        top: 100%;
        visibility: visible;
    }

    .navbar .dropdown ul li {
        position: relative;
        min-width: 200px;
    }

    .navbar .dropdown ul a {
        color: #191919;
        padding: 8px 16px;
    }

    .navbar .dropdown ul a:hover {
        background: #cc1616;
        color: #fff;
    }

    .navbar .dropdown ul .dropdown ul {
        top: 0;
        left: 100%;
        margin-left: 0;
    }

    /* For right-aligned submenus (when there's not enough space on the right) */
    .dropdown-menu-left {
        left: auto !important;
        right: 100% !important;
    }

    @media (max-width: 991px) {
        .navbar .dropdown ul .dropdown ul {
            position: static;
            left: 0;
            top: 0;
            box-shadow: none;
            margin-left: 15px;
        }
    }

    .navbar .dropdown ul .dropdown:hover>ul {
        display: block;
        opacity: 1;
        visibility: visible;
    }

    .mobile-nav-toggle {
        position: absolute;
        right: 20px;
        top: 50%;
        /* Centered by default */
        transform: translateY(-50%);
        z-index: 10001;
        font-size: 2rem;
        background: transparent;
        border: none;
        color: #fff;
    }

    @media (max-width: 991px) {
        .mobile-nav-toggle {
            display: block;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10001;
            background: transparent;
            border: none;
        }

        .mobile-nav-toggle.bi-x {
            margin-top: 30px !important;
            color: red;
        }

        .navbar ul {
            display: none;
        }

        .navbar-mobile {
            position: fixed;
            background: rgba(0, 0, 0, 0.9);
            top: 0;
            right: 0;
            left: 0;
            bottom: 0;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            padding: 20px 0;
            width: 100%;
        }

        .navbar-mobile ul {
            display: block;
            background: #fff;
            padding: 10px 20px;
            overflow-y: auto;
            width: 100%;
            text-align: center;
        }

        .navbar-mobile a {
            color: #191919;
            padding: 10px 20px;
            width: 100%;
            text-align: center;
            display: block;
        }

        .navbar-mobile .dropdown ul {
            position: static;
            display: none;
            background: #fff;
            box-shadow: none;
            margin-left: 10px;
            width: 100%;
        }

        .navbar-mobile .dropdown .dropdown-active {
            display: block;
            opacity: 1;
            visibility: visible;
            position: relative;
            top: 0;
            left: 0;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .navbar-mobile .dropdown ul {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
    }


    /* Ensure all nav links use flex in all screen sizes */
    .navbar a {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center;
    }

    .navbar a i {
        margin-left: 8px;
    }

    @media (max-width: 991px) {
        .navbar ul li a {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center;
        }

        .navbar ul li a i {
            margin-left: auto;
        }
    }
</style>
<!-- Topbar Start -->
<div
    class="topbar d-none d-md-block"
    style="
        background: linear-gradient(
          120deg,
          rgba(28, 28, 28, 1) 0%,
          rgba(28, 28, 28, 1) 27%,
          rgba(183, 0, 0, 1) 27%,
          rgba(183, 0, 0, 1) 100%
        );
      ">
    <nav class="navbar navbar-expand-lg py-1">
        <div class="container-fluid">
            <div class="logo">
                <a
                    href="#"
                    target="_blank"
                    class="fs-5 fw-bolder px-0 text-white bg-transparent text-decoration-none text-uppercase">Buddha Group of Institution</a>
            </div>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div
                class="collapse navbar-collapse"
                id="navbarNav"
                style="padding-left: 120px">
                <ul>
                    <li class="dropdown dropdown-lg" data-for="0">
                        <a href="#"><span>Student Welfare</span> </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="1">
                        <a href="#"><span>Human Resources</span> </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="2">
                        <a href="#"><span>IIC</span> </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="3">
                        <a href="#"><span>COE</span> </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="4">
                        <a href="IQAC-meeting.php" target="_blank"><span>IQAC</span>
                        </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="5">
                        <a href="#"><span>Startup & Entrepreneurship</span> </a>
                        <ul></ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<!-- Topbar Ends -->
<!-- Middle Section Start -->
<!-- Desktop and Tablet View -->
<section class="middle" style="background-color: #ffffff">
    <div class="container py-4 d-none d-md-block">
        <div class="row">
        <div class="col-md-1 d-flex align-items-center justify-content-center">
                <a href="index.php">
                    <img src="Images/logo.png" style="height: 130px; width: auto;" />
                </a>
            </div>
            <div class="col-md-10 text-center w-head fw-bolder">
                <h2 class="w-tsh text-danger fw-bold">
                    Buddha Polytechnic College , GIDA, Gorakhpur
                </h2>
                <h2 class="w-tsh text-danger fw-bold">
                    बुद्धा पॉलिटेक्निक कॉलेज, गीडा, गोरखपुर
                </h2>
                <h6 class="text-dark">
                Approved by AICTE, New Delhi and Affiliated to Board of Technical Education, Lucknow, U.P.
                    <span class="bg-warning px-2 text-dark">College Code - 4036
                    </span>
                </h6>
            </div>
            <div class="col-md-1 d-flex align-items-center justify-content-center">
                <a href="index.php">
                    <img src="Images/aicte.png" style="height: 110px; width: auto;" />
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile View -->
    <div
        class="container py-2 d-block d-md-none text-center"
        style="background-color: #ffffff">
        <div class="row align-items-center">
            <div class="col-3">
                <a href="index.php">
                    <img
                        src="Images/logo.png"
                        class="img-fluid w-logo"
                        style="max-width: 50px" />
                </a>
            </div>
            <div class="col-9 text-start">
                <h6 class="text-danger fw-bold m-0 text-center">
                    Buddha Polytechnic College  Gida, Gorakhpur,
                    <span class="bg-warning text-dark">&nbsp;Code-4036&nbsp; </span>
                </h6>
            </div>
        </div>
    </div>
</section>
<!-- Middle Section Ends -->
<!-- Header -->
<header id="header" class="d-flex align-items-center py-2">
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <div class="logo">
            <a href="https://www.bpc.ac.in/index.php" target="_blank" data-bs-toggle="tooltip" data-bs-placement="top" class="text-decoration-none text-light fs-3 fw-bold" title="Buddha Group of Institutions">BGI</a>
        </div>
        <i class="bi bi-list mobile-nav-toggle d-lg-none"></i>
        <nav id="navbar" class="navbar">
            <ul>
                <li><a class="nav-link scrollto" href="Index.php">Home</a></li>

                <!-- ABOUT US -->
                <li class="dropdown">
                    <a href="#"><span>About Us</span> <i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="AboutUs.php">Overview</a></li>
                        <li><a href="vision-mission.php">Vision & Mission</a></li>
                        <li class="dropdown">
                            <a href="#"><span>Messages</span><i class="bi bi-chevron-right"></i></a>
                            <ul>
                                <li><a href="Chairman.php">Chairman</a></li>
                                <li><a href="Secretary.php">Secretary</a></li>
                                <li><a href="CTO.php">Chief Technology Officer</a></li>
                                <li><a href="Director.php">Director</a></li>
                            </ul>
                        </li>
                        <li><a href="Administration.php">Administration</a></li>
                        <li><a href="board-of-governors.php">BOG: Board of Governance</a></li>
                        <li><a href="college-committee.php">College Committee</a></li>
                        <li><a href="Mandatory-Disclosures.php">Mandatory Disclosure</a></li>
                        <li class="dropdown">
                            <a href="#"><span>Affiliation</span><i class="bi bi-chevron-right"></i></a>
                            <ul>
                                <li><a href="AffiliationBTE.php">BTE</a></li>
                            </ul>
                        </li>
                        <li><a href="SOP.php" target="_blank">SOP: Standard Operating Plan</a></li>
                        <li><a href="OrganizationalStructure.php">Organizational Structure</a></li>
                        <li><a href="LocationCampus.php">Location & Campus</a></li>
                        <li><a href="IQAC-meeting.php" target="_blank">IQAC</a></li>
                        <li><a href="logo.php" target="_blank">BPC Logo</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="ServiceRules.php" target="_blank">Service Rules</a></li>
                    </ul>
                </li>

                <!-- ACADEMICS -->
                <li class="dropdown">
                    <a href="#"><span>Academics</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="Programmes.php">Programmes</a></li>
                        <li class="dropdown">
                            <a href="#">Departments<i class="bi bi-chevron-down"></i></a>
                            <ul>
                                <li><a href="ce.php?ce-vision-mission">CE</a></li>
                                <li><a href="cse.php?cse-vision-mission">CSE</a></li>
                                <li><a href="ee.php?ee-vision-mission">EE</a></li>
                                <li><a href="ME.php?ME-vision-mission">ME (Automobile)</a></li>
                                <li><a href="ME-Pro.php?ME-vision-mission">ME (Production)</a></li>
                            </ul>
                        </li>
                       
                        <li><a href="https://aktu.ac.in/bachelors-ordinance.html" target="_blank">Ordinances</a></li>
                        <li><a href="https://bteup.ac.in/webapp/SYLLABUS.aspx?type=17" target="_blank">Syllabus</a></li>
                        <li><a href="fee.php" target="_blank">Fee Structure</a></li>
                        <li><a href="College-Academic-calander-14-10-24.php" target="_blank">College Calendar</a></li>
                        <li><a href="University-Academic-Calander-2024-25.php" target="_blank">University Calendar</a></li>
                        <li><a href="ELearning.php">E-Learning</a></li>
                        <li><a href="MoU.php">MoU</a></li>
                    </ul>
                </li>

                <!-- R&D -->
                <li class="dropdown">
                    <a href="#"><span>Research & Development</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="ResearchProjects.php">Research Projects</a></li>
                        <li class="dropdown">
                            <a href="#">Research<i class="bi bi-chevron-down"></i></a>
                            <ul>
                                <li><a href="ResearchCell.php">Research Cell</a></li>
                                <li><a href="#">Patent</a></li>
                                <li><a href="AwardandAchievement.php">Awards & Achievements</a></li>
                                <li><a href="PaperPublication.php">Paper Publication</a></li>
                                <li><a href="NationalConference.php">National Conference</a></li>
                                <li><a href="NationalJournal.php">National Journal Of Engineering & Technology</a></li>
                                <li><a href="NationalSeminar.php">National Seminar</a></li>
                                <li><a href="Techyuva.php">Techyuva Model Competition</a></li>
                                <li><a href="ViewPublication.php">Paper Presentation</a></li>
                                <li><a href="#">Buddha Invention Center</a></li>
                                <li><a href="IncubationCell.php">Incubation Cell</a></li>
                                <li><a href="Museum.php">Buddha Museum</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <!-- FACILITIES -->
                <li class="dropdown">
                    <a href="#"><span>Facilities</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li class="dropdown">
                            <a href="#">Infrastructure <i class="bi bi-chevron-down"></i></a>
                            <ul>
                                <li><a href="Library.php">Library</a></li>
                                <li><a href="Sports.php">Sports</a></li>
                                <li><a href="Hostel.php">Hostel</a></li>
                                <li><a href="Mess.php">Mess</a></li>
                                <li><a href="Workshop.php">Workshop</a></li>
                                <li><a href="#">Classrooms</a></li>
                                <li><a href="LabApplied.php">Applied Science Lab Complex</a></li>
                                <li><a href="LabCE.php">Civil Lab Complex</a></li>
                                <li><a href="LabCSE.php">Computer Lab Complex</a></li>
                                <li><a href="LabEE.php">Electrical Lab Complex</a></li>
                                <li><a href="LabECE.php">ELECTRONICS & COMMUNICATION Lab Complex</a></li>
                                <li><a href="LabME.php">Mechanical Lab Complex</a></li>
                                <li><a href="ConferenceHall.php">Conference Hall</a></li>
                                <li><a href="SeminarHall.php">Seminar Hall</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#">Other Facilities <i class="bi bi-chevron-down"></i></a>
                            <ul>
                                <li><a href="Canteen.php">Cafeteria</a></li>
                                <li><a href="Guest_House.php">Guest House</a></li>
                                <li><a href="BankATM.php">Bank ATM</a></li>
                                <li><a href="Transportation.php">Transportation</a></li>
                                <li><a href="Security.php">Security</a></li>
                                <li><a href="BPCStage.php">BPC STAGE</a></li>
                                <li><a href="Euphony.php">Euphony (BPC MUSICAL BAND)</a></li>
                                <li><a href="TvRoom.php">T.V. Room</a></li>
                                <li><a href="GYM.php">GYM</a></li>
                                <li><a href="BuddhaBazaar.php">Buddha Bazaar</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <!-- SKILL DEV -->
                <li class="dropdown">
                    <a href="#"><span>Skill Development</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="SkillEnhancement.php">Buddha Skill Enhancement Programme</a></li>
                        <li><a href="EnglishChaupal.php">English Chaupal</a></li>
                        <li><a href="#">Gyandeep Summer Training</a></li>
                        <li><a href="GateClasses.php">Gate-Classes</a></li>
                        <li><a href="#">Tech-Edge</a></li>
                        <li><a href="#">Career Counselling</a></li>
                        <li><a href="#">GATE Result</a></li>
                    </ul>
                </li>

                <!-- PLACEMENT -->
                <li class="dropdown">
                    <a href="#"><span>Placement</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="placement-cell.php">Overview</a></li>
                        <li><a href="Placement-policy.php" target="_blank">Placement Policy</a></li>
                        <li><a href="#">Recruiters</a></li>
                        <li><a href="View_PlacedStudentManagement.php">Placement Statistics</a></li>
                        <li><a href="#">Alumni Meet</a></li>
                        <li><a href="pdf/SampleCV.doc" target="_blank">Resume Template</a></li>
                    </ul>
                </li>

                <!-- EXAMINATION -->
                <li class="dropdown">
                    <a href="#"><span>Examination</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="examination.php" target="_blank">Examination Manual</a></li>
                        <li><a href="index.php">Examination Notices</a></li>
                        <li><a href="https://nad.digitallocker.gov.in/students" target="_blank">DigiLocker NAD</a></li>
                        <li><a href="https://erp.aktu.ac.in/" target="_blank">Degree/Migration</a></li>
                    </ul>
                </li>

                <!-- CAREERS -->
                <li class="dropdown">
                    <a href="#"><span>Careers</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="index.php">Faculty Positions</a></li>
                        <li><a href="index.php">Non-Teaching Positions</a></li>
                    </ul>
                </li>


                <li class="dropdown"><a href="#"><span>What's New</span> <i class="bi bi-chevron-down"></i></a>
                    <ul class="w-ddl-end">
                        <li><a href="NewsDetails.php">News <i class="bx bx-news me-2"></i></a></li>
                        <li><a href="NoticeDetails.php">Notice <i class="bx bx-star  me-2"></i></a></li>
                        <li><a href="videos.php">Videos Gallery <i class="bx bi-camera-reels-fill  me-2"></i></a></li>
                        <li><a href="gallery.php">Photo Gallery <i class="bx bx-image  me-2"></i></a></li>
                        <li><a href="ImportantLinks.php">Important Links <i class="bx bx-link-alt  me-2"></i></a></li>
                        <li><a href="mediaCoverage.php">Media Coverage <i class="bx bi bi-globe  me-2"></i></a></li>
                        <li><a href="Events.php">Events <i class="bx bx-calendar-event  me-2"></i></a></li>

                        <li><a href="Grivance.php">Grievance Form <i class="bx bx-box    me-2"></i></a></li>
                        <li><a href="AntiRagging.php">Anti Ragging <i class="bx bxs-flag-checkered  me-2"></i></a></li>

                        <hr />


                    </ul>
                </li>

                <li><a class="nav-link scrollto" href="Contact_Us.php"><i class="bx bxs-phone-call fs-3"></i></a></li>
            </ul>
            </li>
            </ul>
        </nav>
    </div>
</header>

<div class=" container-fluid bg-dark pt-2">
    <marquee id="m5" behavior="ALTERNATE" scrollamount="3" scrolldelay="0" scrollspeed="300" onmouseout="this.start();" onmouseover="this.stop();" style="border-width: 0px; border-style: solid; width: 100%;" class="p-0 m-0">
        <a id="Repeater_scroll_HyperLink1_0" class="w-txt-14 text-white me-5 text-decoration-none" href="Index.php">
            <img src="Images/new.gif" style="width: 22px" />
            2nd IEEE INTERNATIONAL CONFERENCE ON IoT, COMMUNICATION AND AUTOMATION TECHNOLOGY (ICICAT 2024)</a>



        &nbsp;
        <a id="Repeater_scroll_HyperLink1_0" class="w-txt-14 text-white me-5 text-decoration-none" href="#" target="_blank">SOCIETY RESOLUTION</a>


        &nbsp;
        <a id="Repeater_scroll_HyperLink1_1" class="w-txt-14 text-white me-5 text-decoration-none" href="https://forms.gle/RdxEuGGvtMzMszVk6" target="_blank">LOA AND EOA</a>

        <img id="Repeater_scroll_Image1_2" src="Images/new.gif" style="height:7px;width:22px;" />
        &nbsp;
        <a id="Repeater_scroll_HyperLink1_2" class="w-txt-14 text-white me-5 text-decoration-none" href="NewsContent/BPC_120624052153.pdf" target="_blank">WALK IN INTERVIEW FOR FACULTY POSITIONS</a>

    </marquee>

</div>
<!-- Scripts -->
<script>
    (function() {
        "use strict";

        const select = (el, all = false) =>
            all ? [...document.querySelectorAll(el)] : document.querySelector(el);

        const on = (type, el, listener, all = false) => {
            let selectEl = select(el, all);
            if (selectEl) {
                if (all)
                    selectEl.forEach((e) => e.addEventListener(type, listener));
                else selectEl.addEventListener(type, listener);
            }
        };

        const onscroll = (el, listener) =>
            el.addEventListener("scroll", listener);

        let header = select("#header");
        let headerOffset = header.offsetTop;

        const headerFixed = () => {
            if (window.scrollY >= headerOffset) header.classList.add("fixed-top");
            else header.classList.remove("fixed-top");
        };

        window.addEventListener("load", headerFixed);
        onscroll(document, headerFixed);

        on("click", ".mobile-nav-toggle", function() {
            select("#navbar").classList.toggle("navbar-mobile");
            this.classList.toggle("bi-list");
            this.classList.toggle("bi-x");
        });

        // Modified event listener to toggle the dropdown on mobile
        on(
            "click",
            ".navbar .dropdown > a, .navbar .dropdown .dropdown > a",
            function(e) {
                if (select("#navbar").classList.contains("navbar-mobile")) {
                    e.preventDefault();
                    const submenu = this.nextElementSibling;
                    const parentLi = this.parentElement;

                    // If the submenu is already open, close it
                    if (submenu && submenu.classList.contains("dropdown-active")) {
                        submenu.classList.remove("dropdown-active");
                    } else {
                        // Close all other submenus first
                        const siblings =
                            parentLi.parentElement.querySelectorAll(".dropdown-active");
                        siblings.forEach((el) => {
                            el.classList.remove("dropdown-active");
                        });

                        // Open the clicked submenu
                        if (submenu) {
                            submenu.classList.add("dropdown-active");

                            // Detect space and flip if needed
                            const submenuRect = submenu.getBoundingClientRect();
                            const windowWidth = window.innerWidth;

                            // Check if the submenu goes beyond the right edge of the window
                            if (submenuRect.right > windowWidth) {
                                submenu.classList.add("dropdown-menu-left");
                            } else {
                                submenu.classList.remove("dropdown-menu-left");
                            }
                        }
                    }
                }
            },
            true
        );

        // Optional: Handle hover on desktop to adjust submenu positioning
        on(
            "mouseenter",
            ".navbar .dropdown",
            function() {
                const submenu = this.querySelector("ul");
                if (submenu) {
                    const rect = submenu.getBoundingClientRect();
                    const windowWidth = window.innerWidth;

                    // Ensure submenu opens to the left if there's no space on the right
                    if (rect.right > windowWidth) {
                        submenu.classList.add("dropdown-menu-left");
                    } else {
                        submenu.classList.remove("dropdown-menu-left");
                    }
                }
            },
            true
        );
        window.addEventListener("scroll", function() {
            var mobileNavToggle = document.querySelector(".mobile-nav-toggle");

            if (window.scrollY > 0) {
                mobileNavToggle.style.marginTop = "8px"; // Change margin-top when scrolling
            } else {
                mobileNavToggle.style.marginTop = "70px"; // Default margin when at the top
            }
        });

    })();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="Includes/script.js"></script>
<!-- End Header -->