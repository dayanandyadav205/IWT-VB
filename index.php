<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Define a description of your web page:  -->
    <meta name="description" content="IWT5 is an educational web development and programming resource platform 
created by Dayanand Yadav, an Assistant Professor in the Computer Science & Engineering Department at Chameli 
Devi Group of Institutions (CDGI) in Indore, India.">

    <!-- Define keywords for search engines: -->
    <meta name="keywords" content="HTML, CSS, JavaScript, PHP, MySQL">

    <!-- Define the author of a page: -->
    <meta name="author" content="Dayanand Yadav">

    <!-- !-- Refresh document every 30 seconds: -->
    <!-- <meta http-equiv="refresh" content="3"> -->

    <title>Home</title>
    <!-- <link rel="stylesheet" href="csstyle.css"> -->
</head>

<body>
    <!-- Header Section -->
    <?php include './include/header.php'; ?>
    <!-- Aside + main section -->
    <div class="Aside-Main">
        <aside>
            <div class="myImg">
                <img src="/images/iwt5logo.png" alt="Dayanand Image">
            </div>

            <div class="myintro">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Delectus beatae odio, nobis ducimus necessitatibus soluta ratione qui debitis optio repellat voluptas quia deserunt, ex, nam ut vero explicabo obcaecati in quod doloremque facilis itaque animi quaerat? Porro et nostrum magni aut recusandae maiores beatae, odio commodi architecto, asperiores, fugit saepe laudantium unde qui. Mollitia, placeat facere quo enim voluptatum tempora. Illo obcaecati, minima pariatur fuga delectus odit, temporibus iusto minus nam sequi dignissimos saepe vel ad facere incidunt accusamus velit nisi quos sed ea. Officiis dolorum dignissimos itaque, commodi dolore blanditiis repudiandae ab! At sint, amet cumque dolorum aperiam corporis. My name is Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusamus, repellendus?</p>
            </div>

            <div class="mylinks">
                <a href="https://github.com/dayanandyadav205"><img src="images/github.jpg" alt=""></a>
            </div>


        </aside>


        <main>
            <div class="noteBtn">
                <a href="/contact.php"> Contact Us to Enroll in the course</a>

            </div>
            <div class="iwt5">
                <img src="images/nba.png" alt="CDGI Image">
                <h1>IWTdfggdfhdfhdfh</h1>
                <p>
                    IWT5 is an educational web development and programming resource platform created by Dayanand Yadav,
                    an
                    Assistant Professor in the Computer Science & Engineering Department at Chameli Devi Group of
                    Institutions
                    (CDGI) in Indore, India.</p>
            </div>
            <h3>Core Technologies</h3>
            <div class="parent">
                <div class="child">
                    <p>Done</p>
                </div>
                <h4>HTML (HyperText Markup Language)</h4>
                <p>The structural backbone of the web. HTML is used to define and arrange elements on a webpage, such as
                    paragraphs, headers, links, and forms.</p>
            </div>

            <!-- CSS -->
            <article>
                <div>
                    <!-- Image placeholder if needed -->
                </div>
                <div>
                    <h3>CSS (Cascading Style Sheets)</h3>
                    <p>The design and presentation layer. CSS controls how HTML elements look by managing layouts,
                        colors, fonts, spacing, and responsive behaviors across devices.</p>
                </div>
            </article>

            <!-- JavaScript -->
            <article>
                <div>
                    <!-- Image placeholder if needed -->
                </div>
                <div>
                    <h3>JavaScript (JS)</h3>
                    <p>The interactive behavior engine. JavaScript runs primarily in the client browser, handling
                        complex user interactions, data validation, animations, and dynamic content updates.</p>
                </div>
            </article>

            <!-- PHP -->
            <article>
                <div>
                    <!-- Image placeholder if needed -->
                </div>
                <div>
                    <h3>PHP (Hypertext Preprocessor)</h3>
                    <p>A server-side scripting language. PHP processes incoming data from forms, communicates with
                        databases, and dynamically generates customized HTML before it reaches the browser.</p>
                </div>
            </article>

            <!-- MySQL -->
            <article>
                <div>
                    <!-- Image placeholder if needed -->
                </div>
                <div>
                    <section id="mysql">
                        <h3>MySQL</h3>
                        <p>The structural relational database management system. MySQL securely stores, retrieves, and
                            organizes data like user profiles, application content, and transaction histories.</p>
                    </section>
                </div>
            </article>

        </main>

    </div>

    <a href="#top">Go to top</a>

    <?php include './include/footer.php'; ?>
</body>

</html>