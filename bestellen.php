

<?php
include "includes/db.php";
// Welk product wordt besteld? bestellen.php?id=1
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "included/header.php"; ?>

<div class="bestellen">

<h2>Bestellen: <?php echo $product['naam']; ?></h2>
<form action="bedankt.php" method="post" class="formulier">
<!-- Onzichtbaar veld: stuurt mee welk product besteld wordt -->
<input type="hidden" name="product_id" value="<?php echo$product['id']; ?>">

<form class="formulier">

<div class="veld">
    <label for="voornaam">Voornaam</label>
    <input type="text" id="voornaam" name="voornaam" placeholder="Jan" required>
</div>

<div class="veld">
    <label for="achternaam">Achternaam</label>
    <input type="text" id="achternaam" name="achternaam" placeholder="Jansen" required>
</div>

<div class="veld">
    <label for="email">E-mailadres</label>
    <input type="email" id="email" name="email" placeholder="jan.jansen@example.com" required>
</div>

<div class="veld">
    <label for="bezorgadres">Bezorgadres</label>
    <input type="text" id="bezorgadres" name="bezorgadres" placeholder="Straatnaam 123" required>
</div>

<div class="veld">
    <label for="postcode">Postcode</label>
    <input type="text" id="postcode" name="postcode" placeholder="1234 AB" required>
</div>

<div class="veld">
    <label for="aantal">Aantal</label>
    <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" required>
</div>


<div class="vinkje">
<div class="veld">
    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
</div>
</div>


<input type="submit" value="Bestelling plaatsen" class="knop">
<a href="index.php">Terug</a>

</form>

</div>








</div>



<?php include "included/footer.php"; ?>











