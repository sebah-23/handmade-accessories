
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order | Zemuni</title>

<link rel="stylesheet"
href="../assets/css/styles.css"></head>
<body class="order-body">

  <div class="order-card">
    <h2>Place Your Order</h2>
    <p class="subtitle">Handmade with love by Zemuni</p>

   <form method="POST" class="order-form" action="../controllers/ordercon.php">

<label>Product</label>
<input type="text" id="product" name="product" readonly>

<label>Price</label>
<input type="text" id="price" name="price" readonly>

<label>Your Name</label>
<input type="text" name="fullname" placeholder="Your full name" required>

<label>Phone Number</label>
<input type="tel" name="phone" placeholder="09****" required>

<label>Delivery Address</label>
<textarea name="address" placeholder="Street, house no..." required></textarea>

<label>Delivery Area</label>

<select id="location" name="location"
onchange="calculateTotal()" required>

  <option value="">Select area</option>
  <option value="addis">Addis Ababa</option>
  <option value="suburb">Addis Suburbs</option>
  <option value="outside">Outside Addis</option>

</select>

<label>Delivery Fee</label>
<input type="text" id="delivery" name="delivery" readonly>

<label>Total Price</label>
<input type="text" id="total" name="total" readonly>

<button type="submit" name="confirm_order">
    Confirm Order
</button>

</form>

  <script>


const params = new URLSearchParams(window.location.search);

document.getElementById("product").value =
params.get("product");

document.getElementById("price").value =
params.get("price") + " ETB";

function calculateTotal() {

    const location =
    document.getElementById("location").value;

    let deliveryFee = 0;

    if (location === "addis") {
        deliveryFee = 100;
    } else if (location === "suburb") {
        deliveryFee = 150;
    } else if (location === "outside") {
        deliveryFee = 250;
    }

    const price =
    parseInt(document.getElementById("price").value);

    document.getElementById("delivery").value =
    deliveryFee + " ETB";

    document.getElementById("total").value =
    (price + deliveryFee) + " ETB";
}
  
</script>

</body>
</html>