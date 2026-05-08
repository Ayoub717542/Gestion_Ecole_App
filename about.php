<?php include('header.php'); ?>

<div class="custom-main-content" >
  <div class="row">
    <!-- Main About Section -->
    <div class="col s12">
      <h3 class="center-align blue-text">À propos de notre Système de Gestion Scolaire</h3>
      
      <section class="section">
        <h4>Notre Vision</h4>
        <p>
          Nous visons à révolutionner l'éducation en ligne en fournissant une plateforme intuitive et facile à utiliser pour les étudiants, les enseignants et les administrateurs. Notre objectif est de rendre l'éducation plus accessible et d'améliorer l'interaction entre les différentes parties prenantes du système scolaire.
        </p>
      </section>

      <section class="section">
        <h4>Notre Mission</h4>
        <p>
          Nous nous engageons à fournir un système de gestion scolaire puissant qui simplifie la gestion des étudiants, des enseignants, des cours et des évaluations. Notre mission est de créer un environnement propice à l'apprentissage et au développement personnel de chaque étudiant, tout en facilitant les tâches administratives pour les enseignants et les responsables scolaires.
        </p>
      </section>

      <section class="section">
        <h4>Nos Fonctionnalités Clés</h4>
        <ul>
          <li><i class="fas fa-check-circle"></i> Gestion des étudiants et des enseignants</li>
          <li><i class="fas fa-check-circle"></i> Gestion des cours et des notes</li>
          <li><i class="fas fa-check-circle"></i> Suivi des progrès des étudiants</li>
          <li><i class="fas fa-check-circle"></i> Interface utilisateur intuitive et responsive</li>
          <li><i class="fas fa-check-circle"></i> Accès rapide aux informations académiques</li>
        </ul>
      </section>

      <section class="section">
        <h4>Nos Valeurs</h4>
        <p>
          - **Innovation**: Nous croyons en l'innovation et en la recherche continue pour améliorer notre plateforme.
        </p>
        <p>
          - **Accessibilité**: Nous nous efforçons de rendre l'éducation accessible à tous, partout et à tout moment.
        </p>
        <p>
          - **Collaboration**: Notre plateforme encourage la collaboration entre étudiants, enseignants et administrateurs pour une meilleure expérience d'apprentissage.
        </p>
      </section>

      <section class="section">
        <h4>Notre Équipe</h4>
        <p>
          Notre équipe est composée de professionnels dévoués qui sont passionnés par l'éducation et la technologie. Grâce à leur expertise et à leur engagement, nous avons réussi à créer un système de gestion scolaire qui répond aux besoins de tous les utilisateurs.
        </p>
      </section>
    </div>
  </div>

  <!-- Call to Action -->
  <div class="row">
    <div class="col s12 center-align">
      <a href="index.php" class="btn-large blue">Retour à l'Accueil</a>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>

<!-- Materialize JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<!-- Font Awesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Initialize modals
    var elems = document.querySelectorAll('.modal');
    var instances = M.Modal.init(elems);
  });
</script>

