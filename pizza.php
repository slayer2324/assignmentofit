<!-- 5. Design a pizza order form that remembers the user’s choices (preserve input) after form submission.

Task:


Inputs:

Size (radio): Small, Medium, Large

Toppings (checkboxes): Cheese, Mushroom, Onion, Olive

Crust Type (dropdown): Thin, Regular, Thick

Validate that size and at least one topping are selected. If validation fails, show errors and preserve previously selected options. -->
<?php
// Variables to preserve form input
$size = "";
$toppings = [];
$crust = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // PRESERVE INPUT
    $size = $_POST['size'] ?? "";
    $toppings = $_POST['toppings'] ?? [];
    $crust = $_POST['crust'] ?? "";

    // VALIDATION
    if (empty($size)) {
        $errors['size'] = "Please select a pizza size.";
    }
    if (empty($toppings)) {
        $errors['toppings'] = "Select at least one topping.";
    }

    // If no errors → show success
    if (empty($errors)) {
        echo "<h2>Order Summary</h2>";
        echo "Size: <strong>$size</strong><br>";
        echo "Crust Type: <strong>$crust</strong><br>";
        echo "Toppings: <strong>" . implode(", ", $toppings) . "</strong>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pizza Order Form</title>
</head>
<body>

<h2>Pizza Order Form</h2>

<form method="POST">

    <!-- SIZE -->
    <p><strong>Select Size:</strong></p>
    <?php if(isset($errors['size'])) echo "<p style='color:red'>{$errors['size']}</p>"; ?>

    <input type="radio" name="size" value="Small" <?= ($size=="Small")?"checked":""; ?>> Small<br>
    <input type="radio" name="size" value="Medium" <?= ($size=="Medium")?"checked":""; ?>> Medium<br>
    <input type="radio" name="size" value="Large" <?= ($size=="Large")?"checked":""; ?>> Large<br>

    <br>

    <!-- TOPPINGS -->
    <p><strong>Select Toppings:</strong></p>
    <?php if(isset($errors['toppings'])) echo "<p style='color:red'>{$errors['toppings']}</p>"; ?>

    <input type="checkbox" name="toppings[]" value="Cheese"   <?= in_array("Cheese", $toppings) ? "checked" : "" ?>> Cheese<br>
    <input type="checkbox" name="toppings[]" value="Mushroom" <?= in_array("Mushroom", $toppings) ? "checked" : "" ?>> Mushroom<br>
    <input type="checkbox" name="toppings[]" value="Onion"    <?= in_array("Onion", $toppings) ? "checked" : "" ?>> Onion<br>
    <input type="checkbox" name="toppings[]" value="Olive"    <?= in_array("Olive", $toppings) ? "checked" : "" ?>> Olive<br>

    <br>

    <!-- CRUST -->
    <p><strong>Crust Type:</strong></p>
    <select name="crust">
        <option value="Thin"    <?= ($crust=="Thin")?"selected":""; ?>>Thin</option>
        <option value="Regular" <?= ($crust=="Regular")?"selected":""; ?>>Regular</option>
        <option value="Thick"   <?= ($crust=="Thick")?"selected":""; ?>>Thick</option>
    </select>

    <br><br>
    <button type="submit">Order Now</button>

</form>
</body>
</html>
