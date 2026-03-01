<!-- 
@ASSESSME.USERID: dh3137
@ASSESSME.AUTHOR: Danis Harmandic
@ASSESSME.DESCRIPTION: Individual Project
@ASSESSME.ANALYZE: YES
-->

<!DOCTYPE html>
<html lang="en">

<!-- Tips page in which there is also a widget -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tips for the tourists</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    <main>
        <!-- This is a widget -->
        <section id="daily-tip" class="daily-tip">
            <h3>Tip of the day</h3>
            <p id="tip-text">Click me to reveal the tip of the day!</p>
            <button id="tip">Another tip</button>
        </section>
        <!--  -->
        <h1 class="attraction">Tips</h1>
        <section>
            <h2>Whether you are first time in Venice or not here are some tips that will help you and also enhance your
                experience!</h2>
            <h3>Transport</h3>
            <ul>
                <li>Vaporetto Passes: Investing in an ACTV vaporetto pass is cost-effective for multiple rides. With
                    your pass, it's enjoyable and convenient to explore various stops along the canals</li>
                <li>Navigating the Grand Canal: Vaporetto Line 1 offers a scenic route along the Grand Canal, providing
                    unique perspectives of the city's architecture</li>
            </ul>

            <h3>Culture and Life</h3>
            <ul>
                <li>Gondola Etiquette: While gondolas are iconic, they are primarily used for tourism and special
                    occasions. For everyday crossings, consider using traghetti, which are affordable gondola ferries
                    operated by two oarsmen</li>
                <li> Respect Local Customs: Venice is a city with a rich cultural heritage. Thoughtful tourists who
                    respect local customs and traditions are welcomed with open arms</li>
                <li>Travel Light: Venice's terrain is best navigated with lightweight luggage. Opt for backpacks over
                    suitcases to easily manage the city's numerous bridges and narrow streets </li>
                <li>Respect the Environment: Be mindful of Venice's delicate ecosystem. Avoid activities that harm the
                    environment and support businesses that promote sustainability</li>
            </ul>

            <h3>Exploring</h3>
            <ul>
                <li>Visit Lesser-Known Islands: Beyond Murano and Burano, consider exploring islands like Torcello and
                    Giudecca. These areas offer unique experiences away from the crowds</li>
                <li>Discover Hidden Gems: Explore less-visited museums and cultural sites, such as Ca' Rezzonico and
                    Palazzo Mocenigo, to gain a deeper understanding of Venice's history</li>
            </ul>
            <p><strong>This is the map thet will definetly help you navigate through the city</strong></p>
            <img src="../Media/map.jpg" alt="Photo of the map" class="tips zoom">

            <h3>Food and practicality</h3>
            <ul>
                <li>Try Local Delicacies: Indulge in Venetian cuisine by visiting local bacari (wine bars) to savor
                    cicchetti, traditional Venetian tapas </li>
                <li>Dine Away from Tourist Areas: For authentic dining experiences, venture into neighborhoods away from
                    major tourist spots to find restaurants frequented by locals</li>
                <li>Emergency Numbers: Familiarize yourself with local emergency numbers and the locations of nearby
                    pharmacies and hospitals</li>
                <li>Stay Connected: Purchase a local SIM card or ensure your mobile plan offers affordable data to
                    navigate the city and stay informed</li>
            </ul>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>