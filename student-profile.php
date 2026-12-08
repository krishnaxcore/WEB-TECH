<?php require_once __DIR__ . '/includes/functions.php'; require_student(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GCET Jammu | Student Dashboard</title>

    <link rel="stylesheet" href="style2.css">
<link rel="stylesheet" href="assets/project.css">
</head>

<body>

    

    <header class="dashboard-header">

        <div class="dashboard-container">

            <div class="college-logo-area">

                <div class="college-logo">
                    GCET
                </div>

                <div>
                    <h2>GCET Jammu</h2>
                    <p>Student Portal</p>
                </div>

            </div>

        </div>

    </header>


    

    <nav class="dashboard-nav">

        <div class="dashboard-container nav-menu">

            <a href="student-profile.php" class="active">
                🏠 Home
            </a>

            <a href="admission.php">
                📝 Admission Form
            </a>

            <a href="exam-form.php">
                📄 Exam Form
            </a>

            <a href="Admit-card.php">
                🎫 Admit Card
            </a>

            <a href="Result.php">
                🏅 Results
            </a>

            <a href="student-logout.php">
                Logout
            </a>

        </div>

    </nav>


    

    <main class="dashboard-container dashboard-main">


        

        <div class="update-message">

            <span>●</span>

            Academic record updated: 06 Oct 2026, 02:30 PM

        </div>


        

        <div class="welcome-section">

            <p class="batch-title">
                BATCH-2025 · 3RD SEMESTER · 2025–2029
            </p>

            <h1>
                Welcome back, <?php echo e($_SESSION['student_name'] ?? 'Student'); ?>
            </h1>

            <p>
                Bachelor of Technology · 23CSE101
            </p>

        </div>


        

        <section class="dashboard-info-card">


            <div class="info-item">

                <div class="info-icon">
                    💻
                </div>

                <div>
                    <small>Your branch</small>

                    <h3>CSE</h3>

                    <p>
                        Computer Science and Engineering
                    </p>
                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    🎓
                </div>

                <div>
                    <small>Your semester</small>

                    <h3>3rd Semester</h3>

                    <p>
                        Academic session 2026-27
                    </p>
                </div>

            </div>


            <div class="info-item">

                <div class="info-icon">
                    ✓
                </div>

                <div>
                    <small>Your programme</small>

                    <h3>BTECH</h3>

                    <p>
                        Bachelor of Technology
                    </p>
                </div>

            </div>


        </section>


        

        <section class="academic-dashboard">

            <div class="section-heading">

                <p>ACADEMIC RECORD</p>

                <h2>Overall Performance</h2>

            </div>


            <div class="performance-cards">


                <div class="performance-card">

                    <small>Overall CGPA</small>

                    <h2>8.60</h2>

                    <p>Excellent</p>

                </div>


                <div class="performance-card">

                    <small>Current SGPA</small>

                    <h2>8.90</h2>

                    <p>3rd Semester</p>

                </div>


                <div class="performance-card">

                    <small>Attendance</small>

                    <h2>92%</h2>

                    <p>Good Standing</p>

                </div>


                <div class="performance-card">

                    <small>Academic Status</small>

                    <h2>PASS</h2>

                    <p>No Backlogs</p>

                </div>


            </div>

        </section>


        

        <section class="dashboard-section">

            <div class="section-heading">

                <p>STUDENT INFORMATION</p>

                <h2>Profile Details</h2>

            </div>


            <div class="details-grid">


                <div>
                    <span>Student Name</span>
                    <strong><?php echo e($_SESSION['student_name'] ?? 'Student'); ?></strong>
                </div>


                <div>
                    <span>Student ID</span>
                    <strong><?php echo e($_SESSION['student_id'] ?? ''); ?></strong>
                </div>


                <div>
                    <span>Roll Number</span>
                    <strong>23CSE101</strong>
                </div>


                <div>
                    <span>Email</span>
                    <strong>krishna.sharma@gcet.edu.in</strong>
                </div>


                <div>
                    <span>Mobile</span>
                    <strong>9876543210</strong>
                </div>


                <div>
                    <span>Section</span>
                    <strong>A</strong>
                </div>


                <div>
                    <span>Admission Year</span>
                    <strong>2025</strong>
                </div>


                <div>
                    <span>Batch</span>
                    <strong>2025-2029</strong>
                </div>


            </div>

        </section>


        

        <section class="dashboard-section">

            <div class="section-heading">

                <p>ACADEMIC RECORD</p>

                <h2>Semester Performance</h2>

            </div>


            <div class="table-box">

                <table>

                    <tr>
                        <th>Semester</th>
                        <th>SGPA</th>
                        <th>Status</th>
                    </tr>


                    <tr>
                        <td>1st Semester</td>
                        <td>8.20</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>


                    <tr>
                        <td>2nd Semester</td>
                        <td>8.50</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>


                    <tr>
                        <td>3rd Semester</td>
                        <td>8.90</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>


                </table>

            </div>

        </section>


        

        <section class="dashboard-section">

            <div class="section-heading">

                <p>RESULT</p>

                <h2>Latest Semester Result</h2>

            </div>


            <div class="table-box">

                <table>

                    <tr>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Grade</th>
                    </tr>


                    <tr>
                        <td>Web Technology</td>
                        <td>88</td>
                        <td>A+</td>
                    </tr>


                    <tr>
                        <td>Data Structures</td>
                        <td>84</td>
                        <td>A</td>
                    </tr>


                    <tr>
                        <td>Database Management System</td>
                        <td>86</td>
                        <td>A</td>
                    </tr>


                    <tr>
                        <td>Operating System</td>
                        <td>82</td>
                        <td>A</td>
                    </tr>


                    <tr>
                        <td>Computer Networks</td>
                        <td>91</td>
                        <td>A+</td>
                    </tr>


                </table>

            </div>

        </section>


        

        <footer class="dashboard-footer">

            <p>
                © 2026 GCET Jammu · Student Portal
            </p>

        </footer>


    </main>

</body>

</html>