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

    // price handling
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

// add-to-cart
const addToCartBtn = document.querySelector(".add-to-cart");
if (addToCartBtn) {
  addToCartBtn.addEventListener("click", () => {
    if (!selectedColor) { alert("Please select a color first!"); return; }
    const priceForCart = selectedPrice !== null ? selectedPrice : (Number(priceEl?.textContent) || 300);
    const product = { name: "Handmade Phone Charm", price: priceForCart, color: selectedColor, quantity: 1 };
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart.push(product);
    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Product added to cart!");
  });
}

/* REPLACE the old favorites block with this: */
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

  // thumbnail click -> show image + update price (if variant has price)
  thumbnails.forEach(img => {
    img.addEventListener('click', () => {
      if (img.classList.contains('hidden')) return;
      thumbnails.forEach(t => t.classList.remove('active'));
      img.classList.add('active');
      if (mainImage) mainImage.src = img.src;
      if (img.dataset.price) setPrice(img.dataset.price);
    });
  });

  // filter thumbnails by color (data-colors or data-color); pick first visible variant price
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

  // color button click -> filter thumbnails, use thumbnail price if available else use button price
  colorButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      colorButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const color = (btn.dataset.color || '').toLowerCase();
      selectedColor = color || null;
      filterByColor(selectedColor);

      // if no visible thumbnail provided a price, fall back to button price (if present)
      const anyVisibleWithPrice = thumbnails.some(t => !t.classList.contains('hidden') && t.dataset.price);
      if (!anyVisibleWithPrice && btn.dataset.price) setPrice(btn.dataset.price);
    });
  });

  // initial state: show all thumbnails and set main image + price from first thumbnail if present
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


//# sourceMappingURL=product.js.map
