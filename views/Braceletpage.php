!<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Handmade Beaded Bracelet — Product</title>
  <link rel="stylesheet" href="../assets/css/style4.css">
 

</head>
<body>
<main class="product-page">
<section class="product-images">
  <img src="../assets/images/stackofhand_green_purple.jpg" alt="Handmade Bracelet" class="main-image">

  <div class="thumbnail-images">
    <img src="../assets/images/stackofhand_green_purple.jpg" alt="Charm view 3" class="product-image">
    <img src="../assets/images/stackofhand_pink_white.jpg" alt="Charm view 1" class="product-image">
    <img src="../assets/images/stackofhand_white_yellow.jpg" alt="Charm view 2" class="product-image">
    <img src="../assets/images/stackofhand_white_grey.jpg" alt="Charm view 5" class="product-image">
    <img src="../assets/images/stackofhand_white_green.jpg" alt="Charm view 4" class="product-image">
    <img src="../assets/images/satckof handsmallbeadspinkwhite.jpg" alt="Charm view 6" class="product-image">
    <img src="../assets/images/purplebracelets.jpg" alt="Charm view 7">
    <img src="../assets/images/bluebracelets.jpg" alt="Charm view 8">
    
  </div>
</section>
<section class="product-info">
  <h1 id="product-name" >Handmade Bracelet</h1>

  <p class="price" id="product-price">500 ETB</p>

  <div class="rating">
    ⭐⭐⭐⭐ <span>(4.5 | 30 reviews)</span>
  </div>
<button class="order" onclick="orderNow('bracelet', 600)">Order Now</button>
</section>
<section class="product-description">
  <h2>Description</h2>
<p>Handmade bracelet made from glass beads and metal findings. Lightweight, durable, and available in multiple colors.</p>
  <ul>
    <li>Materials: glass beads, metal clasp</li>
    <li>Length: 4-5 inches</li>
    <li>Care: wipe with a soft cloth</li>
  </ul>
</section>
<section class="product-colors">
  <h3>Color:</h3>

  <div class="color-options">
    <button type="button" class="color blue" aria-label="Blue"
            data-color="blue"
            data-main="../assets/images/stackofhand_green_purple.jpg"
              data-thumbs="../assets/images/stackofhand_green_purple.jpg,../assets/images/bluebracelets.jpg"></button>

     <button type="button" class="color purple" aria-label="Purple"
            data-color="purple"
            data-main="../assets/images/purplebracelets.jpg"
              data-thumbs="../assets/images/purplebracelets.jpg"></button>

    <button type="button" class="color pink" aria-label="Pink"
            data-color="pink"
        data-main="../assets/images/stackofhand_pink_white.jpg"
          data-thumbs="../assets/images/stackofhand_pink_white.jpg"></button>
          
      <button type="button" class="color red" aria-label="Red"
              data-color="red"
          data-main="../assets/images/satckof handsmallbeadspinkwhite.jpg"
            data-thumbs="../assets/images/satckof handsmallbeadspinkwhite.jpg"></button>

    <button type="button" class="color white" aria-label="green"
            data-color="green"
        data-main="../assets/images/stackofhand_white_green.jpg"
          data-thumbs="../assets/images/stackofhand_white_green.jpg"></button>

    <button type="button" class="color grey" aria-label="grey"
            data-color="grey"
        data-main="../assets/images/stackofhand_white_grey.jpg"
          data-thumbs="../assets/images/stackofhand_white_grey.jpg"></button>

    <button type="button" class="color yellow" aria-label="yellow"
            data-color="yellow"
        data-main="../assets/images/stackofhand_white_yellow.jpg"
          data-thumbs="../assets/images/stackofhand_white_yellow.jpg"></button>
  </div>
</section>

<!-- fix reviews closing tags -->
<section class="product-reviews">
  <div class="reviews-header">
    <h3>Customer Reviews</h3>
    <a href="#" id="toggle-reviews" aria-expanded="false">View all reviews</a>
  </div>

  <div id="reviews-list">
    <article class="review">
      <img src="../assets/images/rev 0.jpg" alt="Customer wearing bracelet" class="review-image">
      <div class="review-content">
        <h4>Alem Yared</h4>
        <p>⭐⭐⭐⭐⭐</p>
        <p>Very beautiful and well made!</p>
      </div>
    </article>

    <article class="review">
      <img src="../assets/images/rev 3.jpg" alt="Customer wearing bracelet" class="review-image">
      <div class="review-content">
        <h4>Alem Yared</h4>
        <p>⭐⭐⭐⭐⭐</p>
        <p>I don't know how I can stop from buying this AHHHHH</p>
      </div>
    </article>

<article class="review">
      <img src="../assets/images/Rev 1.jpg" alt="Customer wearing bracelet" class="review-image">
      <div class="review-content">
        <h4>Alem Yared</h4>
        <p>⭐⭐⭐⭐⭐</p>
        <p>This might be my favorite!</p>
      </div>
    </article>

    <article class="review">
      <img src="../assets/images/rev 2.jpg" alt="Customer photo" class="review-image">
      <div class="review-content">
        <h4>Liya Tariku</h4>
        <p>⭐⭐⭐⭐</p>
        <p>I bought this Bracelet for my daugther and she loves it so much!</p>
      </div>
    </article>

    <article class="review extra-review">
      <img src="../assets/images/rev 4.jpg" alt="Customer photo" class="review-image">
      <div class="review-content">
        <h4>Salem Kenaw</h4>
        <p>⭐⭐⭐⭐⭐</p>
        <p>I have to say this is the best bracelet I've ever bought!</p>
      </div>
    </article>
  </div>
