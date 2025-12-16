<?php
session_start();
if(!isset($_SESSION['access'])){
  header('location:login.php');
}
?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SkyGo — Book Flights</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{
      --indigo:#3f51b5;       /* primary */
      --indigo-deep:#283593;  /* darker */
      --accent:#00a9e0;       /* cyan accent similar to airline vibes */
    }

    body{
      font-family: system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji";
    }

    /* Navbar */
    .navbar{
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,.08);
    } 

    .navbar .nav-link{
      font-weight:600;
    }

    .btn-primary{
      background:var(--indigo);
      border-color:var(--indigo);
      } 

    .btn-primary:hover{
      background:var(--indigo-deep);
      border-color:var(--indigo-deep);
      } 

    /* Hero */
    .hero{
      position: relative;
      color:#fff;
      overflow:hidden;
      background: linear-gradient(120deg, var(--indigo) 0%, var(--indigo-deep) 100%);
      min-height: 62vh;
      display:flex; 
      align-items:center; 
    }
    .hero:after{ /* subtle pattern overlay */
      content:""; 
      position:absolute; 
      inset:0; 
      opacity:.15;
      background: radial-gradient(circle at 20% 20%, #fff 0 1px, transparent 1px) 0 0/22px 22px;
      pointer-events:none;
    }

    .search-card{
      border:0; 
      box-shadow:0 15px 45px rgba(0,0,0,.25); 
      border-radius:1rem;
    }

    .badge-soft{
      background:rgba(255,255,255,.2); 
      border:1px solid rgba(255,255,255,.35);
    }

    /* Section headers */
    .section-title{
      font-weight:800;
    }

    /* Deal cards */
    .deal{
      transition:transform .2s ease, box-shadow .2s ease; 
      border:0;
    }

    .deal:hover{
      transform:translateY(-6px); 
      box-shadow:0 12px 30px rgba(0,0,0,.15);
    } 

    .deal .price{
      color:var(--indigo-deep); 
      font-weight:800;
    }

    /* Footer */
    footer{
      background:#0f172a; 
      color:#cbd5e1;
    }

    footer a{
      color:#cbd5e1; 
      text-decoration:none;
    }
    
    footer a:hover{
      color:#fff;
    }

    /* Utilities */
    .rounded-2xl{
      border-radius:1rem;
    }

    .form-label{
      font-weight:600;
    }

    /* Flight pill tabs */
    .pill .nav-link{
      color:#fff; 
      border:1px solid rgba(255,255,255,.25);
    }

    .pill .nav-link.active{
      background:#fff; 
      color:var(--indigo-deep);
    }

    @media (max-width: 991px){
      .hero{
        min-height: 80vh;
      }
    }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <i class="bi bi-airplane-fill text-primary"></i>
        <span class="fw-bold">SkyGo</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#deals">Deals</a></li>
          <li class="nav-item"><a class="nav-link" href="#addons">Add‑ons</a></li>
          <li class="nav-item"><a class="nav-link" href="#why">Why SkyGo</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-primary" href="#book">Book now</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-danger" href="logout.php">Log out</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-danger" href="cancelpanel.php">Your Bookings</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO + SEARCH -->
  <header class="hero" id="book">
    <div class="container position-relative py-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-6 text-center text-lg-start">
          <span class="badge rounded-pill badge-soft px-3 py-2">On‑time, low‑fare flights</span>
          <h1 class="display-5 fw-bold mt-3">Fly brighter with <span class="text-warning">SkyGo</span></h1>
          <p class="lead mb-4">Simple bookings, transparent fares, and flexible add‑ons. Your next trip starts here.</p>
          <ul class="list-unstyled small opacity-75 mb-0">
            <li class="mb-1"><i class="bi bi-check2-circle me-2"></i>Free web check‑in</li>
            <li class="mb-1"><i class="bi bi-check2-circle me-2"></i>No hidden charges</li>
            <li class="mb-1"><i class="bi bi-check2-circle me-2"></i>24×7 support</li>
          </ul>
        </div>
        <div class="col-lg-6">
          <div class="card search-card bg-white rounded-2xl p-3 p-md-4">
            <ul class="nav nav-pills pill gap-2 mb-3" id="tripTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="oneway-tab" data-bs-toggle="pill" data-bs-target="#oneway" type="button" role="tab" aria-controls="oneway" aria-selected="true">One‑way</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="round-tab" data-bs-toggle="pill" data-bs-target="#round" type="button" role="tab" aria-controls="round" aria-selected="false">Round trip</button>
              </li>
            </ul>

            <div class="tab-content" id="tripTabContent">
              <!-- ONEWAY FORM -->
              <form class="row g-3" method="POST" action="search.php">
            <div class="col-12 col-md-6">
            <label class="form-label" for="from1">From</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
               <input id="from1" name="from" class="form-control" placeholder="City code (e.g., DEL)" required>
           </div>
        </div>
         <div class="col-12 col-md-6">
          <label class="form-label" for="to1">To</label>
         <div class="input-group">
            <span class="input-group-text"><i class="bi bi-geo"></i></span>
           <input id="to1" name="to" class="form-control" placeholder="City code (e.g., BLR)" required>
       </div>
    </div>

         <div class="col-12 col-md-6">
         <label class="form-label" for="date1">Departure date</label>
       <input id="date1" name="date" type="date" class="form-control" required>
      </div>
      <div class="col-12 d-grid">
        <button class="btn btn-primary btn-lg" type="submit"><i class="bi bi-search me-2" href="search.php"></i>Search flights</button>
      </div>
</form>
  </header>




  <!-- PROMO STRIP -->
  <div class="py-3" style="background: linear-gradient(90deg, var(--indigo) 0%, var(--accent) 100%); color:#fff;">
    <div class="container d-flex flex-column flex-md-row gap-2 align-items-center justify-content-between">
      <div class="small"><i class="bi bi-lightning-charge-fill me-2"></i>Monsoon sale: flat 15% off with code <strong>SKYMON</strong></div>
      <a href="#deals" class="btn btn-outline-light btn-sm">Grab deals</a>
    </div>
  </div>

  <section id="deals" class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
      <h2 class="section-title mb-0">Trending deals</h2>
      <a href="#moreDeals" class="link-primary" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="moreDeals">
        View all
      </a>
    </div>

    <div class="row g-4">
      <!-- First 4 deal cards -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card deal rounded-2xl">
          <img src="assets/delhi.webp" class="card-img-top" alt="Delhi skyline"/>
          <div class="card-body">
            <h5 class="card-title">Mumbai → Delhi</h5>
            <p class="card-text small text-muted mb-2">Non-stop • 2h 10m</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price fs-4">₹3,499</span>
              <a href="#book" class="btn btn-outline-primary btn-sm">Book</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card deal rounded-2xl">
          <img src="assets/goa org.jpg" class="card-img-top" alt="Goa beach"/>
          <div class="card-body">
            <h5 class="card-title">Bengaluru → Goa</h5>
            <p class="card-text small text-muted mb-2">Non-stop • 1h 5m</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price fs-4">₹2,199</span>
              <a href="#book" class="btn btn-outline-primary btn-sm">Book</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card deal rounded-2xl">
          <img src="assets/kolkata.jpg" class="card-img-top" alt="Kolkata"/>
          <div class="card-body">
            <h5 class="card-title">Delhi → Kolkata</h5>
            <p class="card-text small text-muted mb-2">Non-stop • 2h 15m</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price fs-4">₹3,799</span>
              <a href="#book" class="btn btn-outline-primary btn-sm">Book</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card deal rounded-2xl">
          <img src="assets/hydrabad.avif" class="card-img-top" alt="Hyderabad"/>
          <div class="card-body">
            <h5 class="card-title">Chennai → Hyderabad</h5>
            <p class="card-text small text-muted mb-2">Non-stop • 1h 15m</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price fs-4">₹2,699</span>
              <a href="#book" class="btn btn-outline-primary btn-sm">Book</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Collapsible More Deals -->
    <div class="collapse mt-4" id="moreDeals">
      <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-3">
          <div class="card deal rounded-2xl">
            <img src="assets/delhi2.jpeg" class="card-img-top" alt="Chennai"/>
            <div class="card-body">
              <h5 class="card-title">Delhi → Chennai</h5>
              <p class="card-text small text-muted mb-2">Non-stop • 2h 40m</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="price fs-4">₹4,299</span>
                <a href="#book" class="btn btn-outline-primary btn-sm">Book</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
          <div class="card deal rounded-2xl">
            <img src="assets/mumbai.jpeg" class="card-img-top" alt="Mumbai"/>
            <div class="card-body">
              <h5 class="card-title">Kolkata → Mumbai</h5>
              <p class="card-text small text-muted mb-2">Non-stop • 2h 30m</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="price fs-4">₹3,999</span>
                <a href="#book" class="btn btn-outline-primary btn-sm">Book</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
          <div class="card deal rounded-2xl">
            <img src="assets/jaipur2.jpeg" class="card-img-top" alt="Jaipur"/>
            <div class="card-body">
              <h5 class="card-title">Mumbai → Jaipur</h5>
              <p class="card-text small text-muted mb-2">Non-stop • 1h 40m</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="price fs-4">₹2,899</span>
                <a href="#book" class="btn btn-outline-primary btn-sm">Book</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
          <div class="card deal rounded-2xl">
            <img src="assets/ahmedabad2.jpeg" class="card-img-top" alt="Ahmedabad"/>
            <div class="card-body">
              <h5 class="card-title">Delhi → Ahmedabad</h5>
              <p class="card-text small text-muted mb-2">Non-stop • 1h 30m</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="price fs-4">₹2,499</span>
                <a href="#book" class="btn btn-outline-primary btn-sm">Book</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>


  <!-- ADD-ONS -->
<section id="addons" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title mb-4">Add-ons & services</h2>
    <div class="row g-4">
      <!-- Extra baggage -->
      <div class="col-md-4">
        <div class="card h-100 rounded-2xl">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-luggage fs-3 text-primary me-2"></i>
              <h5 class="mb-0">Extra baggage</h5>
            </div>
            <p class="text-muted">Pre-book additional baggage at discounted rates and breeze through the airport.</p>
            <a href="#" class="link-primary" data-bs-toggle="modal" data-bs-target="#baggageModal">Learn more</a>
          </div>
        </div>
      </div>
      <!-- Meals on board -->
      <div class="col-md-4">
        <div class="card h-100 rounded-2xl">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-cup-hot fs-3 text-primary me-2"></i>
              <h5 class="mb-0">Meals on board</h5>
            </div>
            <p class="text-muted">Fresh, tasty meals and snacks. Pre-select your favorites while booking.</p>
            <a href="#" class="link-primary" data-bs-toggle="modal" data-bs-target="#mealsModal">See menu</a>
          </div>
        </div>
      </div>
      <!-- Upgrade -->
      <div class="col-md-4">
        <div class="card h-100 rounded-2xl">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-lightning fs-3 text-primary me-2"></i>
              <h5 class="mb-0">Fast-forward</h5>
            </div>
            <p class="text-muted">Priority check-in and boarding to save time and avoid queues.</p>
            <a href="#" class="link-primary" data-bs-toggle="modal" data-bs-target="#upgradeModal">Upgrade</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modals -->
<!-- Baggage Modal -->
<div class="modal fade" id="baggageModal" tabindex="-1" aria-labelledby="baggageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-2xl">
      <div class="modal-header">
        <h5 class="modal-title" id="baggageModalLabel">Extra Baggage Options</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group">
          <li class="list-group-item d-flex justify-content-between align-items-center">
            +5kg baggage <span class="badge bg-primary rounded-pill">₹499</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            +10kg baggage <span class="badge bg-primary rounded-pill">₹899</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            +15kg baggage <span class="badge bg-primary rounded-pill">₹1299</span>
          </li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" href="#deals">Add to booking</button>
      </div>
    </div>
  </div>
</div>

<!-- Meals Modal -->
<div class="modal fade" id="mealsModal" tabindex="-1" aria-labelledby="mealsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-2xl">
      <div class="modal-header">
        <h5 class="modal-title" id="mealsModalLabel">Meals on Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><strong>Veg Meal</strong> – Paneer Butter Masala + Rice <span class="float-end text-primary">₹299</span></div>
        <div class="mb-2"><strong>Non-Veg Meal</strong> – Chicken Curry + Rice <span class="float-end text-primary">₹349</span></div>
        <div class="mb-2"><strong>Snack Box</strong> – Sandwich + Juice <span class="float-end text-primary">₹199</span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary">Add to booking</button>
      </div>
    </div>
  </div>
</div>

<!-- Upgrade Modal -->
<div class="modal fade" id="upgradeModal" tabindex="-1" aria-labelledby="upgradeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-2xl">
      <div class="modal-header">
        <h5 class="modal-title" id="upgradeModalLabel">Fast-forward Services</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">Upgrade your travel experience:</p>
        <ul class="list-group">
          <li class="list-group-item">Priority check-in <span class="float-end text-primary">₹199</span></li>
          <li class="list-group-item">Priority boarding <span class="float-end text-primary">₹149</span></li>
          <li class="list-group-item">Both services combo <span class="float-end text-primary">₹299</span></li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary">Add to booking</button>
      </div>
    </div>
  </div>
</div>

  
  <!-- WHY US -->
  <section id="why" class="py-5">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <img class="img-fluid rounded-2xl" alt="Cabin crew" src="assets/air_hostess 2.webp"/>
        </div>
        <div class="col-lg-6">
          <h2 class="section-title">Why fly SkyGo?</h2>
          <p class="lead">We combine on‑time performance with friendly service and transparent pricing.</p>
          <div class="row g-3">
            <div class="col-12">
              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-clock-history fs-3 text-primary"></i>
                <div>
                  <h6 class="mb-1">On‑time guarantee</h6>
                  <p class="mb-0 text-muted">Industry‑leading punctuality across major routes.</p>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-wifi fs-3 text-primary"></i>
                <div>
                  <h6 class="mb-1">In‑flight Wi‑Fi*</h6>
                  <p class="mb-0 text-muted">Browse and stream on select aircraft. *Where available.</p>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-shield-check fs-3 text-primary"></i>
                <div>
                  <h6 class="mb-1">Safe, clean cabins</h6>
                  <p class="mb-0 text-muted">Rigorous cleaning and modern fleets for peace of mind.</p>
                </div>
              </div>
            </div>
          </div>
          <a href="#book" class="btn btn-primary mt-3">Start booking</a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="pt-5 pb-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5 class="text-white">SkyGo</h5>
          <p class="small">Low fares. High care. Book domestic and international flights with confidence.</p>
        </div>
        <div class="col-md-2">
          <h6 class="text-white">Company</h6>
          <ul class="list-unstyled small">
            <li><a href="#">About us</a></li>
            <li><a href="#">Careers</a></li>
            <li><a href="#">Press</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h6 class="text-white">Support</h6>
          <ul class="list-unstyled small">
            <li><a href="#">Help center</a></li>
            <li><a href="#">Manage booking</a></li>
            <li><a href="#">Refunds</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h6 class="text-white">Get the app</h6>
          <div class="d-flex gap-2">
            <a class="btn btn-outline-light btn-sm" href="#"><i class="bi bi-apple me-1"></i>App Store</a>
            <a class="btn btn-outline-light btn-sm" href="#"><i class="bi bi-google-play me-1"></i>Play Store</a>
          </div>
        </div>
      </div>
      <hr class="border-secondary my-4">
      <div class="d-flex flex-column flex-md-row justify-content-between small">
        <span>© <span id="year"></span> SkyGo Airlines</span>
        <div class="d-flex gap-3">
          <a href="#">Terms</a><a href="#">Privacy</a><a href="#">Cookie policy</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Set min date = today for date inputs
    const today = new Date().toISOString().split('T')[0];
    document.querySelectorAll('input[type="date"]').forEach(el => el.min = today);

    // Swap functionality for Oneway and Round trip
    function wireSwap(btnId, fromId, toId){
      const btn = document.getElementById(btnId);
      const from = document.getElementById(fromId);
      const to = document.getElementById(toId);
      btn?.addEventListener('click',()=>{[from.value, to.value] = [to.value, from.value]; from.focus();});
    }
    wireSwap('swap1','from1','to1');
    wireSwap('swap2','from2','to2');

    // Footer year
    document.getElementById('year').textContent = new Date().getFullYear();


  </script>
</body>
</html>