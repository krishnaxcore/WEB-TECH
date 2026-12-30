<?php require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $fields = ['full_name'=>post_string('full_name',120),'father_name'=>post_string('father_name',120),'mother_name'=>post_string('mother_name',120),'dob'=>post_string('dob',10),'gender'=>post_string('gender',20),'category'=>post_string('category',30),'email'=>post_string('email',190),'mobile'=>post_string('mobile',20),'address'=>post_string('address',1000),'city'=>post_string('city',100),'state'=>post_string('state',100),'programme'=>post_string('programme',80),'branch'=>post_string('branch',120),'admission_year'=>post_string('admission_year',10),'qualification'=>post_string('qualification',100),'previous_percentage'=>post_string('previous_percentage',8),'entrance_exam'=>post_string('entrance_exam',100)];
        if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Please enter a valid email address.');
        if (!preg_match('/^[0-9+() -]{10,20}$/', $fields['mobile'])) throw new RuntimeException('Please enter a valid mobile number.');
        if ($fields['dob'] === '' || $fields['full_name']==='' || $fields['father_name']==='' || $fields['mother_name']==='') throw new RuntimeException('Please complete all required fields.');
        if ($fields['previous_percentage']!=='' && (!is_numeric($fields['previous_percentage']) || $fields['previous_percentage']<0 || $fields['previous_percentage']>100)) throw new RuntimeException('Previous percentage must be between 0 and 100.');
        $fields['previous_percentage'] = $fields['previous_percentage']==='' ? null : (float)$fields['previous_percentage'];
        $uploadDir=__DIR__.'/uploads/'; $saved=[];
        foreach (['photo'=>'photo','marksheet'=>'marksheet','identity_proof'=>'identity_proof'] as $key=>$label) {
            if (empty($_FILES[$key]) || $_FILES[$key]['error']!==UPLOAD_ERR_OK) throw new RuntimeException('Please upload all three required documents.');
            if ($_FILES[$key]['size']>5*1024*1024) throw new RuntimeException('Each document must be 5 MB or smaller.');
            $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$key]['tmp_name']);
            $allowed=['image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf'];
            if (!isset($allowed[$mime]) || ($key==='photo' && !str_starts_with($mime,'image/'))) throw new RuntimeException('Invalid document type. Use JPG, PNG or PDF (photo must be an image).');
            $filename=$key.'_'.bin2hex(random_bytes(12)).'.'.$allowed[$mime];
            if (!move_uploaded_file($_FILES[$key]['tmp_name'],$uploadDir.$filename)) throw new RuntimeException('Could not save uploaded documents.');
            $saved[$key]=$filename;
        }
        $sql='INSERT INTO admission_applications (full_name,father_name,mother_name,dob,gender,category,email,mobile,address,city,state,programme,branch,admission_year,qualification,previous_percentage,entrance_exam,photo_file,marksheet_file,identity_file) VALUES ('.implode(',',array_fill(0,20,'?')).')';
        $pdo->prepare($sql)->execute(array_merge(array_values($fields),[$saved['photo'],$saved['marksheet'],$saved['identity_proof']]));
        flash('success','Admission form submitted successfully. Your application has been saved.'); header('Location: admission.php'); exit;
    } catch (Throwable $ex) { flash('error',$ex instanceof PDOException ? 'Could not save the application. Please try again.' : $ex->getMessage()); }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admission Form | GCET Jammu</title>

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

        <a href="admission.php" class="active">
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

        <a href="student-login.php">
            Logout
        </a>

    </div>

</nav>




<main class="dashboard-container admission-main">

    <div class="form-heading">

        <p>STUDENT PORTAL</p>

        <h1>Admission Form</h1>

        <span>
            Please fill in the required information carefully.
        </span>

    </div>


    <?php show_flash(); ?>
