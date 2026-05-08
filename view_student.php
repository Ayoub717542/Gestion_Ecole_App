<?php
include 'connect.php';
include('header.php');
 
if (isset($_GET['view_student'])) {
    $id = mysqli_real_escape_string($conn, $_GET['view_student']); // Sanitize input
    $query = "SELECT * FROM students WHERE S_id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $student = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Student not found'); window.location.href='students.php';</script>";
        exit;
    }
} else {
    header('location:students.php');
    exit ; 
}
?>
<?php include 'footer.php'; ?>

<div class="container">
    <div class="card" style="margin-top: 40px; padding: 20px; display: flex; gap: 30px; align-items: flex-start;">
        <div style="flex: 1;">
            <h5 style="font-weight: bold; color: #4a148c;">Student Details</h5>
            <div class="divider"></div>
            <p><strong>ID:</strong> <?php echo $student['S_id']; ?></p>
            <p><strong>Name:</strong> <?php echo $student['student_name']; ?></p>
            <p><strong>Adresse:</strong> <?php echo $student['student_address']; ?></p>
            <p><strong>Date of Birth:</strong> <?php echo $student['student_birth']; ?></p>
            <a href="students.php" class="btn deep-purple lighten-1" style="margin-top: 20px;">Back to List</a>
        </div>
        <div style="flex-shrink: 0;">
            <?php if (!empty($student['student_image'])): ?>
                <img src="uploades/<?php echo $student['student_image']; ?>" alt="Student Image" style="max-width: 200px; border-radius: 10px;">
            <?php else: ?>
                <p>No image uploaded</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
<?php if (isset($_GET['view_student'])): ?>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.querySelector('#modal1');
    var instance = M.Modal.init(modal);
    instance.open();
});
<?php endif; ?>
</script>
