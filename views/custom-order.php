
<?php include("header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document </title>
 <link rel="stylesheet"
    href="../assets/css/style.css"></head>
<body>
   <main class="order-page">
   
       <div class="order-bg">
       <h2>Create Your Custom Bracelet </h2>
       <div class="order-card">
       <form method="POST" enctype="multipart/form-data"  action="../controllers/customordercont.php">
        <div class="form-group">
        <label for="fullname">Full Name</label>
        <input type="text" name="fullname" placeholder="Type your full name" required>
        </div>
         <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="text" name="phone" placeholder="Type your Phone number" required>
        </div>
         <div class="form-group">
        <label for="product">Product Type</label>
        <select name="product" id="" required>
            <option value="">choose product</option>
            <option value="Bracelet">Bracelet</option>
            <option value="phone-charm">Phone Charm</option>
            <option value="key-chain">Key chain</option>
        </select>
        </div>
          <div class="form-group">
        <label for="color">Select Color</label>
        <input type="color" name="color" required>
       
        </div>
         <div class="form-group">
        <label for="size">Product Type</label>
        <select name="size" id="" required>
            <option value="">Select Size</option>
            <option value="Small">Small</option>
            <option value="Medium">Medium</option>
            <option value="Large">Large</option>
        </select>
        </div>
        <div class="form-group upload-group">
            <label for="image"> Upload photo(optional)</label>
            <input type="file" name="image">
        </div>
        <div class="form-group">
            <label for="note"> Additional Note</label>
            <textarea name="note" id="" placeholder="write any special request" ></textarea>
        </div>
        <button type="submit"  name="submit_order" class="submit-btn">Place Order</button>
        <p class="info-text">We will contact you by phone to confirm your customer order.</p>
        </form>
       </div>
       </div>
   </main>
   
</body>
<script> const hamburger = document.querySelector(".hamburger");
  const nav = document.querySelectorAll(".nav");

  hamburger.addEventListener("click", () => {
    nav.classList.toggle("show");
  });

document.addEventListener("DOMContentLoaded", function () {

  const form = document.querySelector("form");

  const fullName = document.querySelector("input[name='full-name']");

  const phone = document.querySelector("input[name='Phone-number']");

  const message = document.createElement("p");
  message.className = "info-text";

  form.appendChild(message);

  form.addEventListener("submit", function (event) {

    event.preventDefault();

    const nameValue = fullName.value.trim();
    const phoneValue = phone.value.trim();
    message.style.color = "red";

    if (nameValue === "" || phoneValue === "") {
      message.textContent = "You need to fill the form correctly.";
      return;
    }

    if (isNaN(phoneValue)) {
      message.textContent = "Phone number must contain only numbers.";
      return;
    }
    message.style.color = "green";
    message.textContent = "Form submitted successfully!";

    form.reset();
  });
});</script>
</html>
<?php include("footer.php"); ?>