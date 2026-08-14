
<?php include("header.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hand made by zemuni</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
   <main class="home-page">
   <section class="hero">
  <video class="hero-video" autoplay muted loop playsinline>
    <source src="../assets/images/IMG_3109.MOV" type="video/mp4">
  </video>
  <div class="hero-content">
    <h1>Handmade Accessories</h1>
    <p>Crafted with love, worn with elegance</p>
    <a href="products.php" class="btn">Shop Now</a>
  </div>
</section>
    <section class="gallery  reveal">
        <h6>SEE THE LATEST</h6>
         <h2> WHAT'S NEW </h2>
        <div class="gallery-grid">
           <div class="gallery-card"> 
            <a href="./Phonecharmpage.php"><img src="../assets/images/photo_2025-12-21_09-49-17.jpg" alt="This image is not available"></a>
            <p>phone charm</p>
            <p>600ETB</p></div>
           <div class="gallery-card">
           <a href="./Braceletpage.php"> <img src="../assets/images/photo_2025-12-21_09-49-42.jpg" alt="This image is not available"></a>
            <p>Bracelet</p>
            <p>500ETB</p>
           </div>
            <div class="gallery-card">
           <a href="./Phonecharmpage.php"> <img src="../assets/images/photo_2025-12-21_09-49-08.jpg" alt="This image is not available"></a>
            <p>phone charm</p>
            <p>600ETB</p>
            </div>
            <div class="gallery-card">
           <a href="./keychaindetail/Keychain page.php"> <img src="../assets/images/photo_2025-12-21_09-48-44.jpg" alt="This image is not available"></a>
            <p>Key Chain</p>
            <p>300ETB</p>
            </div>
        </div>
    </section>
    <section class="popular reveal "> 
        <h2>Popular This Week </h2>
        <div class="popular-grid">
            <div class="card"> 
               <img src="../assets/images/photo_2025-12-21_09-49-08.jpg" alt="This image is not available">
                <p>Phone charm</p>
            </div>
             <div class="card">
                <img src="../assets/images/photo_2025-12-21_09-49-43.jpg" alt="">
                <p>Bracelet</p>
            </div>
             <div class="card">
                <img src="../assets/images/photo_2025-12-21_09-49-07.jpg" alt="This image is not available">
                <p>Phone charm</p>
            </div>
            <div class="card">
                <img src="../assets/images/photo_2025-12-21_09-48-44.jpg" alt="This image is not available">
                <p>Key chain</p>
            </div>
        </div>
    </section>
    <section class="category-section  reveal">
    <h6>GET SOME INSPIRATION</h6>
    <h2>What Are You Looking For</h2>

    <div class="category-grid">
        <a href="./products.php#phone-charm" class="category-card">
            <img src="../assets/images/photo_2025-12-21_09-49-08.jpg" alt="Phone Charm">
            <span>Phone Charm</span>
        </a>

        <a href="./products.php#bracelet" class="category-card">
            <img src="../assets/images/photo_2025-12-21_09-49-42.jpg" alt="Bracelet">
            <span>Bracelet</span>
        </a>

        <a href="./products.php#keychain" class="category-card">
            <img src="../assets/images/photo_2025-12-21_09-48-44.jpg" alt="Key Chain">
            <span>Key Chain</span>
        </a>
    </div>
</section>
   </main>
   <script> const reveals = document.querySelectorAll(".reveal");

window.addEventListener("scroll", () => {
  reveals.forEach(el => {
    const top = el.getBoundingClientRect().top;
    if (top < window.innerHeight - 100) {
      el.classList.add("active");
    }
  });
});

  const heroVideo = document.querySelector(".hero-video");
  heroVideo.playbackRate = 0.5; 

  const hamburger = document.querySelector(".hamburger");
  const nav = document.querySelectorAll(".nav");

  hamburger.addEventListener("click", () => {
    nav.classList.toggle("show");
  });





</script>
  
<?php include("footer.php"); ?>
</body>
</html>





