<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Handmade Beaded Bracelet — Product</title>
  <link rel="stylesheet" href="../assets/css/style3.css">
  

</head>
<body>
 
<main class="product-page">
<section class="product-images">
  <img src="../assets/images/purple.jpg" alt="Handmade Phone Charm" class="main-image">

  <div class="thumbnail-images">
    <img src="../assets/images/purple.jpg" alt="Charm view 3">
    <img src="../assets/images/black.jpg" alt="Charm view 1(variant A)" data-color="black" data-price="600">
    <img src="../assets/images/pinkphonecharm.jpg" alt="Charm view 2">
    <img src="../assets/images/blackphonecharm.jpg" alt="Charm view 5(variant B)" data-color="black" data-price="350">
    <img src="../assets/images/phonespecialwhite.jpg" alt="Charm view 4">
    <img src="../assets/images/phonewgitered.jpg" alt="Charm view 6">
    <img src="../assets/images/pjonewhitegold3.jpg" alt="Charm view 7">
    <img src="../assets/images/phonecharmbalck.jpg" alt="Charm view 8(variant C)" data-color="black" data-price="400">

    
  </div>
</section>
<section class="product-info">
  <h1>Handmade Phone Charm</h1>

  <p class="price">300 ETB</p>

  <div class="rating">
    ⭐⭐⭐⭐ <span>(4.8 | 45 reviews)</span>
  </div>

  <button type="button" class="btnorder" onclick="orderNow('Phone Charm', 600)">Order Now</button>

</section> 

<section class="product-description">
  <h2>Description</h2>
  <p>Handmade phone charm made from glass beads and metal findings. Lightweight, durable, and available in multiple colors.</p>
  <ul>
    <li>Materials: glass beads, metal clasp</li>
    <li>Length: ~8 cm</li>
    <li>Care: wipe with a soft cloth</li>
  </ul>
</section>

<section class="product-colors">
  <h3>Color:</h3>

  <div class="color-options">
    <button type="button" class="color purple" aria-label="Purple"
            data-color="purple"
            data-price="600"
            data-main="../assets/images/purple.jpg"
            data-thumbs="../assets/images/purple.jpg"></button>

    <button type="button" class="color pink" aria-label="Pink"
            data-color="pink"
            data-price="350"
            data-main="../assets/images/pinkphonecharm.jpg"
            data-thumbs="../assets/images/pinkphonecharm.jpg"></button>

    <button type="button" class="color white" aria-label="White"
            data-color="white"
            data-price="400"
            data-main="../assets/images/phonespecialwhite.jpg"
            data-thumbs="../assets/images/phonespecialwhite.jpg,../assets/images/phonewgitered.jpg,../assets/images/pjonewhitegold3.jpg"></button>

    <button type="button" class="color black" aria-label="Black"
            data-color="black"
            data-price="600"
            data-main="../assets/images/black.jpg"
            data-thumbs="../assets/images/black.jpg,../assets/images/blackphonecharm.jpg,../assets/images/phonecharmbalck.jpg"></button>

  </div>
</section>


<section class="product-reviews">
  <div class="reviews-header">
    <h3>Customer Reviews</h3>
    <a href="#" id="toggle-reviews" aria-expanded="false">View all reviews</a>
  </div>

  <article class="review">
    <h4>Ana Bennet</h4>
    <p>⭐⭐⭐⭐⭐</p>
    <p>Beautiful and strong!</p>
  </article>

  <article class="review">
    <h4>Luke Thomas</h4>
    <p>⭐⭐⭐⭐</p>
    <p>Lovely charm and fast delivery</p>
  </article>

  <article class="review extra-review">
    <h4>Sara Kim</h4>
    <p>⭐⭐⭐⭐⭐</p>
    <p>Exceeded my expectations!</p>
  </article>
</section>
<!-- <script src="sss.js" ></script> -->
<script>const colorButtons = document.querySelectorAll(".color");
let selectedColor = null;

