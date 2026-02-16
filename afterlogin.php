<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Get user email
$user_email = $_SESSION['email'];

// Logout logic
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DAZZLE BEAUTY PARLOUR - Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

  <style>
   /* ===== GLOBAL ===== */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fff;color:#333;line-height:1.6;}

/* ===== HEADER ===== */
header{
position:fixed;top:0;width:100%;
background:rgba(0,0,0,0.85);
backdrop-filter:blur(8px);
padding:18px 6%;
display:flex;justify-content:space-between;align-items:center;
z-index:1000;
}

.logo{
font-family:'Playfair Display',serif;
color:#ffb6c1;
font-size:24px;
font-weight:700;
}

nav{display:flex;gap:30px;}

nav a{
color:#fff;text-decoration:none;font-size:15px;
position:relative;
}

nav a::after{
content:'';position:absolute;bottom:-5px;left:0;
width:0;height:2px;background:#ff4081;
transition:0.3s;
}
nav a:hover::after{width:100%;}

.login-btn{
background:#ff4081;color:#fff;border:none;
padding:10px 24px;border-radius:30px;
cursor:pointer;font-weight:500;
}

/* ===== HERO ===== */
.hero{
min-height:100vh;
background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e') center/cover no-repeat;
display:flex;align-items:center;justify-content:space-between;
padding:120px 6% 60px;color:#fff;flex-wrap:wrap;
}

.hero-text{max-width:560px;}

.hero h2{
font-family:'Playfair Display',serif;
font-size:54px;margin:20px 0;
}

.hero button{
background:#ff4081;border:none;color:#fff;
padding:15px 34px;border-radius:30px;
font-size:16px;cursor:pointer;
box-shadow:0 8px 20px rgba(255,64,129,0.4);
}

/* Map */
.map iframe{
width:260px;height:260px;border-radius:50%;
border:5px solid #ff4081;
}

/* ===== SERVICES ===== */
.services{
padding:100px 6%;
background:#ffbcbc;
text-align:center;
}

.services h3{
font-family:'Playfair Display',serif;
font-size:38px;margin-bottom:60px;
}

.price-container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}

.price-section{
background:#fff;padding:28px;border-radius:18px;
box-shadow:0 12px 35px rgba(0,0,0,0.08);
transition:0.3s;text-align:left;
}

.price-section:hover{transform:translateY(-8px);}

.price-section h4{
font-family:'Playfair Display',serif;
font-size:22px;color:#ff4081;
margin-bottom:18px;text-align:center;
}

.price-section li{
display:flex;justify-content:space-between;
padding:10px 0;border-bottom:1px dashed #ddd;
}

.price-section span{font-weight:600;}

