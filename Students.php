<?php
include 'connect.php';
if (isset($_POST['add_student'])) {
    $student_image = $_FILES['student_image']['name'];
    $tempname = $_FILES['student_image']['tmp_name'];
    $folder = "uploades/" . $student_image;
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $student_address = mysqli_real_escape_string($conn, $_POST['student_address']);
    $student_tele = mysqli_real_escape_string($conn, $_POST['student_tele']);
    $student_CIN = mysqli_real_escape_string($conn, $_POST['student_CIN']);
    $student_birth_place = mysqli_real_escape_string($conn, $_POST['student_birth_place']);
    $student_birth = mysqli_real_escape_string($conn, $_POST['student_birth']);
    
    if (move_uploaded_file($tempname, $folder)) {
        $query = "INSERT INTO students (student_name, student_address, student_tele ,student_CIN,student_birth_place, student_birth, student_image) 
                  VALUES ('$student_name', '$student_address', '$student_tele', '$student_CIN',  '$student_birth_place', '$student_birth', '$student_image')";
    }
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data entered successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

$SELECT = 'SELECT * FROM students';
$result = mysqli_query($conn, $SELECT);
$students = mysqli_fetch_all($result, MYSQLI_ASSOC);

// DELETE Student
if (isset($_GET['delete_student'])) {
    $ID = $_GET['delete_student'];
    $sql = "DELETE FROM students WHERE S_id = $ID";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header('location:students.php');
        exit;
    } else {
        die(mysqli_error($conn));
    }
}

// Default values for update
$student_name = '';
$student_address = '';
$student_tele = '';
$student_CIN = '';
$student_birth_place = '';
$student_birth = '';
$student_image = '';

// FETCH student info for update
if (isset($_GET['update_student'])) {
    $id = $_GET['update_student'];
    $query = "SELECT * FROM students WHERE S_id = $id";
    $result = mysqli_query($conn, $query);
    $student = mysqli_fetch_assoc($result);

    if ($student) {
        $student_name = $student['student_name'];
        $student_address = $student['student_address'];
        $student_tele = $student['student_tele'];
        $student_CIN = $student['student_CIN'];
        $student_birth_place = $student['student_birth_place'];
        $student_birth = $student['student_birth'];
        $student_image = $student['student_image'];
    }
}