colorButtons.forEach(button => {
  button.addEventListener("click", () => {

    colorButtons.forEach(btn => btn.classList.remove("active"));

    button.classList.add("active");

   
    selectedColor = button.dataset.color;
    console.log("Selected color:", selectedColor);
  });
});
const mainImage = document.querySelector(".main-image");
const thumbnailsContainer = document.querySelector(".thumbnail-images");
const priceEl = document.querySelector(".price"); // added
let selectedPrice = null; // added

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

    const price = button.dataset.price ? Number(button.dataset.price) : null;
    selectedPrice = price;
    if (priceEl && price !== null) priceEl.textContent = `${price} ETB`;

    const mainSrc = button.dataset.main;
    const thumbs = (button.dataset.thumbs || "").split(",").map(s => s.trim()).filter(Boolean);

    if (mainSrc && mainImage) mainImage.src = mainSrc;
    if (thumbnailsContainer && thumbs.length) {
      thumbnailsContainer.innerHTML = thumbs.map(src => `<img src="${src}" alt="">`).join("");
      attachThumbnailHandlers();
    }
  });
});

const init = document.querySelector(".color.active") || colorButtons[0];
if (init) init.click();

function orderNow(product, price) {

    window.location.href =
    "order.php?product=" +
    encodeURIComponent(product) +
    "&price=" +
    encodeURIComponent(price);

}
(function setupFavorites() {
  const favorites = JSON.parse(localStorage.getItem('favorites') || '{}');
  const favButtons = Array.from(document.querySelectorAll('.favorite'));

  favButtons.forEach((btn, idx) => {
    const pid = btn.dataset.productId
      || btn.closest('.product-page')?.dataset.productId
      || document.querySelector('h1')?.textContent?.trim()
      || `product-unknown-${idx}`;

    const isFav = !!favorites[pid];
    btn.dataset.favorited = isFav ? 'true' : 'false';
    btn.textContent = isFav ? '♥ Added to Favorites' : '♡ Add to Favorites';

    btn.addEventListener('click', () => {
      const currently = btn.dataset.favorited === 'true';
      const next = !currently;
      btn.dataset.favorited = next ? 'true' : 'false';
      btn.textContent = next ? '♥ Added to Favorites' : '♡ Add to Favorites';

      if (next) favorites[pid] = true;
      else delete favorites[pid];

      localStorage.setItem('favorites', JSON.stringify(favorites));
    });
  });
})();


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

document.addEventListener('DOMContentLoaded', () => {
  const colorButtons = Array.from(document.querySelectorAll('.color'));
  const thumbnails = Array.from(document.querySelectorAll('.thumbnail-images img'));
  const mainImage = document.querySelector('.main-image');
  const priceEl = document.querySelector('.price');
  let selectedColor = null;
  let selectedPrice = null;

  const setPrice = (p) => {
    const n = Number(p);
    if (Number.isFinite(n)) {
      selectedPrice = n;
      if (priceEl) priceEl.textContent = `${n} ETB`;
    }
  };

  
  thumbnails.forEach(img => {
    img.addEventListener('click', () => {
      if (img.classList.contains('hidden')) return;
      thumbnails.forEach(t => t.classList.remove('active'));
      img.classList.add('active');
      if (mainImage) mainImage.src = img.src;
      if (img.dataset.price) setPrice(img.dataset.price);
    });
  });

  
  function filterByColor(color) {
    if (!color) { thumbnails.forEach(img => img.classList.remove('hidden')); return; }
    const norm = color.toLowerCase().trim();
    let firstVisible = null;
    thumbnails.forEach(img => {
      const ds = (img.dataset.colors || img.dataset.color || '').toLowerCase();
      const match = ds.split(',').map(s => s.trim()).includes(norm);
      img.classList.toggle('hidden', !match);
      if (match && !firstVisible) firstVisible = img;
    });
    if (firstVisible) {
      thumbnails.forEach(t => t.classList.remove('active'));
      firstVisible.classList.add('active');
      if (mainImage) mainImage.src = firstVisible.src;
      if (firstVisible.dataset.price) setPrice(firstVisible.dataset.price);
    }
  }

  
  colorButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      colorButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const color = (btn.dataset.color || '').toLowerCase();
      selectedColor = color || null;
      filterByColor(selectedColor);

      
      const anyVisibleWithPrice = thumbnails.some(t => !t.classList.contains('hidden') && t.dataset.price);
      if (!anyVisibleWithPrice && btn.dataset.price) setPrice(btn.dataset.price);
    });
  });

  
  thumbnails.forEach(t => t.classList.remove('hidden', 'active'));
  if (thumbnails[0]) {
    thumbnails[0].classList.add('active');
    if (mainImage) mainImage.src = thumbnails[0].src;
    if (thumbnails[0].dataset.price) setPrice(thumbnails[0].dataset.price);
  }
});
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


colorButtons.forEach(button => button.addEventListener('click', updateFavoriteButton));
// function orderNow(product, price){
// alert("working");

// }
</script>
</body>

</html>