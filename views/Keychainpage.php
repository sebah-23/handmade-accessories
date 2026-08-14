<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Handmade Beaded Bracelet — Product</title>
  <link rel="stylesheet" href="../assets/css/style5.css">
</head>
<body>
<main class="product-page">
<section class="product-images">
  <img src="../assets/images/phonewhitegold.jpg.jpg" alt="Handmade Keychain" class="main-image">

  <div class="thumbnail-images">
    <img src="../assets/images/phonewhitegold.jpg" alt="Charm view 3">
    <img src="../assets/images/phonewhitegold2.jpg" alt="Charm view 1">
    
  </div>
</section>
<section class="product-info">
  <h1>Handmade Keychain</h1>

  <p class="price">300 ETB</p>

  <div class="rating">
    ⭐⭐⭐⭐<span>(4.5 | 10 reviews)</span>
  </div>

  
  <button class="favorite">♡ Add to Favorites</button>
</section>
<section class="product-description">
  <h2>Description</h2>
  <p>Perfect for adding a personal touch to your phone or bag, each charm is individually handcrafted with care and attention to detail</p>
   <ul>
    <li>Materials: glass beads, metal clasp</li>
    <li>Lightweight and durable</li>
    <li>Made in small batches to ensure a unique finish</li>
  </ul>
</section>
<section class="product-colors">
  <h3>Color:</h3>

  <div class="color-options">
    <button type="button" class="color white" aria-label="White"
            data-color="white"
            data-main="phonewhitegold2.jpg"
            data-thumbs="phonewhitegold2.jpg"></button>

    <button type="button" class="color gold" aria-label="Gold"
            data-color="gold"
            data-main="phonewhitegold.jpg"
            data-thumbs="phonewhitegold.jpg"></button>

  </div>
</section>

<section class="product-reviews">
  <div class="reviews-header">
    <h3>Customer Reviews</h3>
    <a href="#" id="toggle-reviews" aria-expanded="false">View all reviews</a>
  </div>

  <article class="review">
    <h4>Amen Alemu</h4>
    <p>⭐⭐⭐⭐⭐</p>
    <p>Very asthetic for all the girlis out there!</p>
  </article>

  <article class="review">
    <h4>Lidiya Astrat</h4>
    <p>⭐⭐⭐⭐</p>
    <p>I feel like it's a great gift for someone special.</p>
  </article>

  <article class="review extra-review">
    <h4>Saron Lema</h4>
    <p>⭐⭐⭐⭐</p>
    <p>It is so pretty I can't stop looking at it!</p>
  </article>
</section>
 <script>const colorButtons = document.querySelectorAll(".color");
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
  });
});

const init = document.querySelector(".color.active") || colorButtons[0];
if (init) init.click();

// add-to-cart
const addToCartBtn = document.querySelector(".add-to-cart");
if (addToCartBtn) {
  addToCartBtn.addEventListener("click", () => {
    if (!selectedColor) { alert("Please select a color first!"); return; }
    const product = { name: "Handmade Phone Charm", price: 300, color: selectedColor, quantity: 1 };
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart.push(product);
    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Product added to cart!");
  });
}

// favorites (scope by product + color)
const favoriteBtn = document.querySelector(".favorite");
let isFavorite = false;
const productTitleEl = document.querySelector('.product-info h1');
const productName = productTitleEl ? productTitleEl.textContent.trim() : 'Handmade Phone Charm';

function getFavorites(){
  return JSON.parse(localStorage.getItem('favorites')) || [];
}
function saveFavorites(favs){
  localStorage.setItem('favorites', JSON.stringify(favs));
}
function favKey(name, color){
  return `${name}::${color}`;
}
function isCurrentFavorite(){
  if(!selectedColor) return false;
  const key = favKey(productName, selectedColor);
  return getFavorites().some(f => f.key === key);
}
function updateFavoriteButton(){
  if(!favoriteBtn) return;
  const fav = isCurrentFavorite();
  favoriteBtn.textContent = fav ? '♥ Added to Favorites' : '♡ Add to Favorites';
  isFavorite = fav;
}

if (favoriteBtn) {
  favoriteBtn.addEventListener('click', () => {
    if(!selectedColor){ alert('Please select a color first!'); return; }
    const favs = getFavorites();
    const key = favKey(productName, selectedColor);
    const existing = favs.findIndex(f => f.key === key);

    if (existing === -1) {
      // include small payload so list can show color and image if needed
      const btn = document.querySelector(`.color[data-color="${selectedColor}"]`);
      const main = btn ? (btn.dataset.main || '') : '';
      favs.push({ key, name: productName, color: selectedColor, main });
    } else {
      favs.splice(existing, 1);
    }

    saveFavorites(favs);
    updateFavoriteButton();
  });
}

// update favorite button when color changes
colorButtons.forEach(button => button.addEventListener('click', updateFavoriteButton));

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