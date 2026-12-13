
  <script>
    
  </script>
</head>

<body>
  <h2>JavaScript Validation</h2>
 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forms</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <h1>Validation</h1>

    <fieldset>
        <legend>Sign Up Form</legend>

        <form action="" method="post" name="f1"  onsubmit="return chkpwd();">
            <input type="text" name="fname" id="fname" placeholder="First Name" onmouseover="return validateFname();">
            <p id="alert"></p>
            <br><br><input type="text" name="lname" placeholder="Last Name" required>

            <br><br><input type="email" name="email" placeholder="Email" required>

            <br><br><input type="password" name="password" id="pwd" placeholder="Password" required>
            <button type="button" onclick="showpwd()">&#128065;</button><br />

            <br><br><input type="password" name="cpassword" placeholder="Confirm Password" required>

            <br><br><input type="submit" name="signup" value="Signup">

        </form>
    </fieldset>

    <?php include '../include/footer.php'; ?>

</body>

</html>

<script>
  function validateFname() {
      let x = document.getElementById("fname").value;

      if (x === "") {
        document.getElementById("alert").innerHTML = "* Name must be filled out";
        return false;
      }

      if (!/^[a-zA-Z]+$/.test(x)) {
        document.getElementById("alert").innerHTML = "* Name must be in alphabets only";
        return false;
      }

      // Add checks for other fields here...

      // Clear any old error and allow submission at the end
      document.getElementById("alert").innerHTML = "";
      return true;
    }

    function chkpwd() {
        let p1 = document.f1.password.value;
        let p2 = document.f1.cpassword.value;

        if (p1 == p2) {
            return true;
        }
        alert("Password Mismatch");
        return false;

    }

    function showpwd() {
        let x = document.getElementById('pwd');

        if (x.type == "password")
            x.type = "text";
        else {
            x.type = "password";
        }
    }
</script>