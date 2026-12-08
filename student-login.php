<?php require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') { try { verify_csrf(); $sid=post_string('student_id',40); $password=(string)($_POST['password']??''); $st=$pdo->prepare('SELECT id,student_id,full_name,password_hash FROM students WHERE student_id=? LIMIT 1'); $st->execute([$sid]); $student=$st->fetch(); if ($student && password_verify($password,$student['password_hash'])) { session_regenerate_id(true); $_SESSION['student_db_id']=$student['id']; $_SESSION['student_id']=$student['student_id']; $_SESSION['student_name']=$student['full_name']; header('Location: student-profile.php'); exit; } flash('error','Invalid Student ID or password.'); } catch(Throwable $ex) { flash('error','Login could not be completed.'); } }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Login | GCET College</title>

    <link rel="stylesheet" href="style2.css">
<link rel="stylesheet" href="assets/project.css">
</head>

<body>

    <header class="site-header">

        <div class="container header-top">

            <div>
                <h1>GCET College</h1>
                <p>Government College of Engineering & Technology</p>
            </div>

        </div>

    </header>


    <section class="login-section">

        <div class="login-box">

            <h2>Student Login</h2>

            <p>Enter your Student ID and Password</p>

            <?php show_flash(); ?>
<form id="loginForm" method="post">
<input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                <label for="studentId">Student ID</label>

                <input type="text" id="studentId" name="student_id" placeholder="Enter Student ID" required>

                <label for="password">Password</label>

                <input type="password" id="password" name="password" placeholder="Enter Password" required>

                <button type="submit">Login</button>

                <p id="loginMessage"></p>

            </form>

        </div>

    </section>


    

</body>

</html>