<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PixelCon 2026</title>
<link rel="stylesheet" href="Näyttötyö.css">
<script src="Näyttötyö.js"></script>
</head>
<body>

<nav class="navbar">
<a href="#etusivu" onclick="showSection('etusivu')">Etusivu</a>
<a href="#esittely" onclick="showSection('esittely')">Esittely</a>
<a href="#kirjautuminen" onclick="showSection('kirjautuminen')">Kirjautuminen</a>
<a href="#profiili" onclick="showSection('profiili')">Profiili</a>
<a href="#yhteystiedot" onclick="showSection('yhteystiedot')">Yhteystiedot</a>
</nav>

<div id="etusivu" class="section active">
<h2>Tervetuloa!</h2>
<p>PixelCon 2026 on koko päivän kestävä pelitapahtuma, joka yhdistää pelaamisen, kilpailut ja yhteisöllisen tunnelman. Tarjolla on vapaata pelaamista, turnauksia ja ohjelmaa kaiken tasoisille pelaajille. Tule mukaan kokemaan pelien ilo ja hyvä meininki!</p>
</div>

<div id="esittely" class="section">
<h2>Tapahtuman esittely</h2>
<p>PixelCon 2026 on monipuolinen ja elämyksellinen pelitapahtuma, joka tuo yhteen pelaajat, pelinkehittäjät ja pelikulttuurin ystävät saman katon alle. 
Tapahtuma tarjoaa kokonaisen päivän täynnä pelaamista, kilpailua, kokeiluja ja yhteisöllistä tunnelmaa – riippumatta siitä, oletko ensikertalainen vai kokenut konkari.
Tapahtuma-alueelta löytyy useita pelipisteitä, joissa voi pelata suosittuja PC- ja konsolipelejä, kokeilla indie-kehittäjien uutuuksia sekä osallistua rennon kilpailuhenkisiin turnauksiin.
</p> 
<p>Luvassa on myös lavaohjelmaa, kuten peliaiheisia keskusteluja, haastatteluja ja palkintojen jakoja. 
Lisäksi kävijöillä on mahdollisuus tavata muita pelaajia, jakaa kokemuksia ja löytää uusia pelisuosikkeja.
PixelCon 2026 panostaa matalaan kynnykseen ja hyvään fiilikseen: tapahtuma on avoin kaikille, eikä osallistuminen vaadi aiempaa pelikokemusta. Paikan päällä on opastajia ja vapaaehtoisia auttamassa sekä huolehtimassa siitä, että jokaisella on mukava ja turvallinen tapahtumakokemus.
Olitpa kiinnostunut kilpapelaamisesta, rennosta yhdessäolosta tai pelikulttuurista ilmiönä, PixelCon 2026 tarjoaa unohtumattoman päivän pelien parissa.</p>
</p>
</div>

<div id="kirjautuminen" class="section">
<h2>Kirjautuminen</h2>

<!-- Kirjautuminen -->
<form action="login.php" method="POST">
<label>Email</label>
<input type="email" name="email" required>
<label>Salasana</label>
<input type="password" name="password" required>
<button type="submit">Kirjaudu</button>
</form>

<!-- Rekisteröinti -->
<h3>Rekisteröidy</h3>
<form action="register.php" method="POST">
<label>Nimi</label>
<input type="text" name="name" required>
<label>Email</label>
<input type="email" name="email" required>
<label>Salasana</label>
<input type="password" name="password" required>
<button type="submit">Rekisteröidy</button>
</form>
</div>

<div id="profiili" class="section">
<h2>Profiili</h2>

<?php if(isset($_SESSION['user'])): ?>

<p><strong>Nimi:</strong> <?= $_SESSION['user']['name']; ?></p>
<p><strong>Email:</strong> <?= $_SESSION['user']['email']; ?></p>

<?php if($_SESSION['user']['role'] != "admin"): ?>

    <?php if($_SESSION['user']['registered_event']): ?>
        <a href="cancel_event.php">Peru ilmoittautuminen</a>
    <?php else: ?>
        <a href="event.php">Ilmoittaudu tapahtumaan</a>
    <?php endif; ?>

<?php endif; ?>
<a href="logout.php">Kirjaudu ulos</a>

<?php if($_SESSION['user']['role']=="admin"): ?>

<hr>
<h3>Admin-hallinta</h3>

<table border="1" cellpadding="5">
<tr>
<th>Nimi</th>
<th>Email</th>
<th>Ilmoittautunut tapahtumaan</th>
<th>Toiminnot</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM users");
while($row = $result->fetch_assoc()):
    if($row['role'] != "admin"):
?>
<tr>
<td><?= $row['name']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['registered_event'] ? "Kyllä" : "Ei"; ?></td>
<td>
<a href="delete.php?id=<?= $row['id']; ?>">Poista käyttäjä</a>
</td>
</tr>
<?php
    endif;
endwhile;
?>
</table>

<?php endif; ?>

<?php else: ?>
<p>Et ole kirjautunut.</p>
<?php endif; ?>

</div>

<div id="yhteystiedot" class="section">
<h2>Yhteystiedot</h2>
<p><strong>Osoite:</strong> Pelitapahtumienkatu 10, Helsinki</p>
<p><strong>Email:</strong> info@pixelcon.fi</p>
<p><strong>Puhelin:</strong> +358 40 123 4567</p>
</div>

<footer class="footer">
<p>© 2026 PixelCon</p>
</footer>

</body>
</html>