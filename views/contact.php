<?php include("header.php"); ?>
<?php include("../controllers/contactcont.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style2.css">
</head>
<body>
<main class="contact-page">
<h2>Contact</h2>
<div class="contact-container">
<div class="contact-form">
<form action="" id="contact-form" >
<div class="form group">
<label for="full-name">Full name</label>
<input type="text" id="full-name"placeholder="type full name"
required>
</div>
<div class="form-group">
<label for="email">Email</label>
<input type="email" id="email" placeholder="type email" required>
</div>
<div class="form-group">
<label for="Phone-number">Phone Number</label>
<input type="tel" id="phone-number"placeholder="type phone numebr" required>
</div>
<div class="form-group">
<label for="message">Message</label>
<textarea name="message" id="message" placeholder="Your message" required> </textarea>
</div>
<button type="submit">Send message</button> 
</form>
</div>
<div class="contact-info">
<h3>Contact info</h3>
<p>📍Addis Ababa,Ethiopia</p>
<br>
<p>📞+251993507413</p>
<br>
<p>⏰Monday-Saturday,9:00AM-6:00PM</p>
</div>
</div>
</main>

</body>
<script> const hamburger = document.querySelector(".hamburger");
  const nav = document.querySelectorAll(".nav");

  hamburger.addEventListener("click", () => {
    nav.classList.toggle("show");
  });
  document.addEventListener('DOMContentLoaded', function() {
document.querySelector('button').addEventListener('click', function() {
alert('Message sent!');
});
});</script>
</html>
<?php include("footer.php"); ?>