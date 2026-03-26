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
