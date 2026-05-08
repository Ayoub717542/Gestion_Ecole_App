<?php
include 'connect.php';
include('header.php');
 
if (isset($_GET['view_teacher'])) {
    $id = mysqli_real_escape_string($conn, $_GET['view_teacher']); // Sanitize input
    $query = "SELECT * FROM teacher_list WHERE T_id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $teacher = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Teacher not found'); window.location.href='teachers.php';</script>";
        exit;
    }
} else {
    header('location:teachers.php');
    exit ; 
}
?>

<div class="container">
    <div class="card"  style="margin-top: 40px; padding: 20px;">
        <h5 style="font-weight: bold; color: #4a148c;">Teacher Details</h5>
        <div class="divider"></div>
        <p><strong>ID:</strong> <?php echo $teacher['T_id']; ?></p>
        <p><strong>Name:</strong> <?php echo $teacher['teacher_name']; ?></p>
        <p><strong>Subject:</strong> <?php echo $teacher['t_subject']; ?></p>
        <p><strong>Hire Date:</strong> <?php echo $teacher['hire_date']; ?></p>
        <a href="teachers.php" class="btn deep-purple lighten-1" style="margin-top: 20px;">Back to List</a>
    </div>
</div>



<script>
    
<?php if (isset($_GET['view_teacher'])): ?>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.querySelector('#modal1');
    var instance = M.Modal.init(modal);
    instance.open();
});
<?php endif; ?>
</script> 
