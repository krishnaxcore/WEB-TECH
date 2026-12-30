<?php
require_once __DIR__ . '/includes/functions.php'; require_student();
$q=$pdo->prepare('SELECT s.id,s.student_id,s.full_name,s.roll_number,s.course,a.branch,a.semester,a.academic_session FROM students s LEFT JOIN student_academics a ON a.student_db_id=s.id WHERE s.id=?');$q->execute([$_SESSION['student_db_id']]);$student=$q->fetch();
if(!$student){header('Location: student-login.php');exit;}
$semester=$student['semester']?:'';$session=$student['academic_session']?:'';$schedule=[];
if($semester && $session){$q=$pdo->prepare('SELECT subject,exam_date,timing,exam_centre FROM exam_schedule WHERE course=? AND semester=? AND academic_session=? ORDER BY exam_date');$q->execute([$student['course'],$semester,$session]);$schedule=$q->fetchAll();}
?>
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
        <div class="container exam-nav-links"><a href="student-profile.php">Home</a><a href="admission.php">Admission
                Form</a><a href="exam-form.php">Exam Form</a><a href="Admit-card.php" class="active">Admit Card</a><a
                href="Result.php">Results</a><a href="student-logout.php">Logout</a></div>
    </nav>
    <main class="exam-container">
        <div class="exam-heading">
            <p>GCET STUDENT PORTAL</p>
            <h2>Examination Admit Card</h2><span>Published examination schedule</span>
        </div>
        <section class="admit-card">
            <div class="admit-card-header">
                <div class="admit-logo">GCET</div>
                <div>
                    <h2>GCET Jammu</h2>
                    <p>Government College of Engineering &amp; Technology</p>
                    <h3>EXAMINATION ADMIT CARD</h3>
                </div>
            </div>
            <div class="admit-session"><?=e($session?:'Exam session not assigned')?> —
                <?=e($semester?:'Semester not assigned')?></div>
            <div class="admit-student-details">
                <div class="admit-details-grid">
                    <p><strong>Student Name:</strong> <?=e($student['full_name'])?></p>
                    <p><strong>Roll Number:</strong> <?=e($student['roll_number'])?></p>
                    <p><strong>Student ID:</strong> <?=e($student['student_id'])?></p>
                    <p><strong>Programme:</strong> <?=e($student['course'])?></p>
                    <p><strong>Branch:</strong> <?=e($student['branch']?:'Not assigned')?></p>
                    <p><strong>Semester:</strong> <?=e($semester?:'Not assigned')?></p>
                    <p><strong>Exam Session:</strong> <?=e($session?:'Not assigned')?></p>
                    <p><strong>Exam Centre:</strong> <?=e($schedule[0]['exam_centre']??'Not published')?></p>
                </div>
                <div class="admit-photo"><img src="admit.png" alt="Student illustration"><span>Student Photograph</span>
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
                    <tbody><?php foreach($schedule as $i=>$r): ?><tr>
                            <td><?=e($i+1)?></td>
                            <td><?=e($r['subject'])?></td>
                            <td><?=e(date('d M Y',strtotime($r['exam_date'])))?></td>
                            <td><?=e($r['timing'])?></td>
                        </tr><?php endforeach; ?><?php if(!$schedule): ?><tr>
                            <td colspan="4">Admit card schedule has not been published for your course, semester and
                                session.</td>
                        </tr><?php endif; ?></tbody>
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
            <p class="demo-notice">PROJECT DEMONSTRATION — This page displays records entered by the website
                administrator. It is not an official GCET admit card.</p>
            <div class="exam-buttons no-print"><button type="button" class="exam-submit" onclick="window.print()">Print
                    Admit Card</button></div>
        </section>
    </main>
    <footer class="exam-footer">
        <p>© 2026 GCET Jammu | Student Portal</p>
    </footer>
</body>

</html>