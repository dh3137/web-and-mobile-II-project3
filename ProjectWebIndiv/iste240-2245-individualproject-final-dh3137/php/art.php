<!-- 
@ASSESSME.USERID: dh3137
@ASSESSME.AUTHOR: Danis Harmandic
@ASSESSME.DESCRIPTION: Individual Project
@ASSESSME.ANALYZE: YES
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art and Museums in Venice</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<!-- Art page -->
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    <main class="container">
        <h1 class="art">Art and Museums</h1>
        <h2>Here are 3 most famous paintings in Venice! You can also explore many more in the famous museums.</h2>
        <ol class="ordered">
            <li class="list">
                <img class="art-img" src="../Media/theLastSupper.jpeg" alt="Image of the painting">
                <div class="details">
                    <div class="title"><strong>Title:</strong> The Last Supper, <strong>Author:</strong> Leonardo
                        DaVinci</div>
                    <div class="museum"><strong>Museum:</strong> Accademia Gallery</div>
                    <div class="desc">Leonardo's The Last Supper, painted between 1495 and 1498, is a mural located in
                        the
                        Convent of Santa Maria delle Grazie in Milan. It portrays the moment Jesus announces one
                        disciple
                        will betray him, capturing the varied reactions of each apostle. Renowned for its composition
                        and
                        use of perspective, it remains a masterpiece of Renaissance art</div>
                </div>
            </li>
            <li class="list">
                <img class="art-img" src="../Media/vitruvianMan.jpeg" alt="Image of the painting"
                    style="width: 200px; height: auto">
                <div class="details">
                    <div class="title"><strong>Title:</strong> The Vitruivian Man, <strong>Author:</strong> Leonardo
                        DaVinci</div>
                    <div class="museum"><strong>Museum:</strong> Accademia Gallery</div>
                    <div class="desc">Created around 1490, Leonardo's Vitruvian Man is a pen and ink drawing that
                        explores
                        the proportions of the human body. It features a male figure in two superimposed positions, with
                        arms and legs apart, inscribed within both a circle and a square. This work exemplifies the
                        blend
                        of art and science during the Renaissance.</div>
                </div>
            </li>
            <li class="list">
                <img class="art-img" src="../Media/assassOfVirgin.jpeg" alt="Image of the painting">
                <div class="details">
                    <div class="title"><strong>Title:</strong> Assumption of the Virgin, <strong>Author:</strong>
                        Tiziano Vecellio</div>
                    <div class="museum"><strong>Museum:</strong>Basilica di Santa Maria Gloriosa dei Frari.</div>
                    <div class="desc">Titian's Assumption of the Virgin, completed between 1515 and 1518, is a large
                        altarpiece in the Basilica di Santa Maria Gloriosa dei Frari in Venice. The painting depicts the
                        Virgin Mary's ascent to heaven, surrounded by apostles. Titian's use of vibrant colors and
                        dynamic
                        composition highlights the dramatic moment of ascension.</div>
                </div>
            </li>
        </ol>
    </main>
    
    <?php include 'footer.php'; ?>