<form id="admissionForm" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">


        

        <section class="form-section">

            <div class="section-heading">

                <p>01 · PERSONAL INFORMATION</p>

                <h2>Student Details</h2>

            </div>


            <div class="form-grid">

                <div class="form-group">

                    <label>Full Name *</label>

                    <input
                        type="text" name="full_name"
                        placeholder="Enter full name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Father's Name *</label>

                    <input
                        type="text" name="father_name"
                        placeholder="Enter father's name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Mother's Name *</label>

                    <input
                        type="text" name="mother_name"
                        placeholder="Enter mother's name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Date of Birth *</label>

                    <input
                        type="date" name="dob"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Gender *</label>

                    <select name="gender" required>

                        <option value="">Select Gender</option>

                        <option>Male</option>

                        <option>Female</option>

                        <option>Other</option>

                    </select>

                </div>


                <div class="form-group">

                    <label>Category *</label>

                    <select name="category" required>

                        <option value="">Select Category</option>

                        <option>General</option>

                        <option>OBC</option>

                        <option>SC</option>

                        <option>ST</option>

                    </select>

                </div>

            </div>

        </section>


        <!-- CONTACT INFORMATION -->

        <section class="form-section">

            <div class="section-heading">

                <p>02 · CONTACT INFORMATION</p>

                <h2>Contact Details</h2>

            </div>


            <div class="form-grid">

                <div class="form-group">

                    <label>Email Address *</label>

                    <input
                        type="email" name="email"
                        placeholder="example@gmail.com"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Mobile Number *</label>

                    <input
                        type="tel" name="mobile"
                        placeholder="Enter mobile number"
                        required
                    >

                </div>


                <div class="form-group full-width">

                    <label>Address *</label>

                    <textarea
                        rows="4" name="address"
                        placeholder="Enter complete address"
                        required
                    ></textarea>

                </div>


                <div class="form-group">

                    <label>City *</label>

                    <input
                        type="text" name="city"
                        placeholder="Enter city"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>State *</label>

                    <input
                        type="text" name="state"
                        placeholder="Enter state"
                        required
                    >

                </div>

            </div>

        </section>


       

        <section class="form-section">

            <div class="section-heading">

                <p>03 · ACADEMIC INFORMATION</p>

                <h2>Course Details</h2>

            </div>


            <div class="form-grid">

                <div class="form-group">

                    <label>Programme *</label>

                    <select name="programme" required>

                        <option value="">Select Programme</option>

                        <option>B.Tech</option>

                        <option>BCA</option>

                        <option>M.Tech</option>

                    </select>

                </div>


                <div class="form-group">

                    <label>Branch *</label>

                    <select name="branch" required>

                        <option value="">Select Branch</option>

                        <option>Computer Science Engineering</option>

                        <option>Information Technology</option>

                        <option>Electronics Engineering</option>

                        <option>Mechanical Engineering</option>

                        <option>Civil Engineering</option>

                    </select>

                </div>


                <div class="form-group">

                    <label>Admission Year *</label>

                    <select name="admission_year" required>

                        <option value="">Select Year</option>

                        <option>2025</option>

                        <option>2026</option>

                    </select>

                </div>


                <div class="form-group">

                    <label>Previous Qualification *</label>

                    <select name="qualification" required>

                        <option value="">Select Qualification</option>

                        <option>12th / Senior Secondary</option>

                        <option>Diploma</option>

                        <option>Other</option>

                    </select>

                </div>


                <div class="form-group">

                    <label>Previous Percentage</label>

                    <input
                        type="number" name="previous_percentage"
                        placeholder="Enter percentage"
                        min="0"
                        max="100"
                    >

                </div>


                <div class="form-group">

                    <label>Entrance Exam</label>

                    <input
                        type="text" name="entrance_exam"
                        placeholder="JEE / Other"
                    >

                </div>

            </div>

        </section>


        

        <section class="form-section">

            <div class="section-heading">

                <p>04 · DOCUMENTS</p>

                <h2>Upload Documents</h2>

            </div>


            <div class="form-grid">

                <div class="form-group">

                    <label>Passport Size Photo *</label>

                    <input
                        type="file"
                        accept="image/jpeg,image/png" name="photo"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Previous Marksheet *</label>

                    <input
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png" name="marksheet"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Identity Proof *</label>

                    <input
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png" name="identity_proof"
                        required
                    >

                </div>

            </div>

        </section>


        

        <section class="form-section declaration">

            <label>

                <input type="checkbox" required>

                I declare that the information provided by me is
                correct and complete to the best of my knowledge.

            </label>

        </section>


       

        <div class="form-buttons">

            <button type="reset" class="reset-btn">
                Clear Form
            </button>

            <button type="submit" class="submit-btn">
                Submit Admission Form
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
