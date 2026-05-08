<?php
include('./header.php');

// Connect to your database
include('connect.php'); 

// Get the count of students
$studentsQuery = "SELECT COUNT(*) FROM students";
$studentsResult = mysqli_query($conn, $studentsQuery);
$studentsCount = mysqli_fetch_row($studentsResult)[0];

// Get the count of teachers
$teachersQuery = "SELECT COUNT(*) FROM teacher_list";
$teachersResult = mysqli_query($conn, $teachersQuery);
$teachersCount = mysqli_fetch_row($teachersResult)[0];

// Get the count of courses
$coursesQuery = "SELECT COUNT(*) FROM cours";
$coursesResult = mysqli_query($conn, $coursesQuery);
$coursesCount = mysqli_fetch_row($coursesResult)[0];

// Get the total payment amount (if you are storing payments in a payments table)
$paymentsQuery = "SELECT SUM(amount) FROM payments";
$paymentsResult = mysqli_query($conn, $paymentsQuery);
$paymentsAmount = mysqli_fetch_row($paymentsResult)[0];


?>

<style>
  
</style>

<!-- Main Content Section -->
<div class=" custom-main-content" >
  <h3 class="center-align custom-blue-text">Bienvenue dans le Système de Gestion Scolaire</h3>

  <!-- Cards Section -->
  <div class="row custom-row" style="margin-top: 30px;">

    <!-- Number of Students Card -->
    <div class="col s12 m6 l3">
      <div class="card custom-hoverable-card">
        <div class="card-content">
          <span class="card-title">Nombre d'Étudiants</span>
          <h4 class="center-align"><?php echo $studentsCount; ?></h4> <!-- Dynamic number of students -->
        </div>
        <div class="card-action">
          <a href="Students.php" class="custom-blue-text">Voir la Liste</a>
        </div>
      </div>
    </div>

    <!-- Number of Teachers Card -->
    <div class="col s12 m6 l3">
      <div class="card custom-hoverable-card">
        <div class="card-content">
          <span class="card-title">Nombre de Formateurs</span>
          <h4 class="center-align"><?php echo $teachersCount; ?></h4> <!-- Dynamic number of teachers -->
        </div>
        <div class="card-action">
          <a href="Teachers.php" class="custom-blue-text">Voir la Liste</a>
        </div>
      </div>
    </div>

 

   <div class="row custom-row">

    <!-- Number of Courses Card -->
    <div class="col s12 m6 l3">
      <div class="card custom-hoverable-card">
        <div class="card-content">
          <span class="card-title">Nombre de Cours</span>
          <h4 class="center-align"><?php echo $coursesCount; ?></h4> <!-- Dynamic number of courses -->
        </div>
        <div class="card-action">
          <a href="Cours.php" class="custom-blue-text">Voir la Liste</a>
        </div>
      </div>
    </div>

    <!-- Payment Information Card -->
    <div class="col s12 m6 l3">
      <div class="card custom-hoverable-card">
        <div class="card-content">
          <span class="card-title">Informations de Paiement</span>
          <h4 class="center-align"><?php echo $paymentsAmount . " €"; ?></h4> <!-- Dynamic payment information -->
        </div>
        <div class="card-action">
          <a href="payments.php" class="custom-blue-text">Voir les Détails</a>
        </div>
      </div>
    </div>

  </div>
  <div class="row" style="margin-top: 40px;">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">Graphique des Revenus Mensuels</span>
        <div style="position: relative; height: 400px;">
          <canvas id="generalChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

  <!-- Call to Action Section -->
  <div class="row custom-cta-section" style="margin-top: 40px;">
    <div class="col s12">
      <a href="about.php" class="btn-large waves-effect waves-light custom-full-width-btn">En savoir plus sur notre système</a>
    </div>
  </div>

</div>

<!-- Footer -->
<?php include('./footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Materialize JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Initialize all materialize elements like modals, dropdowns, etc.
    var elems = document.querySelectorAll('.modal');
    var instances = M.Modal.init(elems);
  });
  <?php
// Generate monthly income data for chart
$monthlyIncome = [];
for ($i = 1; $i <= 12; $i++) {
  $monthQuery = "SELECT SUM(amount) FROM payments WHERE MONTH(payment_date) = $i";
  $result = mysqli_query($conn, $monthQuery);
  $sum = mysqli_fetch_row($result)[0];
  $monthlyIncome[] = $sum ? $sum : 0;
}
// Close the connection
mysqli_close($conn);
?>

  
</script>
<script>
  const ctx = document.getElementById('generalChart').getContext('2d');

  // Create gradient background
  const gradient = ctx.createLinearGradient(0, 0, 0, 400);
  gradient.addColorStop(0, 'rgba(33, 150, 243, 0.8)');
  gradient.addColorStop(1, 'rgba(33, 150, 243, 0.2)');

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{
        label: 'Revenus mensuels (€)',
        data: [<?php echo implode(',', $monthlyIncome); ?>],
        backgroundColor: gradient,
        borderRadius: 10,
        barThickness: 25,
        hoverBackgroundColor: 'rgba(25, 118, 210, 1)',
        borderSkipped: false
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: true,
          labels: {
            color: '#333',
            font: { size: 14, weight: 'bold' }
          }
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              return '€ ' + context.parsed.y.toFixed(2);
            }
          },
          backgroundColor: '#fff',
          titleColor: '#000',
          bodyColor: '#000',
          borderColor: '#2196f3',
          borderWidth: 1
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: {
            font: { size: 13 },
            color: '#555'
          }
        },
        y: {
          beginAtZero: true,
          ticks: {
            font: { size: 13 },
            color: '#555',
            callback: function(value) {
              return '€' + value;
            }
          },
          grid: {
            drawBorder: false,
            color: '#eee'
          }
        }
      }
    }
  });
</script>
