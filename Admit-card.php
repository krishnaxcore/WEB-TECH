<?php require_once __DIR__ . '/includes/functions.php'; require_student(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admit Card | GCET Jammu</title>
    <link rel="stylesheet" href="style2.css">
<link rel="stylesheet" href="assets/project.css">
</head>

<body>

    <header class="site-header">
        <div class="container header-top">
            <div>
                <h1>GCET Jammu</h1>
                <p>Student Portal</p>
            </div>
        </div>
    </header>

    <nav class="exam-navbar">
        <div class="container exam-nav-links">
            <a href="student-profile.php">Home</a>
            <a href="admission.php">Admission Form</a>
            <a href="exam-form.php">Exam Form</a>
            <a href="Admit-card.php" class="active">Admit Card</a>
            <a href="Result.php">Results</a>
            <a href="student-login.php">Logout</a>
        </div>
    </nav>

    <main class="exam-container">
        <div class="exam-heading">
            <p>GCET STUDENT PORTAL</p>
            <h2>Examination Admit Card</h2>
            <span>Sample admit card for the student website project</span>
        </div>

        <section class="admit-card">
            <div class="admit-card-header">
                <div class="admit-logo">GCET</div>
                <div>
                    <h2>GCET Jammu</h2>
                    <p>Government College of Engineering & Technology</p>
                    <h3>EXAMINATION ADMIT CARD</h3>
                </div>
            </div>

            <div class="admit-session">
                END SEMESTER EXAMINATION · 2026–2027
            </div>

            <div class="admit-student-details">
                <div class="admit-details-grid">
                    <p><strong>Student Name:</strong> Krishna Sharma</p>
                    <p><strong>Roll Number:</strong> 23CSE101</p>
                    <p><strong>Student ID:</strong> GCET2024CSE101</p>
                    <p><strong>Programme:</strong> B.Tech</p>
                    <p><strong>Branch:</strong> Computer Engineering</p>
                    <p><strong>Semester:</strong> 4th Semester</p>
                    <p><strong>Exam Session:</strong> 2026–2027</p>
                    <p><strong>Exam Centre:</strong> GCET Jammu</p>
                </div>

                <div class="admit-photo">
                    <img src="admit.png" alt="Student Photo">
                    <span>Student Photograph</span>
                </div>
            </div>

            <h3 class="admit-table-title">Examination Schedule</h3>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Subject</th>
                            <th>Exam Date</th>
                            <th>Timing</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Web Technology</td>
                            <td>10 Nov 2026</td>
                            <td>10 AM – 1 PM</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Database Management System</td>
                            <td>13 Nov 2026</td>
                            <td>10 AM – 1 PM</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Operating System</td>
                            <td>16 Nov 2026</td>
                            <td>10 AM – 1 PM</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Computer Networks</td>
                            <td>19 Nov 2026</td>
                            <td>10 AM – 1 PM</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Software Engineering</td>
                            <td>22 Nov 2026</td>
                            <td>10 AM – 1 PM</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="admit-instructions">
                <h3>Important Instructions</h3>
                <ol>
                    <li>Bring your college identity card along with this admit card.</li>
                    <li>Reach the examination centre before the reporting time.</li>
                    <li>Follow the examination rules and instructions.</li>
                    <li>Verify your personal details before printing.</li>
                </ol>
            </div>

            <p class="demo-notice">
                DEMO ONLY — This is a sample college project page, not an official admit card.
                Exam dates and timings are illustrative.
            </p>

            <div class="exam-buttons no-print">
                <button type="button" class="exam-submit" onclick="window.print()">
                    Print Admit Card
                </button>
            </div>
        </section>
    </main>

    <footer class="exam-footer">
        <p>© 2026 GCET Jammu | Student Portal</p>
    </footer>

</body>

</html>