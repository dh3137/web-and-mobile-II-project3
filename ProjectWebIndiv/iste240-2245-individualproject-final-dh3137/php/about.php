<!-- 
@ASSESSME.USERID: dh3137
@ASSESSME.AUTHOR: Danis Harmandic
@ASSESSME.DESCRIPTION: Individual Project
@ASSESSME.ANALYZE: YES
-->

<!-- About page in which i documented all the things that had to be done in this project part 2 -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    <main>
        <h1 class="attraction">Documentation</h1>
        <section>
            <h3>Original Javascript component</h3>
            <p><strong>Tip of The Day Widget</strong></p>
            <p>Implemented a Tip od The Day widget on the <a href="tips.php">Tips</a> page.
                It picks a random top from an array, fades it in, and then auto-rotates it every couple of seconds.
                Because of the movement it can also count as DHTML component.</p>


            <h3>DHTML component</h3>
            <p><strong>Homepage Type-Writer effect</strong></p>
            <p>Besides widget, imlemented type-writer effect on <a href="index.php">Homepage</a> for header.</p>

            <h3>Comments page</h3>
            <p>Implemented comments page where user can post a comment and also see previous comments.</p>

            <h3>Fixes</h3>
            <p>Fixed media queries from previous submission, now there are 3 (desktop first aproach, tablet, mobile) to
                make the webiste more responsive and also added more
                comments.
            <p>
            <p>ALl pages validate. Used W3C site for that but I pasted content from every page and validate by direct
                input because i couldn't find another way.</p>

            <h3>Extras</h3>
            <p>Made scaling effect for images using javascript.</p>
        </section>
    </main>

    <?php include 'footer.php'; ?>