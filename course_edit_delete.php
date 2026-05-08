<?php
include 'connect.php';

// DELETE course logic
if (isset($_GET['delete_course'])) {
    $ID = $_GET['delete_course'];
    $sql = "DELETE FROM cours WHERE C_Id = $ID";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header('Location: Cours.php');
        exit;
    } else {
        die(mysqli_error($conn));
    }
}

// Default values for course data
$course_name = '';
$course_teacher = '';
$start_Course_date = '';

// FETCH course info for update
if (isset($_GET['update_course'])) {
    $id = $_GET['update_course'];
    $query = "SELECT * FROM cours WHERE C_Id = $id";
    $result = mysqli_query($conn, $query);
    $course = mysqli_fetch_assoc($result);

    if ($course) {
        $course_name = $course['course_name'];
        $course_teacher = $course['course_teacher'];
        $start_Course_date = $course['start_Course_date'];
    }
}

// UPDATE course logic
if (isset($_POST['submit']) && isset($_GET['update_course'])) {
    $id = $_GET['update_course'];
    $course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $course_teacher = mysqli_real_escape_string($conn, $_POST['course_teacher']);
    $start_Course_date = mysqli_real_escape_string($conn, $_POST['start_Course_date']);

    $sql = "UPDATE cours 
            SET course_name = '$course_name', 
                course_teacher = '$course_teacher', 
                start_Course_date = '$start_Course_date'
            WHERE C_Id = $id";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        header('Location: Cours.php');
        exit;
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<?php include('header.php'); ?>

<div class="container">
    <div id="modal1" class="modal">
        <div class="modal-content">
            <h5>Update Course</h5>
            <form method="post" action="">
                <div class="input-field">
                    <input id="course_name" type="text" name="course_name" value="<?php echo $course_name; ?>" required>
                    <label for="course_name" class="active">Course Name</label>
                </div>
                <div class="input-field">
                    <input id="course_teacher" type="text" name="course_teacher" value="<?php echo $course_teacher; ?>" required>
                    <label for="course_teacher" class="active">Course Teacher</label>
                </div>
                <div class="input-field">
                    <input id="start_Course_date" type="date" name="start_Course_date" value="<?php echo $start_Course_date; ?>" required>
                    <label for="start_Course_date" class="active">Start Date</label>
                </div>
                <button class="btn deep-purple lighten-1" type="submit" name="submit">Update</button>
            </form>
        </div>
    </div>
</div>

<script>
<?php if (isset($_GET['update_course'])): ?>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.querySelector('#modal1');
    var instance = M.Modal.init(modal);
    instance.open();
});
<?php endif; ?>
</script>

