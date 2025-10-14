<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us | Dr. Llagas Clinic</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #e3f2fd;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .floating-container {
      background: linear-gradient(to right, #e0f7fa, #fce4ec);
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
      max-width: 1000px;
      width: 100%;
      padding: 40px;
      position: relative;
    }

    .home-icon {
      position: absolute;
      top: 20px;
      left: 20px;
    }

    .home-icon a {
      font-size: 1.2rem;
      text-decoration: none;
    }

    .about-title {
      color: #0077b6;
      font-weight: 700;
    }

    .about-text {
      font-size: 1.1rem;
      color: #333;
      line-height: 1.7;
    }

    .img-grid img {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <div class="floating-container">
    
    <!-- Home Icon -->
    <div class="home-icon">
      <a href="/" class="btn btn-outline-primary">
        <i class="bi bi-house-door-fill"></i> Home
      </a>
    </div>

    <!-- About Us Content -->
      <div class="row align-items-center justify-content-between g-5 mt-5">
        
        <!-- Text Column -->
        <div class="col-lg-6">
          <span class="text-uppercase text-muted fw-semibold">Our Story</span>
          <h2 class="display-5 about-title mb-4">About Us</h2>
          <p class="about-text">
            Welcome to <strong>Dr. Joel V. Llagas Pediatric Clinic</strong>, your trusted partner in nurturing healthy, happy children. Led by Dr. Joel V. Llagas, a dedicated Pediatrician and Infant, Child, and Adolescent Care Specialist, our clinic provides expert medical care with a heart.
          </p>
          <p class="about-text">
            We believe that every child deserves attentive, personalized healthcare in a warm and welcoming environment. From routine check-ups to developmental guidance, our team is here to support your child’s journey with compassion and professionalism.
          </p>
          <p class="about-text">
            📍 <strong>Clinic Location:</strong> Cuerdo Extension Street, Barangay 17, Gingoog City<br>
            📞 <strong>Contact:</strong> +63 935 600 4093<br>
            💬 <strong>Visit us on Facebook</strong> for updates and parenting tips
          </p>
        </div>

        <!-- Image Grid -->
        <div class="col-lg-6 img-grid">
          <div class="row g-3">
            <div class="col-6">
              <img src="https://freefrontend.dev/assets/square.png" alt="Clinic image 1" class="img-fluid">
            </div>
            <div class="col-6">
              <img src="https://freefrontend.dev/assets/square.png" alt="Clinic image 2" class="img-fluid">
            </div>
            <div class="col-6">
              <img src="https://freefrontend.dev/assets/square.png" alt="Clinic image 3" class="img-fluid">
            </div>
            <div class="col-6">
              <img src="https://freefrontend.dev/assets/square.png" alt="Clinic image 4" class="img-fluid">
            </div>
          </div>
        </div>

</div>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>