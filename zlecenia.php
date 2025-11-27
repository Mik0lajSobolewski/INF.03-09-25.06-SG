<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remonty</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Malowanie i gipsowanie</h1>
    </header>
    <main>
        <div class="srodek1">
        <nav>
            <a href="kontakt.html">Kontakt</a>
            <a href="https://remonty.pl">Partnerzy</a>
        </nav>
        <div class="sectionbloki">
            <section id="sekcjalewa">
                <h2>Dla klientów</h2>
            <label for="firma">Ilu co najmniej pracowników potrzebujesz?</label>
            <input type="text">
            <button type="submit">Szukaj firm</button>
            </section>
            <section id="sekcjasrodek">
                <h2>Dla wykonawców</h2>
                <select name="dlawykonawcow" id="dlawykonawcow">
                    <option value=""></option>
                </select>
                <input type="radio" name="malowanie" value="malowanie" checked>
                <label for="malowanie">malowanie</label>
                <input type="radio" name="malowanie" value="gipsowanie">
                <label for="gipsowanie">gipsowanie</label>
                
                <button type="submit">Szukaj klientów</button>
            </section>
        </div>
        </div>
            <aside>
                <img src="tapeta_lewa.png" alt="usługi">
                <img src="tapeta_prawa.jpg" alt="usługi">
                <img src="tapeta_lewa.png" alt="usługi">
            </aside>
        
        
    </main>
    <footer>
        <p><strong>Stronę wykonał:</strong></p>
    </footer>
</body>
</html>