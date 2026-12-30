<?php require_once __DIR__ . '/includes/functions.php'; require_student();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 try { verify_csrf();
  $exam_type=post_string('exam_type',80); $semester=post_string('semester',30); $session=post_string('academic_session',20); $centre=post_string('exam_centre',120); $roll=post_string('roll_number',30); $course=post_string('course',120); $section=post_string('section',5); $mobile=post_string('mobile',20); $subjects=$_POST['subjects']??[];
  $allowed=['Web Technology','Database Management System','Operating System','Computer Networks','Software Engineering'];
  if (!in_array($exam_type,['End Semester Examination','Mid Semester Examination','Backlog Examination'],true) || !in_array($semester,['1st Semester','2nd Semester','3rd Semester','4th Semester','5th Semester','6th Semester','7th Semester','8th Semester'],true) || !in_array($session,['2025-26','2026-27'],true) || !in_array($centre,['GCET Jammu','GCET Main Campus'],true)) throw new RuntimeException('Please select valid examination details.');
  if (!is_array($subjects) || count($subjects)<1 || count(array_diff($subjects,$allowed))>0) throw new RuntimeException('Select at least one valid subject.');
  $st=$pdo->prepare('INSERT INTO exam_applications (student_id,exam_type,semester,academic_session,exam_centre,roll_number,course,section,mobile,subjects_json) VALUES (?,?,?,?,?,?,?,?,?,?)');
  $st->execute([$_SESSION['student_id'],$exam_type,$semester,$session,$centre,$roll,$course,$section,$mobile,json_encode(array_values($subjects))]);
  flash('success','Examination form submitted successfully.'); header('Location: exam-form.php'); exit;
 } catch(Throwable $ex) { flash('error',$ex instanceof PDOException?'Could not save the examination form. Please try again.':$ex->getMessage()); }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Exam Form | GCET Jammu</title>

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

            <a href="student-profile.php">
                🏠 Home
            </a>

            <a href="admission.php">
                📝 Admission Form
            </a>

            <a href="exam-form.php" class="active">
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


    

    <main class="dashboard-container admission-main">

        <div class="form-heading">

            <p>STUDENT PORTAL</p>

            <h1>Examination Form</h1>

            <span>
                Fill the examination form carefully before submission.
            </span>

        </div>


        <?php show_flash(); ?>
<form id="examForm" method="post">
<input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">


           

            <section class="form-section">

                <div class="section-heading">

                    <p>01 · EXAMINATION DETAILS</p>

                    <h2>Exam Information</h2>

                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label>Examination Type *</label>

                        <select name="exam_type" required>

                            <option value="">
                                Select Examination
                            </option>

                            <option>
                                End Semester Examination
                            </option>

                            <option>
                                Mid Semester Examination
                            </option>

                            <option>
                                Backlog Examination
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Semester *</label>

                        <select name="semester" required>

                            <option value="">
                                Select Semester
                            </option>

                            <option>1st Semester</option>
                            <option>2nd Semester</option>
                            <option>3rd Semester</option>
                            <option>4th Semester</option>
                            <option>5th Semester</option>
                            <option>6th Semester</option>
                            <option>7th Semester</option>
                            <option>8th Semester</option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Academic Session *</label>

                        <select name="academic_session" required>

                            <option value="">
                                Select Session
                            </option>

                            <option>2025-26</option>
                            <option>2026-27</option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Exam Centre *</label>

                        <select name="exam_centre" required>

                            <option value="">
                                Select Centre
                            </option>

                            <option>
                                GCET Jammu
                            </option>

                            <option>
                                GCET Main Campus
                            </option>

                        </select>

                    </div>

                </div>

            </section>


            

            <section class="form-section">

                <div class="section-heading">

                    <p>02 · STUDENT INFORMATION</p>

                    <h2>Student Details</h2>

                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label>Student Name *</label>

                        <input type="text" value="<?php echo e($_SESSION['student_name'] ?? 'Student'); ?>" readonly required>

                    </div>


                    <div class="form-group">

                        <label>Student ID *</label>

                        <input type="text" value="<?php echo e($_SESSION['student_id']); ?>" readonly required>

                    </div>


                    <div class="form-group">

                        <label>Roll Number *</label>

                        <input type="text" name="roll_number" value="23CSE101" required>

                    </div>


                    <div class="form-group">

                        <label>Course *</label>

                        <input type="text" name="course" value="B.Tech Computer Engineering" required>

                    </div>


                    <div class="form-group">

                        <label>Section *</label>

                        <select name="section" required>

                            <option>A</option>
                            <option>B</option>
                            <option>C</option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Mobile Number *</label>

                        <input type="tel" name="mobile" placeholder="Enter mobile number" required>

                    </div>

                </div>

            </section>


            

            <section class="form-section">

                <div class="section-heading">

                    <p>03 · SUBJECTS</p>

                    <h2>Select Examination Subjects</h2>

                </div>


                <div class="subject-list">

                    <label>
                        <input type="checkbox" name="subjects[]" value="Web Technology" required>
                        Web Technology
                    </label>

                    <label>
                        <input type="checkbox" name="subjects[]" value="Database Management System">
                        Database Management System
                    </label>

                    <label>
                        <input type="checkbox" name="subjects[]" value="Operating System">
                        Operating System
                    </label>

                    <label>
                        <input type="checkbox" name="subjects[]" value="Computer Networks">
                        Computer Networks
                    </label>

                    <label>
                        <input type="checkbox" name="subjects[]" value="Software Engineering">
                        Software Engineering
                    </label>

                </div>

            </section>


            

            <section class="form-section">

                <div class="section-heading">

                    <p>04 · EXAMINATION FEE</p>

                    <h2>Fee Details</h2>

                </div>


                <div class="fee-box">

                    <div>

                        <span>Examination Fee</span>

                        <strong>₹ 1500</strong>

                    </div>


                    <div>

                        <span>Late Fee</span>

                        <strong>₹ 0</strong>

                    </div>


                    <div>

                        <span>Total Amount</span>

                        <strong>₹ 1500</strong>

                    </div>

                </div>

            </section>


           

            <section class="form-section declaration">

                <label>

                    <input type="checkbox" required>

                    I confirm that all the information provided above
                    is correct and I am eligible to appear for the examination.

                </label>

            </section>


            

            <div class="form-buttons">

                <button type="reset" class="reset-btn">
                    Clear Form
                </button>

                <button type="submit" class="submit-btn">
                    Submit Examination Form
                </button>

            </div>


        </form>

    </main>


    

    <footer class="dashboard-footer">

        <p>
            © 2026 GCET Jammu · Student Portal
        </p>

    </footer>


    


</body>

</html>