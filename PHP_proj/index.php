<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lost and Found System</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <!-- Custom Styles -->
  <link rel="stylesheet" href="styles1.css">

  <style>
    /* Hero Section */
    .hero {
      height: 100vh;
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                  url("LF8.jpeg") center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-align: center;
      padding: 0 20px;
    }

    .hero-content {
      max-width: 750px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      padding: 50px;
      border-radius: 15px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      animation: fadeIn 1.2s ease-in-out;
    }

    .hero-content h1 {
      font-size: 3rem;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .hero-content p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      line-height: 1.6;
    }

    /* Features Section */
    .features {
      padding: 60px 20px;
      background: #f9f9f9;
      text-align: center;
    }

    .features h2 {
      margin-bottom: 40px;
      font-size: 2rem;
      color: #333;
    }

    .feature-box {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s ease;
    }

    .feature-box:hover {
      transform: translateY(-5px);
    }

    .feature-box h4 {
      margin-bottom: 15px;
      color: #007bff;
    }

    .feature-box p {
      color: #555;
      font-size: 1rem;
    }

    .how-it-works {
	  padding: 60px 20px;
	  background: #ffffff; /* ✅ White background for better contrast */
	  text-align: center;
	}

	.step {
	  padding: 20px;
	  margin-bottom: 20px;
	  border-left: 5px solid #007bff;
	  background: #f8f9fa; /* ✅ Light grey but not faded */
	  border-radius: 6px;
	  text-align: left;
	  box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05);
	  color: #000; /* ✅ Ensure text is visible */
	}

	.step h5 {
	  font-weight: bold;
	  color: #007bff;
	}

	.step p {
	  color: #333; /* ✅ Dark text for readability */
	}



    .step {
      padding: 20px;
      margin-bottom: 20px;
      border-left: 5px solid #007bff;
      background: #f1f1f1;
      border-radius: 6px;
      text-align: left;
    }

    /* Scroll Button */
    #scrollTopBtn {
      display: none;
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 100;
      font-size: 24px;
      border: none;
      outline: none;
      background: rgba(44, 62, 80, 0.9);
      color: white;
      cursor: pointer;
      padding: 12px 16px;
      border-radius: 50%;
      transition: 0.3s;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    #scrollTopBtn:hover {
      background: rgba(24, 40, 60, 1);
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>

<!-- Include Header -->
<?php include 'include/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Welcome to the Lost and Found System</h1>
    <p>
		Lost something or found someone’s belonging? We make it easy for students and staff of Vivekanand College to report, find, and return lost items safely within campus.
		A simple, secure, and fast way to reconnect lost items with their owners. 
		Browse listings, post reports, and help return valuables where they belong.
    </p>
    <a href="Recent_LF_Post.php" class="btn btn-custom btn-login">Start Now</a>
  </div>
</section>

<!-- Features Section -->
<section class="features">
  <div class="container">
    <h2>Why Use Our Platform?</h2>
    <div class="row">
      <div class="col-md-4">
        <div class="feature-box">
          <h4>Quick Posting</h4>
          <p>Report lost or found items instantly with easy-to-use forms and fast listing updates. </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-box">
          <h4>Verified Users</h4>
          <p> College-verified students only can register. All verified users are registered, ensuring safe and trustworthy interactions between finders and owners.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-box">
          <h4>Real-Time Tracking</h4>
          <p>Monitor your lost item reports and get notified when a matching item is found near you.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works">
  <div class="container">
    <h2>How It Works</h2>
    <div class="step">
      <h5>1️⃣ Register or Login</h5>
      <p>Create an account or sign in to access all features of the platform.</p>
    </div>
    <div class="step">
      <h5>2️⃣ Browse Lost or Found Items</h5>
      <p>Browse through recent lost and found posts shared by other students.</p>
    </div>
    <div class="step">
      <h5>3️⃣ Connect with Owners</h5>
      <p>Our system matches posts and helps you reach out to the rightful owner securely.</p>
    </div>
  </div>
</section>


<!-- Include Footer -->
<?php include 'include/footer.php'; ?>

<!-- Scroll to Top Button -->
<button id="scrollTopBtn" title="Go to top">↑</button>

<script src="js/bootstrap.bundle.min.js"></script>
<script>
  window.onscroll = function() {scrollFunction()};
  function scrollFunction() {
    let btn = document.getElementById("scrollTopBtn");
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
      btn.style.display = "block";
    } else {
      btn.style.display = "none";
    }
  }
  document.getElementById("scrollTopBtn").addEventListener("click", function(){
    window.scrollTo({top: 0, behavior: 'smooth'});
  });
</script>

</body>
</html>
