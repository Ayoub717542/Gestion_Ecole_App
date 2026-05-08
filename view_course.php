<?php
include 'connect.php';
include('header.php');

if (isset($_GET['view_course'])) {
    $id = mysqli_real_escape_string($conn, $_GET['view_course']); // Sanitize input
    $query = "SELECT * FROM cours WHERE C_Id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $course = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Course not found'); window.location.href='cours.php';</script>";
        exit;
    }
} else {
    header('location:cours.php');
    exit;
}
?>
<?php include 'footer.php'; ?>
<div class="custom-main-content">


<div class="container ">
    <div class="card" >
        <h5 style="font-weight: bold; color: #4a148c;">Course Details</h5>
        <div class="divider"></div>
        <p><strong>ID:</strong> <?php echo $course['C_Id']; ?></p>
        <p><strong>Course Name:</strong> <?php echo $course['course_name']; ?></p>
        <p><strong>Course Teacher:</strong> <?php echo $course['course_teacher']; ?></p>
        <p><strong>Start Date:</strong> <?php echo $course['start_Course_date']; ?></p>

        <a href="cours.php" class="btn deep-purple lighten-1" style="margin-top: 20px;">Back to List</a>
    </div>
</div>
</div>
<script>
<?php if (isset($_GET['view_course'])): ?>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.querySelector('#modal1');
    if (modal) {
        var instance = M.Modal.init(modal);
        instance.open();
    }
});
<?php endif; ?>
</script>
