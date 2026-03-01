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
    <title>Homepage</title>
    <link rel="stylesheet" href="../css/styles.css">
    <script src="../javascript/textEffectWriting.js" defer></script>
</head>

<body>
    <header>
        <?php include 'header.php'; ?>

        <!-- Homepage banner -->
        <div class="homepage-background">
            <img src="../Media/background.jpeg" alt="Photo of Venice">
            <h1 class="image-text">
                <span id="effect"></span><span class="cursor">|</span>
            </h1>
        </div>
    </header>
    <main>
        <section style="margin: 10px">
            <h2>Experience the enchanting canals, vibrant culture, and architectural wonders of Venice,
                one of the world's most iconic cities</h2>
            <p><strong>Venice</strong> <em>(pronounced VEN-iss; Italian: Venezia; Venetian: Venesia, formerly
                    Venexia)</em> is a captivating
                city located in northeastern Italy and serves as the capital of the Veneto region. Famous worldwide
                for its unique charm, Venice is built on 118 islands, separated by canals and open waterways, and
                connected by 438 beautiful bridges. The city lies within the shallow Venetian Lagoon, a bay tucked
                between the mouths of the Po and Piave rivers—specifically between the Brenta and Sile rivers. As of
                2020, around 258,685 people call Greater Venice (Comune di Venezia) home, with approximately 51,000
                residing within the historic island area (centro storico), while the rest live on the mainland
                (terraferma). Venice, together with nearby Padua and Treviso, forms the larger Padua-Treviso-Venice
                metropolitan area (PATREVE), which is home to roughly 2.6 million people.</p>
        </section>
        <section style="margin: 10px">
            <h2>Whether it's your first visit or a return trip, Venice invites you to explore its timeless charm</h2>
            <p>The name <strong>Venice</strong> originates from the ancient Veneti people, who settled the area as early
                as the 10th
                century BC. From 810 to 1797, Venice served as the capital of the Republic of Venice, becoming a
                powerful
                financial and maritime force during the Middle Ages and Renaissance. The city played a key role in
                historical events like the Crusades and the Battle of Lepanto, and was a major center for
                commerce—especially in silk, grain, spices—and art between the 13th and 17th centuries. Venice is often
                recognized as the world's first true international financial hub, emerging in the 9th century and
                peaking
                in the 14th century, contributing significantly to its historical wealth. Over many centuries, Venetian
                territories extended across the Adriatic and the Italian peninsula, profoundly influencing regional
                architecture and culture still visible today. The Venetian Arsenal, often called the first factory in
                history, underpinned the city's naval dominance. Venice's sovereignty ended in 1797 when Napoleon took
                control, and the city ultimately joined the Kingdom of Italy in 1866.</p>
        </section>
        <section>
            <h2 class="venice-h2">Dive deeper and <a href="php/attractions.php">explore</a> Venice</h2>
            <img class="venice-sea" src="../Media/veniceSea.jpeg" alt="Venice" style="margin: 0">
        </section>
        <section>
            <h2>Links for the <a href="php/references.php">reference</a> and <a href="php/grading.php">grading</a>
                pages</h2>
        </section>
    </main>
    <?php include 'footer.php'; ?>