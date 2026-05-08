<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Système de Gestion Scolaire</title>

  <!-- Materialize CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
  <!-- Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="grey lighten-3">

  <!-- NAVBAR -->
  <nav class="blue darken-4">
    <div class="nav-wrapper ">
      <!-- Logo -->
      <a href="Index.php" class="brand-logo">
        <i class="material-icons left">school</i>Gestion Scolaire
      </a>

      <!-- Left nav -->
      <ul class="left hide-on-med-and-down left-links" style="display: flex;">
        <li><a href="Teachers.php"><i class="material-icons left"></i></a></li>
        <li><a href="students.php"><i class="material-icons left"></i></a></li>
        <li><a href="Cours.php"><i class="material-icons left"></i></a></li>
        <li><a href="about.php"><i class="material-icons left"></i></a></li>
      </ul>

      <!-- Right nav -->
      <ul class="right hide-on-med-and-down right-links">
        <li><a href="login.php"><i class="material-icons">login</i>Connexion</a></li>
        <li><a href="signup.php"><i class="material-icons ">person_add</i>Inscription</a></li>
      </ul>

      <!-- Mobile hamburger -->
      <a href="#" data-target="mobile-nav" class="sidenav-trigger right">
        <i class="material-icons">menu</i>
      </a>
    </div>
  </nav>

  <!-- Fixed Sidebar for Large Screens -->
  <ul class="sidenav sidenav-fixed hide-on-med-and-down custom-sidebar">
    <li class="logo">
      <a href="Index.php" class="blue-text text-darken-4" style="display: flex; align-items: center; padding: 16px;">
        <i class="material-icons">school</i>
        <span style="margin-left: 8px; font-weight: bold;">Gestion Scolaire</span>
      </a>
    </li>
    <li><a href="Teachers.php"><i class="material-icons">person</i>Formateurs</a></li>
    <li><a href="students.php"><i class="material-icons">groups</i>Stagiaires</a></li>
    <li><a href="Cours.php"><i class="material-icons">menu_book</i>Cours</a></li>
    <li><a href="about.php"><i class="material-icons">info</i>À propos</a></li>
    <li><a href="login.php"><i class="material-icons">login</i>Connexion</a></li>
    <li><a href="signup.php"><i class="material-icons">person_add</i>Inscription</a></li>
    <li><a href="logout.php"><i class="material-icons red-text text-darken-2">logout</i><span class="red-text text-darken-2">Déconnexion</span></a></li>
  </ul>

  <!-- Mobile Sidenav -->
  <ul class="sidenav" id="mobile-nav" >
    <li>
      <div class="user-view" >
        <a href="Index.php" style="display: flex; align-items: center;">
          <i class="material-icons blue-text text-darken-4">school</i>
          <span class="bold blue-text text-darken-3" style="margin-left: 4px; font-weight: bold; font-size: 1.1rem;">
            Gestion Scolaire
          </span>
        </a>
      </div>
    </li>
    <li><a href="Teachers.php"><i class="material-icons blue-text text-darken-4">person</i>Formateurs</a></li>
    <li><a href="students.php"><i class="material-icons blue-text text-darken-4">groups</i>Stagiaires</a></li>
    <li><a href="Cours.php"><i class="material-icons blue-text text-darken-4">menu_book</i>Cours</a></li>
    <li><a href="about.php"><i class="material-icons blue-text text-darken-4">info</i>À propos</a></li>
    <li><a href="login.php"><i class="material-icons blue-text text-darken-4">login</i>Connexion</a></li>
    <li><a href="signup.php"><i class="material-icons blue-text text-darken-4">person_add</i>Inscription</a></li>
    <li><a href="logout.php"><i class="material-icons red-text text-darken-2">logout</i><span class="red-text text-darken-2">Déconnexion</span></a></li>
  </ul>



  <!-- Materialize JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var sidenavs = document.querySelectorAll('.sidenav');
      M.Sidenav.init(sidenavs);
    });
  </script>

