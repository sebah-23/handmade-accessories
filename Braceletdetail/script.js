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
const OrderNow = document.querySelector(".order");
if (OrderNow) {
  OrderNow.addEventListener("click", () => {
    if (!selectedColor) { alert("Please select a color first!"); return; }
    const product = { name: "Handmade Phone Charm", price: 300, color: selectedColor, quantity: 1 };
    let order = JSON.parse(localStorage.getItem("order")) || [];
    order.push(product);
    localStorage.setItem("order", JSON.stringify(order));
    alert("Product ordered!");
  });
}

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


