<?php require_once __DIR__ . '/includes/functions.php'; require_student(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results | GCET Jammu</title>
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
            <a href="Admit-card.php">Admit Card</a>
            <a href="Result.php" class="active">Results</a>
            <a href="student-login.php">Logout</a>
        </div>
    </nav>

    <main class="exam-container">
        <div class="exam-heading">
            <p>GCET STUDENT PORTAL</p>
            <h2>Academic Results</h2>
            <span>Semester-wise academic performance</span>
        </div>

        <section class="result-profile">
            <div class="result-avatar">RS</div>
            <div>
                <h2>Krishna Sharma</h2>
                <p><strong>Roll Number:</strong> 23CSE101</p>
                <p><strong>Student ID:</strong> GCET2024CSE101</p>
                <p><strong>Programme:</strong> B.Tech Computer Engineering</p>
            </div>
        </section>

        <section class="result-summary">
            <div class="result-stat">
                <span>Overall CGPA</span>
                <h2>8.60</h2>
            </div>
            <div class="result-stat">
                <span>Latest SGPA</span>
                <h2>8.90</h2>
            </div>
            <div class="result-stat">
                <span>Result Status</span>
                <h2 class="result-pass">PASS</h2>
            </div>
        </section>

        <section class="exam-section">
            <h3>Semester-wise Results</h3>
            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>Semester</th>
                            <th>SGPA</th>
                            <th>Credits</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1st Semester</td>
                            <td>8.20</td>
                            <td>22</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                        <tr>
                            <td>2nd Semester</td>
                            <td>8.50</td>
                            <td>22</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                        <tr>
                            <td>3rd Semester</td>
                            <td>8.90</td>
                            <td>23</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                        <tr>
                            <td>4th Semester</td>
                            <td>8.80</td>
                            <td>23</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="exam-section">
            <h3>4th Semester Subject Results</h3>
            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Maximum Marks</th>
                            <th>Marks Obtained</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Web Technology</td>
                            <td>100</td>
                            <td>88</td>
                            <td>A+</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                        <tr>
                            <td>Database Management System</td>
                            <td>100</td>
                            <td>84</td>
                            <td>A</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                        <tr>
                            <td>Operating System</td>
                            <td>100</td>
                            <td>86</td>
                            <td>A</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                        <tr>
                            <td>Computer Networks</td>
                            <td>100</td>
                            <td>91</td>
                            <td>A+</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                        <tr>
                            <td>Software Engineering</td>
                            <td>100</td>
                            <td>82</td>
                            <td>A</td>
                            <td><span class="result-pass">PASS</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="result-total">
                <span>Total Marks: <strong>431 / 500</strong></span>
                <span>Percentage: <strong>86.2%</strong></span>
            </div>
        </section>

        <p class="demo-notice">
            DEMO ONLY — All student details, grades, marks and CGPA on this page
            are illustrative sample data, not official academic records.
        </p>

        <div class="exam-buttons no-print">
            <button type="button" class="exam-submit" onclick="window.print()">
                Print Result
            </button>
        </div>
    </main>

    <footer class="exam-footer">
        <p>© 2026 GCET Jammu | Student Portal</p>
    </footer>

</body>

</html>