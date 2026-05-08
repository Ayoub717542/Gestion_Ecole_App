    <?php
    include 'connect.php';
    if (isset($_POST['submit'])) {
        $teacher_name = mysqli_real_escape_string($conn, $_POST['teacher_name']);
        $t_subject = mysqli_real_escape_string($conn, $_POST['t_subject']);
        $hire_date = mysqli_real_escape_string($conn, $_POST['hire_date']);
        $teacher_image = $_FILES['teacher_image']['name'];
        $tempname = $_FILES['student_image']['tmp_name'];
        $folder = "teacher_uploads/" . $teacher_image;

        if (move_uploaded_file($tempname, $folder)) {
        $query = "INSERT INTO teacher_list (teacher_name, t_subject, hire_date , teacher_image) VALUES ('$teacher_name', '$t_subject', '$hire_date' ,$teacher_image)";
       }
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data entered successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
    $SELECT = 'SELECT * FROM teacher_list';
    $result = mysqli_query($conn, $SELECT);
    $teachers = mysqli_fetch_all($result, MYSQLI_ASSOC);


    // Delete Teacher Logic
    if (isset($_GET['delete_teacher'])) {
        $ID = $_GET['delete_teacher'];
        $sql = "DELETE FROM teacher_list WHERE T_id = $ID";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            header('location:Teachers.php');
            exit;
        } else {
            die(mysqli_error($conn));
        }
    }

    $teacher_name = '';
    $t_subject = '';
    $hire_date = '';
    $teacher_image = '';
    // Edit logic - fetch existing data for update
    if (isset($_GET['update_teacher'])) {
        $id = $_GET['update_teacher'];
        $query = "SELECT * FROM teacher_list WHERE T_id = $id";
        $result = mysqli_query($conn, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $teacher = mysqli_fetch_assoc($result);

            $teacher_name = $teacher['teacher_name'];
            $t_subject = $teacher['t_subject'];
            $hire_date = $teacher['hire_date'];
            $teacher_image = $teacher['teacher_image'];


        } else {
            echo "<script>alert('Teacher not found');</script>";
            exit;
        }
    }

    // Update logic for teacher
    if (isset($_POST['submitt']) && isset($_GET['update_teacher'])) {
        $id = $_GET['update_teacher'];
        $teacher_name = mysqli_real_escape_string($conn, $_POST['teacher_name']);
        $t_subject = mysqli_real_escape_string($conn, $_POST['t_subject']);
        $hire_date = mysqli_real_escape_string($conn, $_POST['hire_date']);
        $teacher_image = $_FILES['teacher_image']['name'];
        $tempname = $_FILES['teacher_image']['tmp_name'];
        $folder = "teacher_uploads/" . $teacher_image;

// Check if new image uploaded
if (!empty($teacher_image)) {
    move_uploaded_file($tempname, $folder);
    $sql = "UPDATE teacher_list 
                SET teacher_name = '$teacher_name', 
                    t_subject = '$t_subject', 
                    hire_date = '$hire_date'
                 teacher_image = '$teacher_image'
                WHERE T_id = $id";
} else {
    // No new image uploaded
    $sql = "UPDATE teacher_list 
                SET teacher_name = '$teacher_name', 
                    t_subject = '$t_subject', 
                    hire_date = '$hire_date'
                WHERE T_id = $id";
}

       

        $result = mysqli_query($conn, $sql);
        if ($result) {
            header('location:Teachers.php'); // Redirect to teachers list
            exit;
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }
    include('header.php');

    ?>

<div class="custom-main-content ">
<div class="modal_btn" style="display: flex; justify-content: space-between; align-items: center; ">
        <h5>Liste des stagiaires <i class="material-icons left">groups</i></h5>
        <div >
            <a class="waves-effect btn modal-trigger blue darken-1" href="#modal1">Ajouter un stagiaire<i class="material-icons left "> person</i></a>
        </div>
    </div>


        <table class="  responsive-table">
            <thead>
                <tr>
                    <th>Teacher ID</th>
                    <th>Teacher Name</th>
                    <th>Subject</th>
                    <th>Hire Date</th>
                    <th>photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $SELECT = 'SELECT * FROM teacher_list';
                $result = mysqli_query($conn, $SELECT);
                $teachers = mysqli_fetch_all($result, MYSQLI_ASSOC);

                foreach ($teachers as $teacher) {
                    echo "<tr>
                            <td>{$teacher['T_id']}</td>
                            <td>{$teacher['teacher_name']}</td>
                            <td>{$teacher['t_subject']}</td>
                            <td>{$teacher['hire_date']}</td>
                             <td>
                <img src='teacher_uploads/{$teacher['teacher_image']}' width='50' height='50' style='border-radius: 50%;'>
            </td>
                            <td>
                                <div class='btn-group' style='display: flex; gap: 10px;'>
                                    <a href='Teachers.php?update_teacher={$teacher['T_id']}' class='waves-effect waves-light btn btn-small blue darken-2'>Edit</a>
                                    <a href='view_teacher.php?view_teacher={$teacher['T_id']}' class='waves-effect waves-light btn btn-small green darken-1'>View</a>
                                    <a href='Teachers.php?delete_teacher={$teacher['T_id']}' class='waves-effect waves-light btn btn-small red darken-1' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                                </div>
                            </td>
                        </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <?php include 'footer.php'; ?>

<div class="main-content" style="margin-left: 240px; padding: 20px;">

<!-- Modal Structure -->
<div id="modal1" class="modal modal-large" style="max-height: none; width: 95vw; max-width: 1100px;">
  <div class="modal-content">
    <h5 id="modal-title">
      Ajouter un enseignant
    </h5>

    <form method="post" action="" enctype="multipart/form-data">
      <div class="row" style="margin-bottom: 0;">
        <!-- Left Side (Form Inputs) -->
        <div class="col s12 m8">
          <div class="input-field">
            <input id="teacher_name" name="teacher_name" type="text" required>
            <label for="teacher_name">Nom de l'enseignant</label>
          </div>

          <div class="input-field">
            <input id="t_subject" name="t_subject" type="text" required>
            <label for="t_subject">Matière</label>
          </div>

          <div class="input-field">
            <input id="hire_date" name="hire_date" type="date" required>
            <label for="hire_date" class="active">Date d'embauche</label>
          </div>
        </div>

        <!-- Right Side (Image Upload) -->
        <div class="col s12 m4" style="border-left: 2px solid #eee; padding-left: 20px;">
          <div class="center-align">
            <div class="circle z-depth-1" style="width: 180px; height: 180px; margin: 0 auto; overflow: hidden;">
              <img id="selectedTeacherAvatar" src="./img/Portrait_Placeholder.png"
                style="width: 100%; height: 100%; object-fit: cover;" alt="placeholder" />
            </div>

            <div class="file-field input-field" style="margin-top: 20px; display: flex; justify-content: center;">
              <div class="btn blue">
                <span>Choisir une photo</span>
                <input type="file" name="teacher_image" accept="image/*" onchange="displaySelectedImage(event, 'selectedTeacherAvatar')" required>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Submit Button -->
      <div style="display:flex">
        <button class="btn blue" type="submit" name="add_teacher" style="margin-right: 10px;">Ajouter</button>
        <a href="Teachers.php" class="btn red lighten-1">Annuler</a>
      </div>
    </form>
  </div>
</div>


    <?php if (isset($_GET['update_teacher'])): ?>
<div id="modal1" class="modal" style="max-height: none; width: 95vw; max-width: 1100px;">
  <div class="modal-content">
    <h5 id="modal-title">Modifier l'enseignant</h5>
    <form method="post" action="" enctype="multipart/form-data">
      <div class="row" style="margin-bottom: 0;">
        <div class="col s12 m8">
          <div class="input-field">
            <input id="teacher_name" name="teacher_name" type="text" value="<?php echo $teacher_name ?? ''; ?>" required>
            <label for="teacher_name" class="active">Nom de l'enseignant</label>
          </div>
          <div class="input-field">
            <input id="t_subject" name="t_subject" type="text" value="<?php echo $t_subject ?? ''; ?>" required>
            <label for="t_subject" class="active">Matière</label>
          </div>
          <div class="input-field">
            <input id="hire_date" name="hire_date" type="date" value="<?php echo $hire_date ?? ''; ?>" required>
            <label for="hire_date" class="active">Date d'embauche</label>
          </div>

        </div>

        <div class="col s12 m4" style="border-left: 2px solid #eee; padding-left: 20px;">
          <div class="center-align">
            <div class="circle z-depth-1" style="width: 180px; height: 180px; margin: 0 auto; overflow: hidden;">
              <img id="selectedTeacherAvatar" src="uploades/<?php echo $teacher_image ?? 'Portrait_Placeholder.png'; ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="teacher photo" />
            </div>
            <div class="file-field input-field" style="margin-top: 20px; display: flex; justify-content: center;">
              <div class="btn blue">
                <span>Choisir une photo</span>
                <input type="file" name="teacher_image" accept="image/*" onchange="displaySelectedImage(event, 'selectedTeacherAvatar')">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Submit Button -->
      <div style="display:flex">
        <button class="btn blue" type="submit" name="submitt" style="margin-right: 10px;">Mettre à jour</button>
        <a href="Teachers.php" class="btn red lighten-1">Annuler</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

    <script>
    <?php if (isset($_GET['update_teacher'])): ?>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.querySelector('#modal1');
        var instance = M.Modal.init(modal);
        instance.open();
    });
    <?php endif; ?>
    </script>
<script>
function displaySelectedImage(event, imgId) {
    const image = document.getElementById(imgId);
    image.src = URL.createObjectURL(event.target.files[0]);
}
</script>
