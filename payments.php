<?php
// Database connection
include('./header.php');

include('connect.php'); 

// Check for form submission to add payment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_payment'])) {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];

    // Insert the payment into the database
    $query = "INSERT INTO payments (student_id, amount, payment_date, payment_method) 
              VALUES ('$student_id', '$amount', '$payment_date', '$payment_method')";
    mysqli_query($conn, $query);
}

// Check for delete action
if (isset($_GET['delete_id'])) {
    $payment_id = $_GET['delete_id'];

    // Delete the payment from the database
    $query = "DELETE FROM payments WHERE id = '$payment_id'";
    mysqli_query($conn, $query);
}

// Fetch all payments from the database
$query = "SELECT * FROM payments";
$result = mysqli_query($conn, $query);
?>

<?php include('./header.php'); ?>

<?php
// Database connection
include('./header.php');
include('connect.php'); 

// Check for form submission to add payment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_payment'])) {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];

    // Insert the payment into the database
    $query = "INSERT INTO payments (student_id, amount, payment_date, payment_method) 
              VALUES ('$student_id', '$amount', '$payment_date', '$payment_method')";
    mysqli_query($conn, $query);
}

// Check for delete action
if (isset($_GET['delete_id'])) {
    $payment_id = $_GET['delete_id'];

    // Delete the payment from the database
    $query = "DELETE FROM payments WHERE id = '$payment_id'";
    mysqli_query($conn, $query);
}

// Fetch all payments from the database
$query = "SELECT * FROM payments";
$result = mysqli_query($conn, $query);
?>

<?php include('./header.php'); ?>

<!-- Main Content Section -->
<div class="container custom-main-content" style="margin-top: 64px; margin-left: 240px;">
    <h3 class="center-align custom-blue-text">Gestion des Paiements</h3>

    <!-- Add Payment Form -->
    <div class="row">
        <div class="col s12 m6">
            <div class="card custom-hoverable-card">
                <div class="card-content">
                    <span class="card-title">Ajouter un Paiement</span>
                    <form action="payments.php" method="POST">
                        <div class="input-field">
                            <input type="number" id="student_id" name="student_id" required>
                            <label for="student_id">ID de l'Étudiant</label>
                        </div>
                        <div class="input-field">
                            <input type="number" step="0.01" id="amount" name="amount" required>
                            <label for="amount">Montant</label>
                        </div>
                        <div class="input-field">
                            <input type="date" id="payment_date" name="payment_date" required>
                            <label for="payment_date">Date du Paiement</label>
                        </div>
                        <div class="input-field">
                            <select id="payment_method" name="payment_method" required>
                                <option value="Cash">Cash</option>
                                <option value="Card">Card</option>
                                <option value="Online">Online</option>
                            </select>
                            <label for="payment_method">Méthode de Paiement</label>
                        </div>
                        <button type="submit" name="add_payment" class="btn waves-effect waves-light">Ajouter Paiement</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="row">
        <div class="col s12">
            <div class="card custom-hoverable-card">
                <div class="card-content">
                    <span class="card-title">Liste des Paiements</span>
                    <table class="striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ID Étudiant</th>
                                <th>Montant</th>
                                <th>Date du Paiement</th>
                                <th>Méthode</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            while ($payment = mysqli_fetch_assoc($result)) { 
                                echo "<tr>";
                                echo "<td>" . $payment['id'] . "</td>";
                                echo "<td>" . $payment['student_id'] . "</td>";
                                echo "<td>" . $payment['amount'] . " €</td>";
                                echo "<td>" . $payment['payment_date'] . "</td>";
                                echo "<td>" . $payment['payment_method'] . "</td>";
                                echo "<td><a href='?delete_id=" . $payment['id'] . "' class='btn red'>Supprimer</a></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<?php include('./footer.php'); ?>

<!-- Materialize JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var elems = document.querySelectorAll('select');
        var instances = M.FormSelect.init(elems);
    });
    
    // Side navigation script
    const sideNav = document.querySelector('.sidenav');
    M.Sidenav.init(sideNav, {
        edge: 'left', // Open from the left
        draggable: true
    });
    
    // Automatically open Add Payment modal on form submission
    const modals = document.querySelectorAll('.modal');
    M.Modal.init(modals);
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modals = document.querySelectorAll('.modal');
        M.Modal.init(modals);

        <?php if (isset($_GET['update_student'])): ?>
            var modal = document.querySelector('#modal2');
            var instance = M.Modal.getInstance(modal);
            instance.open();
        <?php endif; ?>
    });
</script>

<script>
    function displaySelectedImage(event, targetId) {
        const output = document.getElementById(targetId);
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = () => URL.revokeObjectURL(output.src);
    }
</script>