/* ===== CTA ===== */
.cta{
padding:90px 6%;
text-align:center;
background:linear-gradient(to right,#ff4081,#ff7aa2);
color:#fff;
}

.cta h3{
font-family:'Playfair Display',serif;
font-size:36px;margin-bottom:25px;
}

.cta button{
background:#fff;color:#ff4081;border:none;
padding:15px 38px;border-radius:30px;
font-weight:600;cursor:pointer;
}

/* ===== FOOTER ===== */
footer{
background:#111;color:#bbb;text-align:center;
padding:30px 6%;font-size:14px;
}

/* ===== WHATSAPP ===== */
.whatsapp{
position:fixed;bottom:25px;right:25px;
background:#25D366;color:#fff;
padding:15px 20px;border-radius:40px;
text-decoration:none;font-weight:500;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* ===== MOBILE ===== */
@media(max-width:768px){
nav{display:none;}
.hero{flex-direction:column;text-align:center;}
.hero h2{font-size:36px;}
.map iframe{width:200px;height:200px;}
}
  </style>

<script>
  window.va = window.va || function () { (window.vaq = window.vaq || []).push(arguments); };
</script>
<script defer src="/_vercel/insights/script.js"></script>
</head>

<body>

<header>
<div class="logo">Dazzle Beauty Parlour</div>
<nav>
<a href="index.html">Home</a>
<a href="pricelist.html">Services</a>
<a href="login.php">Contact</a>
</nav>

</header>

<section class="hero">
<div class="hero-text">
<h4>Mon-Sat: 10 AM — 7 PM</h4>
<h4>Phone: +91 9113668125</h4>

<h2>Reveal Your Natural Glow</h2>

<p>
Experience premium beauty services tailored just for you.
Where elegance meets expertise.
</p>

<button onclick="window.location.href='booking.php'">
Book Appointment
</button>
</div>

<div class="map">
<iframe
src="https://www.google.com/maps?q=Dazzle%20Ladies%20Beauty%20Parlour%20Surathkal&output=embed"
loading="lazy">
</iframe>
</div>
</section>


<section class="services">
<h3>Our Services & Price List</h3>

<div class="price-container">

<!-- FACIALS -->
<div class="price-section">
<h4>Facials</h4>
<ul>
<li>Herbal Facial <span>₹1499</span></li>
<li>Golden Facial <span>₹1299</span></li>
<li>Fruit Facial <span>₹999</span></li>
<li>Wine Facial <span>₹799</span></li>
<li>Papaya Facial <span>₹549</span></li>
<li>De-Tan Facial <span>₹599</span></li>
<li>Mixed Fruit Facial <span>₹499</span></li>
</ul>
</div>

<!-- CLEAN-UP -->
<div class="price-section">
<h4>Clean-Up</h4>
<ul>
<li>De-Tan <span>₹349</span></li>
<li>VLCC Gold <span>₹499</span></li>
<li>Nature’s Gold <span>₹399</span></li>
<li>Wine <span>₹349</span></li>
<li>Herbal <span>₹299</span></li>
<li>Fruits <span>₹299</span></li>
</ul>
</div>

<!-- BLEACH & SPA -->
<div class="price-section">
<h4>Bleach / Spa</h4>
<ul>
<li>VLCC Gold (Without Ammonia) <span>₹499</span></li>
<li>Nature’s Gold <span>₹299</span></li>
<li>Olivia Gold (Without Ammonia) <span>₹349</span></li>
<li>Pedicure <span>₹599</span></li>
<li>Manicure <span>₹399</span></li>
<li>Hair Spa <span>₹649</span></li>
<li>Shampoo Wash <span>₹499</span></li>
</ul>
</div>

<!-- WAXING -->
<div class="price-section">
<h4>Waxing</h4>
<ul>
<li>Hand <span>₹300</span></li>
<li>Full Face <span>₹200</span></li>
<li>Leg Full <span>₹600</span></li>
<li>Full Body <span>₹2499</span></li>
</ul>
</div>

<!-- MEHENDI -->
<div class="price-section">
<h4>Mehendi</h4>
<ul>
<li>Full Mehendi (with wash) <span>₹499</span></li>
<li>Only Apply Full <span>₹300</span></li>
<li>Dye with Wash <span>₹500</span></li>
</ul>
</div>

<!-- THREADING -->
<div class="price-section">
<h4>Threading</h4>
<ul>
<li>Eyebrows <span>₹50</span></li>
<li>Upper Lips <span>₹20</span></li>
<li>Chin <span>₹20</span></li>
<li>Full Face <span>₹150</span></li>
</ul>
</div>

<!-- HAIR CUTS -->
<div class="price-section">
<h4>Hair Cuts</h4>
<ul>
<li>Straight Haircut <span>₹200</span></li>
<li>U Shape Haircut <span>₹250</span></li>
<li>V Shape Haircut <span>₹250</span></li>
<li>Feather Haircut <span>₹400</span></li>
<li>Front Cut <span>₹150</span></li>
<li>Kids Haircut <span>₹180</span></li>
<li>Blunt Haircut <span>₹250</span></li>
</ul>
</div>

</div>
</section>


<a class="whatsapp" href="https://wa.me/919113668125" target="_blank">
  💬 WhatsApp
</a>

<script>
  function bookNow() {
    alert("Booking system coming soon!");
  }

  // Toggle profile dropdown
  function toggleProfile() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
  }

  // Close dropdown if clicked outside
  window.onclick = function(e) {
    if (!e.target.matches('.profile-btn')) {
      const dropdown = document.getElementById('profileDropdown');
      if (dropdown.style.display === 'block') dropdown.style.display = 'none';
    }
  }
  
</script>






<section class="cta">
<h3>Book Your Beauty Session Today</h3>

</section>

<footer>
© 2026 Dazzle Beauty Parlour — All Rights Reserved<br>
Developed by JLT-systems
<a 
href="https://wa.me/919113668125?text=Hello%20I%20want%20to%20book%20an%20appointment"
target="_blank"
style="color: white; text-decoration: none;"
>
(💬 Contact us) <br>Phn: 7996023299, Mail: joswintauro2884@gmail.com
</a>

</footer>

<a class="whatsapp"
href="https://wa.me/917996023299?text=Hello%20I%20want%20to%20book%20an%20appointment"
target="_blank">
💬 WhatsApp
</a>

</body>
</html>
