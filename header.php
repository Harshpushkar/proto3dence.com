<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>3DPlex — Hero Section</title>
  <link rel="icon" type="image/png" href="assets/image/favicon.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/script.js" defer></script>
</head>

<body>
 <!-- Header -->
  <header class="topbar py-2 border-bottom bg-white shadow-sm">
    <div class="container">
      <div class="row align-items-center">

        <!-- Logo -->
        <div class="col-6 col-lg-3 d-flex align-items-center">
          <a href="index.php" class="d-flex align-items-center text-decoration-none">
            <img src="assets/image/projlogo.png" alt="logo" style="height:38px;object-fit:contain;opacity:.95;">
          </a>
        </div>

        <!-- Toggle Button for Mobile -->
        <div class="col-6 d-lg-none text-end">
          <button id="navToggleBtn" class="btn border-0 p-1" type="button" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <i id="navToggleIcon" class="bi bi-list fs-2"></i>
          </button>
        </div>

        <!-- Navbar Links -->
        <div class="col-lg-9 collapse d-lg-flex justify-content-center justify-content-lg-end" id="navbarNav">
          <ul class="nav flex-column flex-lg-row align-items-center text-center w-100 w-lg-auto mt-3 mt-lg-0">
            <li class="nav-item mx-lg-3">
              <a class="nav-link" href="index.php"><i class="bi bi-house-door me-2"></i>Home</a>
            </li>
            <li class="nav-item mx-lg-3">
              <a class="nav-link" href="about.php"><i class="bi bi-people me-2"></i>About Us</a>
            </li>
            <li class="nav-item mx-lg-3">
              <a class="nav-link" href="service.php"><i class="bi bi-gear me-2"></i>Services</a>
            </li>
            <li class="nav-item mx-lg-3">
              <a class="nav-link" href="project.php"><i class="bi bi-kanban me-2"></i>Projects</a>
            </li>
            <li class="nav-item ms-lg-4">
              <a href="contact.php" class="btn btn-outline-dark btn-sm rounded-pill px-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-envelope me-1"></i>Contact Us
              </a>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </header>

  <!-- Navbar Custom Styles -->
  <style>
    @media (max-width: 991px) {
      #navbarNav {
        background-color: #0d6efd;
        border-radius: 10px;
        margin-top: 10px;
        padding: 10px 0;
      }
      .nav-link {
        color: white !important;
        font-weight: 500;
        padding: 8px 0;
      }
      .btn {
        background-color: white;
        color: #0d6efd;
        border: none;
        font-weight: 500;
      }
    }

    @media (min-width: 992px) {
      .nav-link {
        color: #6c757d;
        font-weight: 500;
        transition: color 0.3s ease;
      }
      .nav-link:hover {
        color: #0d6efd;
      }
      .nav-item {
        display: flex;
        align-items: center;
      }
    }
  </style>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom Toggle Script -->
  <script>
  (function() {
    const navbarEl = document.getElementById('navbarNav');
    const toggleBtn = document.getElementById('navToggleBtn');
    const toggleIcon = document.getElementById('navToggleIcon');

    if (!navbarEl || !toggleBtn) return;

    // Create Bootstrap Collapse instance (disable auto-toggle)
    const bsCollapse = new bootstrap.Collapse(navbarEl, { toggle: false });

    // Toggle open/close on button click
    toggleBtn.addEventListener('click', () => {
      if (navbarEl.classList.contains('show')) {
        bsCollapse.hide();
      } else {
        bsCollapse.show();
      }
    });

    // Update icon when shown/hidden
    navbarEl.addEventListener('shown.bs.collapse', () => {
      if (toggleIcon) toggleIcon.className = 'bi bi-x fs-2'; // × icon
      toggleBtn.setAttribute('aria-expanded', 'true');
    });

    navbarEl.addEventListener('hidden.bs.collapse', () => {
      if (toggleIcon) toggleIcon.className = 'bi bi-list fs-2'; // ☰ icon
      toggleBtn.setAttribute('aria-expanded', 'false');
    });

    // Close navbar on nav-link click (mobile)
    navbarEl.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 992) {
          bsCollapse.hide();
        }
      });
    });

    // Close navbar on clicking outside (mobile)
    document.addEventListener('click', (e) => {
      if (window.innerWidth >= 992) return;
      if (!navbarEl.classList.contains('show')) return;

      if (navbarEl.contains(e.target) || toggleBtn.contains(e.target)) return;

      bsCollapse.hide();
    });
  })();
  </script>
<!-- Bootstrap JS Bundle (for toggle button to work) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