</section>
<script>
const colorButtons = document.querySelectorAll(".color");
let selectedColor = null;

colorButtons.forEach(button => {
  button.addEventListener("click", () => {
    // remove active from all
    colorButtons.forEach(btn => btn.classList.remove("active"));

    // add active to clicked one
    button.classList.add("active");

    // save selected color
    selectedColor = button.dataset.color;
    console.log("Selected color:", selectedColor);
  });
});
const mainImage = document.querySelector(".main-image");
const thumbnailsContainer = document.querySelector(".thumbnail-images");
const productName = document.querySelector('h1')?.textContent?.trim() || 'Handmade Phone Charm';

function attachThumbnailHandlers() {
  if (!thumbnailsContainer || !mainImage) return;
  thumbnailsContainer.querySelectorAll("img").forEach(img => {
    img.addEventListener("click", () => {
      mainImage.src = img.src;
    });
  });
}

colorButtons.forEach(button => {
  button.addEventListener("click", () => {
    colorButtons.forEach(b => b.classList.remove("active"));
    button.classList.add("active");
    selectedColor = button.dataset.color || null;

    const mainSrc = button.dataset.main;
    const thumbs = (button.dataset.thumbs || "").split(",").map(s => s.trim()).filter(Boolean);

    console.log('color click:', { color: selectedColor, mainSrc, thumbs });

    if (mainSrc && mainImage) {
      // test loading the main image and report any load error to console
      const probe = new Image();
      probe.onload = () => { console.log('main image loaded:', mainSrc); mainImage.src = mainSrc; };
      probe.onerror = () => { console.error('main image failed to load:', mainSrc); mainImage.src = mainSrc; };
      probe.src = mainSrc;
    }

    if (thumbnailsContainer && thumbs.length) {
      thumbnailsContainer.innerHTML = thumbs.map(src => `<img src="${src}" alt="">`).join("");
      // probe thumbnails
      thumbs.forEach(src => {
        const t = new Image();
        t.onload = () => console.log('thumb loaded:', src);
        t.onerror = () => console.error('thumb failed to load:', src);
        t.src = src;
      });
      attachThumbnailHandlers();
    }
    // update favorite button state for this color
    updateFavoriteButton();
  });
});

const init = document.querySelector(".color.active") || colorButtons[0];
if (init) init.click();

// add-to-cart
// const OrderNow = document.querySelector(".order");
// if (OrderNow) {
//   OrderNow.addEventListener("click", () => {
//     if (!selectedColor) { alert("Please select a color first!"); return; }
//     const product = { name: "Handmade Phone Charm", price: 300, color: selectedColor, quantity: 1 };
//     let order = JSON.parse(localStorage.getItem("order")) || [];
//     order.push(product);
//     localStorage.setItem("order", JSON.stringify(order));
//     alert("Product ordered!");
//   });
// }

// favorites
const favoriteBtn = document.querySelector(".favorite");
let isFavorite = false;
function favKeyFor(color) {
  if (!color) return null;
  return `${productName}::${color}`;
}

function updateFavoriteButton() {
  if (!favoriteBtn) return;
  const key = favKeyFor(selectedColor);
  const favorites = JSON.parse(localStorage.getItem('favorites')) || [];
  isFavorite = key ? favorites.includes(key) : false;
  favoriteBtn.textContent = isFavorite ? '♥ Added to Favorites' : '♡ Add to Favorites';
}

if (favoriteBtn) {
  favoriteBtn.addEventListener('click', () => {
    if (!selectedColor) { alert('Please select a color first to favorite.'); return; }
    const key = favKeyFor(selectedColor);
    let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
    if (!favorites) favorites = [];
    if (favorites.includes(key)) {
      favorites = favorites.filter(item => item !== key);
      isFavorite = false;
    } else {
      favorites.push(key);
      isFavorite = true;
    }
    localStorage.setItem('favorites', JSON.stringify(favorites));
    updateFavoriteButton();
  });
}

// initialize favorite button state on load
updateFavoriteButton();

// reviews toggle
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('toggle-reviews');
  const reviews = document.querySelector('.product-reviews');
  if (!toggle || !reviews) return;

  toggle.addEventListener('click', (e) => {
    e.preventDefault();
    const expanded = reviews.classList.toggle('expanded');
    toggle.textContent = expanded ? 'Show less' : 'View all reviews';
    toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');

    if (expanded) {
      const firstExtra = reviews.querySelector('.extra-review');
      if (firstExtra) firstExtra.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  });
});
function orderNow(product, price) {

    window.location.href =
    "order.php?product=" +
    encodeURIComponent(product) +
    "&price=" +
    encodeURIComponent(price);

}

</script>
</body>
 
</html>