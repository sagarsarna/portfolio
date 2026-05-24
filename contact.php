<?php
session_start();
?>
<!doctype html>
<html lang="en" dir="ltr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="css/contact.css">

  <title>Contact Me</title>
</head>

<body>

  <nav class="navbar navbar_o navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand company-name" href="index.html">Portfolio</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto nav-links">
          <li class="nav-item"><a href="index.html" class="nav-icon"><i class='bx bxs-home'></i> Home</a></li>
          <li class="nav-item"><a href="about.html" class="nav-icon"><i class='bx bxs-id-card'></i> About Us</a></li>
          <li class="nav-item"><a href="contact.php" class="nav-icon active"><i class='bx bxs-contact'></i> Contact</a></li>
          <li class="nav-item"><a href="skill.html" class="nav-icon"><i class='bx bx-user-pin'></i> Service</a></li>
          <li class="nav-item"><a href="portfolio.html" class="nav-icon"><i class='bx bxs-report'></i> Portfolio</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="contact section">
    <div class="container">
      <div class="row">
        <div class="section-title padd-15">
          <h2>Contact Me</h2>
        </div>
      </div>

      <h3 class="contact-title padd-15">Have any question?</h3>
      <h4 class="contact-sub-title padd-15">I'm available for you</h4>

      <div class="row">
        <div class="contact-info-item padd-15">
          <div class="icons"><i class='bx bxs-phone bxi'></i></div>
          <h4>Call Me</h4>
          <p>+91 92686 88471</p>
        </div>

        <div class="contact-info-item padd-15">
          <div class="icons"><i class='bx bxs-map-pin bxi'></i></div>
          <h4>Address</h4>
          <p>Nangloi, Delhi</p>
        </div>

        <div class="contact-info-item padd-15">
          <div class="icons"><i class='bx bxs-envelope bxi'></i></div>
          <h4>Email</h4>
          <p>sagarmsarna@gmail.com</p>
        </div>

        <div class="contact-info-item padd-15">
          <div class="icons"><i class='bx bx-code-alt bxi'></i></div>
          <h4>Website</h4>
          <p>codesmasher.wuaze.com</p>
        </div>
      </div>

      <h3 class="contact-title padd-15 contact-end">Send Me a Message</h3>
      <h4 class="contact-sub-title padd-15">I reply very quickly</h4>

      <div class="row">
        <form action="sends.php" method="POST">
          <div class="contact-form">
            <div class="row">
              <div class="form-item col-6 paddz-15">
                <label>Your Name*</label>
                <input type="text" name="name" class="form-control" required>
              </div>

              <div class="form-item col-6 paddz-15">
                <label>Your Email*</label>
                <input type="email" name="email" class="form-control" required>
              </div>
            </div>

            <div class="row">
              <div class="form-item col-12 paddz-15">
                <label>Your Phone*</label>
                <input type="tel" name="phone" class="form-control" required>
              </div>
            </div>

            <div class="row">
              <div class="form-item col-12 paddz-15">
                <label>Your Message*</label>
                <textarea name="message" class="form-control" required></textarea>
              </div>
            </div>

            <div class="row">
              <div class="form-item col-12 paddz-15">
                <!-- IMPORTANT: name="submit" -->
                <button type="submit" name="submit" class="btn">Send Message</button>
              </div>
            </div>

          </div>
        </form>
      </div>

    </div>
  </section>

  <footer>
    <div class="footer-content">
      <div class="footer-center">
        <h2 align="left">Sagar Sarna</h2>
        <p align="left">Full Stack Developer</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <?php if (!empty($_SESSION['status'])): ?>
    <script>
      Swal.fire({
        title: "Thank you!",
        text: <?= json_encode($_SESSION['status']) ?>,
        icon: <?= json_encode($_SESSION['status_type'] ?? 'success') ?>,
      });
    </script>
    <?php
      unset($_SESSION['status']);
      unset($_SESSION['status_type']);
    ?>
  <?php endif; ?>

</body>
</html>