// UPDATE Student
if (isset($_POST['edit_student']) && isset($_GET['update_student'])) {
    $id = $_GET['update_student'];
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $student_address = mysqli_real_escape_string($conn, $_POST['student_address']);
    $student_tele = mysqli_real_escape_string($conn, $_POST['student_tele']);
    $student_CIN = mysqli_real_escape_string($conn, $_POST['student_CIN']);
    $student_birth_place = mysqli_real_escape_string($conn, $_POST['student_birth_place']);
    $student_birth = mysqli_real_escape_string($conn, $_POST['student_birth']);
    $student_image = $_FILES['student_image']['name'];
    $tempname = $_FILES['student_image']['tmp_name'];
    $folder = "uploades/" . $student_image;

        // Check if new image uploaded
        if (!empty($student_image)) {
            move_uploaded_file($tempname, $folder);
            $sql = "UPDATE students 
                    SET student_name = '$student_name', 
                        student_address = '$student_address',
                        student_tele = '$student_tele',
                        student_CIN = '$student_CIN',
                        student_birth_place = '$student_birth_place',
                        student_birth = '$student_birth',
                        student_image = '$student_image'
                    WHERE S_id = $id";
        } else {
            // No new image uploaded
            $sql = "UPDATE students 
                    SET student_name = '$student_name', 
                        student_address = '$student_address',
                        student_tele = '$student_tele',
                        student_CIN = '$student_CIN',
                        student_birth_place = '$student_birth_place',
                        student_birth = '$student_birth'
                    WHERE S_id = $id";
        }


    $result = mysqli_query($conn, $sql);
    if ($result) {
        header('location:students.php');
        exit;
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<?php include('./header.php'); ?>
<?php include 'footer.php'; ?>

  <div class="main-content" >

  <!-- Modal Structure -->
  <div id="modal1" class="modal modal-large" style="max-height: none; width: 95vw; max-width: 1100px;">
    <div class="modal-content">
      <h5 id="modal-title">
        Ajouter un stagiaire
      </h5>

      <form method="post" action="" enctype="multipart/form-data">
        <div class="row" style="margin-bottom: 0;">
          <!-- Left Side (Form Inputs) -->
          <div class="col s12 m8">
            <div class="input-field">
              <input id="student_name" name="student_name" type="text" required>
              <label for="student_name" >Nom de stagiaire</label>
            </div>

            <div class="input-field">
              <input id="student_address" name="student_address" type="text"  required>
              <label for="student_address" >Adresse</label>
            </div>

            <div class="input-field">
              <input id="student_tele" name="student_tele" type="text"required>
              <label for="student_tele">Téléphone</label>
            </div>

            <div class="input-field">
              <input id="student_CIN" name="student_CIN" type="text"  required>
              <label for="student_CIN">CIN</label>
            </div>

            <div class="input-field">
              <input id="student_birth_place" name="student_birth_place" type="text" required>
              <label for="student_birth_place" >Lieu de naissance</label>
            </div>

            <div class="input-field">
              <input id="student_birth" name="student_birth" type="date"  required>
              <label for="student_birth" class="active">Date de naissance</label>
            </div>
          </div>

          <!-- Right Side (Image Upload) -->
          <div class="col s12 m4" style="border-left: 2px solid #eee; padding-left: 20px;">
            <div class="center-align">
              <div class="circle z-depth-1" style="width: 180px; height: 180px; margin: 0 auto; overflow: hidden;">
                <img id="selectedAvatar" src="./img/Portrait_Placeholder.png"
                  style="width: 100%; height: 100%; object-fit: cover;" alt="placeholder" />
              </div>

              <div class="file-field input-field " style="margin-top: 20px; display : flex ; justify-content:center">
                <div class="btn blue">
                  <span>Choose file</span>
                  <input  type="file" name="student_image" accept="image/*" onchange="displaySelectedImage(event, 'selectedAvatar')" required>
                </div>
              
              </div>
            </div>
          </div>
        </div>

        <!-- Submit Button -->

        <div style="display:flex">
          <button class="btn blue" type="submit" name="add_student" style="margin-right: 10px;">Ajouter</button>
          <a href="students.php" class="btn red lighten-1">Annuler</a>
        </div>
      
      </form>
    </div>
  </div>
<?php if (isset($_GET['update_student'])): ?>
<div id="modal2" class="modal " style="max-height: none; width: 95vw; max-width: 1100px;">
  <div class="modal-content">
    <h5 id="modal-title">Modifier le stagiaire</h5>
    <form method="post" action="" enctype="multipart/form-data">
      <div class="row" style="margin-bottom: 0;">
        <div class="col s12 m8">
          <div class="input-field">
            <input id="student_name" name="student_name" type="text" value="<?php echo $student_name; ?>" required>
            <label for="student_name" class="active">Nom de stagiaire</label>
          </div>
          <div class="input-field">
            <input id="student_address" name="student_address" type="text" value="<?php echo $student_address; ?>" required>
            <label for="student_address" class="active">Adresse</label>
          </div>
          <div class="input-field">
            <input id="student_tele" name="student_tele" type="text" value="<?php echo $student_tele ?? ''; ?>" required>
            <label for="student_tele" class="active">Téléphone</label>
          </div>
          <div class="input-field">
            <input id="student_CIN" name="student_CIN" type="text" value="<?php echo $student_CIN ?? ''; ?>" required>
            <label for="student_CIN" class="active">CIN</label>
          </div>
          <div class="input-field">
            <input id="student_birth_place" name="student_birth_place" type="text" value="<?php echo $student_birth_place ?? ''; ?>" required>
            <label for="student_birth_place" class="active">Lieu de naissance</label>
          </div>
          <div class="input-field">
            <input id="student_birth" name="student_birth" type="date" value="<?php echo $student_birth; ?>" required>
            <label for="student_birth" class="active">Date de naissance</label>
          </div>
        </div>

        <div class="col s12 m4" style="border-left: 2px solid #eee; padding-left: 20px;">
          <div class="center-align">
            <div class="circle z-depth-1" style="width: 180px; height: 180px; margin: 0 auto; overflow: hidden;">
            <img required id="selectedAvatar" src="uploades/<?php echo $student_image ? $student_image : 'Portrait_Placeholder.png'; ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="student photo" / >

            </div>
            <div class="file-field input-field " style="margin-top: 20px; display : flex ; justify-content:center">
              <div class="btn blue">
                <span>Choose file</span>
                <input type="file" name="student_image" accept="image/*" onchange="displaySelectedImage(event, 'selectedAvatar')">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Submit Button -->
      <div style="display:flex">
        <button class="btn blue" type="submit" name="edit_student" style="margin-right: 10px;">Mettre à jour</button>
        <a href="students.php" class="btn red lighten-1">Annuler</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>


<div class="custom-main-content" >


    <div class="modal_btn" style="display: flex; justify-content: space-between; align-items: center; ">
        <h5>Liste des stagiaires <i class="material-icons left">groups</i></h5>
        <div >
            <a class="waves-effect btn modal-trigger blue darken-1" href="#modal1">Ajouter un stagiaire<i class="material-icons left "> person</i></a>
        </div>
    </div>

    <!-- Responsive Table -->
    <div>
        <table class="responsive-table">
            <thead>
                <tr>
                <th>ID</th>
                    <th>Nom</th>
                    <th>Adresse</th>
                    <th>Téléphone</th>
                    <th>CIN</th>
                    <th>Lieu de naissance</th>
                    <th>Date de naissance</th>
                    <th>Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($students as $row) {
                    echo "<tr>
                            <td>{$row['S_id']}</td>
                            <td>{$row['student_name']}</td>
                            <td>{$row['student_address']}</td>
                             <td>{$row['student_tele']}</td>
                        <td> {$row['student_CIN']} </td>
                        <td>{$row['student_birth_place']}</td>
                            <td>{$row['student_birth']}</td>
                           <td>
                <img src='uploades/{$row['student_image']}' width='50' height='50' style='border-radius: 50%;'>
            </td>
                            <td>
                              <div class='btn-group'  style='display: flex; gap: 1px;'>
                                <a href='students.php?update_student={$row['S_id']}' class='waves-effect waves-light btn btn-small blue darken-2'>Edit</a>
                                <a href='view_student.php?view_student={$row['S_id']}' class='waves-effect waves-light btn btn-small green darken-2'>View</a>
                                <a href='students.php?delete_student={$row['S_id']}'  class='waves-effect waves-light btn btn-small red darken-2' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                            </div>
                               
                            </td>
                        </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
  const modals = document.querySelectorAll('.modal');
  M.Modal.init(modals);

  <?php if (isset($_GET['update_student'])): ?>
    var modal = document.querySelector('#modal2');
    var instance = M.Modal.getInstance(modal);
    instance.open();
  <?php elseif (!isset($_GET['update_student']) && isset($_POST['add_student'])): ?>
    var modal = document.querySelector('#modal1');
    var instance = M.Modal.getInstance(modal);
    instance.open();
  <?php endif; ?>
});


</script>
<script>
  function displaySelectedImage(event, imageId) {
    const input = event.target;
    const image = document.getElementById(imageId);

    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        image.src = e.target.result;
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
<script>
function displaySelectedImage(event, selectedAvatar) {
  const reader = new FileReader();
  reader.onload = function(){
    document.getElementById(selectedAvatar).src = reader.result;
  };
  if (event.target.files[0]) {
    reader.readAsDataURL(event.target.files[0]);
  }
}
</script>

