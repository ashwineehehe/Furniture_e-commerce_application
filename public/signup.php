<?php
include("connection.php");
// error_reporting(0);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Furniture E-commerce website</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/realeases/v5.10.0/css/all.css" />
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <section id="header">
        <a href="#"><img src="" class="logo" alt=""></a>

        <div>
            <ul id="navbar">
                <li><a href="index.html">Home</a></li>
                <li><a href="shop.html">Shop</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="addtocart.html"> Cart<i class="fa-solid fa-bag-shopping"></i></a></li>
                <li><a href="contact.html">Contact</a></li>

                </li>
            </ul>
        </div>
    </section>

    <section id="page-header">

        <h2>Sign Up</h2>

        <p>To BUY MORE items</p>

    </section>

    <div class="container">

        <div class="login-form">
            <form action="" method="POST">
                <h1>Sign Up</h1>
                <p>
                    Sign up for more purchases in the future
                </p>
                <label for="email">Email</label>
                <input type="text" id="email" placeholder="Enter Email" name="email" required />

                <label for="psw">Password</label>
                <input type="password" placeholder="Enter Password" name="password" id="password" required />

                <label for="psw-repeat">Confirm Password</label>
                <input type="password" placeholder="Repeat Password" name="psw-repeat" id="repeat password" required />

                <label for="address">Address</label>
                <input type="address" placeholder="Address" name="address" id="address" required />

                <p>
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

                <div class="buttons">
                    <button type="submit" class="signupbtn" name="submit"><a href="orederplaced.html">SignUp</a></button>
                </div>
            </form>
            <?php


            if (isset($_POST['submit'])) {
                $email = isset($_POST['email']) ? $_POST['email'] : '';
                $password = isset($_POST['password']) ? $_POST['password'] : '';
                $address = isset($_POST['address']) ? $_POST['address'] : '';
                $verify_query = mysqli_query($conn, "SELECT Email FROM users WHERE Email='$email'");

                if (mysqli_num_rows($verify_query) != 0) {
                    echo "<div class ='message'>
            <p>Already registered!</p>
        </div><br>";
                    // echo "<a href='javascript:self.history.back()'><button class='btn'>Go Back</button>";
                } else {
                    mysqli_query($conn, "INSERT INTO users(Email,Password,Address) VALUES('$email','$password','$address')") or die("Error Occured");
                    echo "<div class='message'>
            <p>Registration successful!</p>
        </div> <br>";
                    header("Location:orederplaced.html");

                    // echo "<a href='login.php'><button class='btn'>Login Now</button>";
                }
            }
            ?>
        </div>

    <section id="newsletter" class="section-p1 section-m1">
    <div class="newstext">
        <h4>Sign In For more Promo Discounts</h4>
        <p>Get E-mail updates about <span> special offers</span></p>
    </div>
    <div class="form">
        <input type="text" placeholder="Your email address">
        <button class="normal"><a href="signup.html" >Sign Up</a></button>
    </div>
</section>
        <footer class="section-p1">
            <div class="col">
                <img class="logo" src="" alt="">
                <h4>Contact</h4>
                <p><strong>Address:</strong> Gathaghar, Bhaktapur, Nepal</p>
                <p><strong>Phone: (+977)9818385196</strong></p>
                <div class="follow">
                    <h4></h4>
                    <!-- <div class="icon">
                <i class="fa-brands fa-facebook"></i>
                <i class="fa-brands fa-twitter"></i>
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-pinterest"></i>
                <i class="fa-brands fa-youtube"></i>
            </div> -->
                </div>
            </div>
            <div class="col">
                <h4>About</h4>
                <p><a href="#">About Us</a></p>
                <p></p><a href="#">Delivery Information</a></p>
                <p></p><a href="#">Privacy Policy</a></p>
                <p></p><a href="#">Terms & Conditions</a></p>
                <p></p><a href="#">Contact Us</a></p>
            </div>

            <div class="col">
                <h4>Our Account</h4>
                <p></p><a href="#">Sign In</a></p>
                <p></p><a href="#">View Cart</a></p>
                <p></p><a href="#">Our Wishlist</a></p>
                <p></p><a href="#">Track my Order</a></p>
                <p></p><a href="#">Help</a></p>
            </div>
        </footer>
        <!-- <script src="signup.js"></script>
        <script src="common.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"> -->
</body>

</html>