<?php
include 'connect.php';

// Handle Add or Update Course
if (isset($_POST['submit'])) {
    $course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $course_teacher = mysqli_real_escape_string($conn, $_POST['course_teacher']);
    $start_Course_date = mysqli_real_escape_string($conn, $_POST['start_Course_date']);

    // Update if ID exists
    if (isset($_GET['update_course'])) {
        $id = $_GET['update_course'];
        $query = "UPDATE cours 
                  SET course_name = '$course_name', 
                      course_teacher = '$course_teacher', 
                      start_Course_date = '$start_Course_date'
                  WHERE C_Id = $id";
    } else {
        // Insert new course
        $query = "INSERT INTO cours (course_name, course_teacher, start_Course_date) 
                  VALUES ('$course_name', '$course_teacher', '$start_Course_date')";
    }

    if (mysqli_query($conn, $query)) {
        header('Location: cours.php');
        exit;
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch all courses
$result = mysqli_query($conn, "SELECT * FROM cours");
$courses = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Handle delete
if (isset($_GET['delete_course'])) {
    $id = $_GET['delete_course'];
    $sql = "DELETE FROM cours WHERE C_Id = $id";
    if (mysqli_query($conn, $sql)) {
        header('Location: cours.php');
        exit;
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Variables for update form
$course_name = '';
$course_teacher = '';
$start_Course_date = '';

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
?>

<?php include './header.php'; ?>



    <!-- Modal for Add or Update Course -->
    <div id="modal1" class="modal">
        <div class="modal-content">
            <h5><?php echo isset($_GET['update_course']) ? 'Update Course' : 'Add Course'; ?></h5>
            <form method="post" action="">
                <div class="input-field">
                    <input id="course_name" type="text" name="course_name" value="<?php echo $course_name; ?>" required>
                    <label for="course_name" class="<?php echo $course_name ? 'active' : ''; ?>">Course Name</label>
                </div>
                <div class="input-field">
                    <input id="course_teacher" type="text" name="course_teacher" value="<?php echo $course_teacher; ?>" required>
                    <label for="course_teacher" class="<?php echo $course_teacher ? 'active' : ''; ?>">Course Teacher</label>
                </div>
                <div class="input-field">
                    <input id="start_Course_date" type="date" name="start_Course_date" value="<?php echo $start_Course_date; ?>" required>
                    <label for="start_Course_date" class="active">Start Date</label>
                </div>
                <button class="btn deep-purple lighten-1" type="submit" name="submit">
                    <?php echo isset($_GET['update_course']) ? 'Update Course' : 'Add Course'; ?>
                </button>
            </form>
        </div>
    </div>

 
    <div class="custom-main-content">
    <!-- Courses Header -->

    <div class="modal_btn">
        <h5>Liste des Courses <i class="material-icons right ">menu_book</i></h5>
        <div >
            <a class="waves-effect btn modal-trigger blue darken-1" href="#modal1">Ajouter un Course<i class="material-icons right "> book</i></a>
        </div>
    </div>

  
    <!-- Courses Table -->
    <table class="responsive-table">
        <thead>
            <tr>
                <th>Course ID</th>
                <th>Course Name</th>
                <th>Course Teacher</th>
                <th>Start Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= $course['C_Id'] ?></td>
                    <td><?= $course['course_name'] ?></td>
                    <td><?= $course['course_teacher'] ?></td>
                    <td><?= $course['start_Course_date'] ?></td>
                    <td>
                        <div style="display: flex; gap: 10px;">
                            <a href="cours.php?update_course=<?= $course['C_Id'] ?>" class="waves-effect waves-light btn btn-small blue darken-2">Edit</a>
                            <a href="view_course.php?view_course=<?= $course['C_Id'] ?>" class="waves-effect waves-light btn btn-small green darken-2">View</a>
                            <a href="cours.php?delete_course=<?= $course['C_Id'] ?>" class="waves-effect waves-light btn btn-small red darken-2" onclick="return confirm('Are you sure?');">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
<?php include './footer.php'; ?>

<!-- Auto-open modal for update -->
<?php if (isset($_GET['update_course'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.querySelector('#modal1');
    var instance = M.Modal.init(modal);
    instance.open();
});
</script>
<?php endif; ?>
