<?php 
session_start();
include "konekcija.php"; 
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aftermarket Auto Delovi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="home">

<!-- NAVIGACIJA -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <svg width="50" height="34" viewBox="0 0 50 34" fill="currentColor" aria-hidden="true">
                <path d="M0 31 17 3h6L6 31Zm10 0L27 3h9l8 28H34l-1.5-6H24l4-7h3l-1.5-6L18 31Z"/>
            </svg>
            Aftermarket
        </div>
        <ul class="nav-menu">
            <li><a href="index.php" class="active">Početak</a></li>
            <li><a href="katalog.php">Katalog</a></li>
            <li><a href="kontakt.php">Kontakt</a></li>
            <li>
                <a href="korpa.php" class="korpa-link">
                    <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h3l3 13h12l2-10H6 M10 20a1 1 0 1 1-2 0 1 1 0 1 1 2 0 M20 20a1 1 0 1 1-2 0 1 1 0 1 1 2 0"/></svg> Korpa 
                    <span class="korpa-broj">
                        <?php 
                        $broj = isset($_SESSION['korpa']) ? count($_SESSION['korpa']) : 0;
                        echo $broj;
                        ?>
                    </span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- HERO SEKCIJA -->
<div class="overlay">
    <div class="hero-content">
        <h1 class="hero-title">AFTERMARKET <span>AUTO DELOVI</span></h1>
        <p class="hero-subtitle">Pronađi savršene delove za tvoj automobil</p>
        
        <form action="katalog.php" method="GET" class="form-box">
            <div class="vehicle-field">
                <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l2.3-5H18.7L21 10v8H3zM3 10h18M6 14h2m8 0h2M5 18v2m14-2v2M2 9h1m18 0h1"/></svg>
                <label for="brendSelect">Brend</label>
            <select name="brend" id="brendSelect" required>
                <option value="">Izaberi brend</option>
                <?php
                $rez = $conn->query("SELECT naziv FROM brend ORDER BY naziv");
                while($row = $rez->fetch_assoc()){
                    echo "<option>{$row['naziv']}</option>";
                }
                ?>
            </select>
            </div>

            <div class="vehicle-field">
                <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0Zm-8 0a2 2 0 1 1-4 0 2 2 0 1 1 4 0ZM2 11Q12 7 22 11M2 12q8 1 9 10m2 0q1-9 9-10"/></svg>
                <label for="modelSelect">Model</label>
            <select name="model" id="modelSelect" required>
                <option value="">Prvo izaberi brend</option>
            </select>
            </div>

            <button type="submit" class="btn-primary">Prikaži delove <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h18m-7-7 7 7-7 7"/></svg></button>
        </form>
    </div>
</div>

<!-- INFO SEKCIJA -->
<section class="info-section">
    <div class="info-container">
        <div class="info-card">
            <div class="info-icon"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M2.7 7 12 2l9.3 5v10L12 22l-9.3-5ZM3 7l9 5 9-5M12 12v10M7.5 4.5l9 5v4"/></svg></div>
            <h3>Veliki izbor</h3>
            <p>Hiljade originalnih i aftermarket delova za sve marke automobila</p>
        </div>
        <div class="info-card">
            <div class="info-icon"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4v8l9 9a1.5 1.5 0 0 0 2 0l7-7a1.5 1.5 0 0 0 0-2L12 3H4q-1 0-1 1ZM9 8a1 1 0 1 1-2 0 1 1 0 1 1 2 0"/></svg></div>
            <h3>Konkurentne cene</h3>
            <p>Najbolje cene na tržištu sa mogućnošću filtriranja po budžetu</p>
        </div>
        <div class="info-card">
            <div class="info-icon"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M2 16V5h12v11H8m6-8h4l4 5v3h-2m-6 0h2M2 16h2m4 1a2 2 0 1 1-4 0 2 2 0 1 1 4 0m12 0a2 2 0 1 1-4 0 2 2 0 1 1 4 0M2 9h6m-6 3h4"/></svg></div>
            <h3>Brza isporuka</h3>
            <p>Sigurna i brza dostava direktno na tvoju adresu</p>
        </div>
        <div class="info-card">
            <div class="info-icon"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2Q9 4.6 3.5 5v6Q4 18 12 22q8-4 8.5-11V5Q15 4.6 12 2Zm-4 10 3 3 5-6"/></svg></div>
            <h3>Kvalitet</h3>
            <p>Samo originalni i proveren delovi od poverenih proizvođača</p>
        </div>
    </div>
</section>

<script>
const brandSelect = document.getElementById('brendSelect');
const modelSelect = document.getElementById('modelSelect');
const modelHidden = document.getElementById('modelHidden');
const brandHidden = document.getElementById('brendHidden');
let requestNumber = 0;

brandSelect.addEventListener('change', async () => {
    const current = ++requestNumber;
    const brand = brandSelect.value;
    if (brandHidden) brandHidden.value = brand;
    if (modelHidden) modelHidden.value = '';
    modelSelect.replaceChildren(new Option(brand ? 'Učitavanje…' : 'Prvo izaberi brend', ''));
    if (!brand) return;
    try {
        const response = await fetch('ucitaj_modele.php?brend=' + encodeURIComponent(brand));
        if (!response.ok) throw new Error('Modeli nisu dostupni');
        const options = await response.text();
        if (current === requestNumber) modelSelect.innerHTML = options;
    } catch (error) {
        if (current === requestNumber) modelSelect.replaceChildren(new Option('Izaberite brend ponovo', ''));
    }
});
modelSelect.addEventListener('change', () => {
    if (modelHidden) modelHidden.value = modelSelect.value;
});

</script>

</body>
</html>