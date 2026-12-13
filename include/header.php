<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <!-- Header Section -->
    <header>
        <div>
            <img src="\images\iwt5logo.png" alt="IWT5 Logo">
        </div>

        <div>
            <h1>Internet & Web Technology</h1>
            <h2>B.Tech CSE</h2>
            <h3>Semester V</h3>
            <h4>Section B</h4>
        </div>

        <div>
            <img src="images/nba.png" alt="NBA Logo">
        </div>
    </header>

    <!-- Toggle Menu -->
    <input type="checkbox" id="menu">
    <label for="menu" style="font-size: 30px;">&#9776;</label>

    <!-- Navigation Section -->
    <nav>
        <ul>
            <li><a href="/index.php">Home</a></li>

            <!-- HTML topic dropdown -->
            <li class="dropdown"><a href="#">HTML Topics &#9660;</a>
                <ul class="dropdown-menu">
                    <li><a href="/HTML_Topics/horizontal-navigation.php" target="_blank">Horizontal Navigation</a></li>
                    <li><a href="/HTML_Topics/text_formatting.php" target="_top">Text Formatting</a></li>
                    <li><a href="/HTML_Topics/fonts.php">Fonts</a></li>
                    <li><a href="/HTML_Topics/color.php">Color</a></li>
                    <li><a href="/HTML_Topics/list.php">List</a></li>
                    <li><a href="/HTML_Topics/table.php">Table</a></li>
                    <li><a href="/HTML_Topics/images.php">Images</a></li>
                    <li><a href="/HTML_Topics/forms.php">Forms</a></li>
                    <li><a href="/HTML_Topics/xhtml.php">XHTML</a></li>
                    <li><a href="/HTML_Topics/meta.php">Meta</a></li>
                    <li><a href="/HTML_Topics/ch-entities.php">Character Entities</a></li>
                </ul>
            </li>

            <!-- CSS Topic Dropdown -->
            <li class="dropdown"><a href="#">CSS Topics &#9660;</a>
                <ul class="dropdown-menu">
                    <li><a href="/CSS_Topics/selectors.html">CSS Selectors</a></li>
                    <li><a href="/CSS_Topics/colors.php">Colors</a></li>
                    <li><a href="/CSS_Topics/bgimages.php">Background images</a></li>
                    <li><a href="/CSS_Topics/fonts & Text.php">Fonts & Text</a></li>
                    <li><a href="/CSS_Topics/positions.php">CSS Position Properties</a></li>
                </ul>
            </li>

            <!-- JS Topic Dropdown -->
            <li class="dropdown"><a href="#">JS Topics &#9660;</a>
                <ul class="dropdown-menu">
                    <li><a href="/JS_Topics/JS-Variables.php">JS Variables</a></li>
                    <li><a href="/JS_Topics/Js-Functions.php">JS Functions</a></li>
                    <li><a href="/JS_Topics/JS-conditions.php">JS-conditions</a></li>
                    <li><a href="/JS_Topics/js-loops.php">JS Loops</a></li>
                    <li><a href="/JS_Topics/dom-manipulation.php">DOM Manipulation</a></li>
                    <li><a href="/JS_Topics/validation.php">Validation</a></li>
                    <li><a href="/JS_Topics/DHTML.php">DHTML</a></li>
                    <li><a href="/JS_Topics/events.php">Events</a></li>
                </ul>
            </li>

            <li class="dropdown"><a href="/XML-application/books.php">Book Details</a></li>

            <li>
                <a href="/signup.php">Sign Up</a>
            </li>
            <li>
                <a href="/login.php">Login</a>
            </li>

            <li>
                <a href="/contact.php">Contact Us</a>
            </li>
        </ul>
    </nav>

</body>

</html>