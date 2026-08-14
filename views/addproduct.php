<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
   <link rel="stylesheet" href="../assets/css/addpro.css">
</head>
<body>

<div class="add-product-container">

<h1>Add Product</h1>

<form method="POST"
action="../controllers/addproductcon.php"
enctype="multipart/form-data"
class="add-product-form">

    <input type="text"
    name="name"
    placeholder="Product name"
    required>

    <input type="number"
    name="price"
    placeholder="Price"
    required>

    <select name="category">

        <option value="Bracelet">
            Bracelet
        </option>

        <option value="Phone Charm">
            Phone Charm
        </option>

        <option value="Key Chain">
            Key Chain
        </option>

    </select>

    <input type="file"
    name="image"
    required>

    <button type="submit"
    name="add_product"
    class="add-btn">

        Add Product

    </button>

</form>

</div>

</body>