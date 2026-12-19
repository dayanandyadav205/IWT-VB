<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events</title>
</head>

<body>
    <?php include '../include/header.php';?>

    <h1>Events</h1>

    <h2>Mouse Event</h2>
    <button id="myBtn"
        onclick="functiononClick()"
        onmouseover="functioMouseOver()"
        onmouseout="functioMouseOut()"
        onmousedown="functionMouseDown()"
        onmouseup="functionMouseUp()">Send mail</button>

    <script>
        function functiononClick() {
            document.getElementById('myBtn').innerHTML = "Mail sent";
        }

        function functioMouseOver() {
            document.getElementById('myBtn').style.backgroundColor = "blue";
            document.getElementById('myBtn').style.color = "white";
        }

        function functioMouseOut() {
            document.getElementById('myBtn').style.backgroundColor = "";
            document.getElementById('myBtn').style.color = "";
        }

        function functionMouseDown() {
            document.getElementById('myBtn').style.fontSize = "30px";
        }

        function functionMouseUp() {
            document.getElementById('myBtn').style.fontSize = "";
        }
    </script>

    <h2>The Keyboard & Form Events</h2>
    <form action="" name="f1" onsubmit="return chkpwd();">
        <fieldset style="width:50%;margin:auto;padding:20px;">
            <legend>Personal Information</legend>
            <input type="text" name="fname" id="fname"
                oninput="upperCaseFname()"
                onfocus="highlightField(this)"
                onblur="resetField(this)"
                placeholder="First Name">

            <br><br><input type="text" name="lname" id="lname"
                onchange="upperCaseLname()"
                onfocus="highlightField(this)"
                onblur="resetField(this)" placeholder="Last Name">

            <br> <br><input type="email" name="email" placeholder="Email"
                onfocus="highlightField(this)"
                onblur="resetField(this)">

            <br> <br><input type="password" name="password" placeholder="Password"
                onfocus="highlightField(this)"
                onblur="resetField(this)">

            <br><br><input type="password" name="cpassword" placeholder="Confirm Password"
                onfocus="highlightField(this)"
                onblur="resetField(this)">

            <br><br><input type="submit" name="register" value="Signup">
        </fieldset>
    </form>

    <!-- KeyBoard Events -->
    <script>
        function upperCaseFname() {
            const x = document.getElementById("fname");
            x.value = x.value.toUpperCase();
        }

        function upperCaseLname() {
            const x = document.getElementById("lname");
            x.value = x.value.toUpperCase();
        }
    </script>


    <!-- Form Events -->
    <script>
        // Focus event to highlight the field when it gains focus
        function highlightField(element) {
            element.style.backgroundColor = "orange";
            element.style.borderColor = "black";
        }

        // blur event to reset the styling when leaving the field
        function resetField(element) {
            element.style.backgroundColor = "";

        }

        function chkpwd() {
            let p1 = document.f1.password.value;
            let p2 = document.f1.cpassword.value;

            if (p1 == p2) {
                return true;
            } else {
                alert("Password Mismatch");
                return false;
            }
        }
    </script>
</body>

</html>