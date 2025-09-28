<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- custom css file link  -->
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <section id="header">
        <a href="#"><img src="" class="logo" alt=""></a>

        <div>
            <ul id="navbar">
                <li><a class="active" href="index.html">Home</a></li>
                <li><a href="shop.html">Shop</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="addtocart.html"> Cart<i class="fa-solid fa-bag-shopping"></i></a></li> 
                <li><a href="contact.html">Contact</a></li>
                
            </ul>
        </div>
    </section>
    <section id="page-header">

        <h2>#checkout</h2>
        
        <p>Upto 70% off!</p>
        
    </section>
    

    <div class="containerpay">
    <?php
include("connection.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit'])) {
        $fullname = isset($_POST['fullname']) ? $_POST['fullname'] : '';
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $address = isset($_POST['address']) ? $_POST['address'] : '';
        $city = isset($_POST['city']) ? $_POST['city'] : '';
        $state = isset($_POST['state']) ? $_POST['state'] : '';
        $name_on_card = isset($_POST['name_on_card']) ? $_POST['name_on_card'] : '';
        $credit_card_number = isset($_POST['credit_card_number']) ? $_POST['credit_card_number'] : '';
        $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';
        
        
        mysqli_query($conn, "INSERT INTO orders (fullname, email, address, city, state, name_on_card, credit_card_number, payment_method)
        VALUES ('$fullname', '$email', '$address', '$city', '$state', '$name_on_card', '$credit_card_number', '$payment_method')") or die("Error Occured");
        
       
    }
}

$conn->close();
?>


        <form action="" method="post">
    
            <div class="row">
    
                <div class="col">
    
                    <h3 class="title">billing address</h3>
    
                    <div class="inputBox">
                        <span>full name :</span>
                        <input type="text" name="fullname" placeholder="enter">
                    </div>
                    <div class="inputBox">
                        <span>email :</span>
                        <input type="email" name="email" placeholder="example@example.com">
                    </div>
                    <div class="inputBox">
                        <span>address :</span>
                        <input type="text" name="address" placeholder="room - street - locality">
                    </div>
                    <div class="inputBox">
                        <span>city :</span>
                        <input type="text" name="city" placeholder="enter">
                    </div>
    
                    <div class="flex">
                        <div class="inputBox">
                            <span>state :</span>
                            <input type="text" name="state" placeholder="Bagmati">
                        </div>
                        
                    </div>
    
                </div>
    
                <div class="col">
    
                    <h3 class="title">payment</h3>
    
                    <div class="inputBox">
                        <span>Branch accepted :</span>
                        <img src="logo.png" alt="">
                    
                    <div class="inputBox">
                        <span>Products:</span>
                        <input type="text" name="name_on_card" placeholder="enter">
                    </div>
                    <div class="inputBox">
                        <span>Order Number :</span>
                        <input type="number" name="credit_card_number" placeholder="0">
                    </div>
                    <div class="inputBox">
                        <span>Phone Number :</span>
                        <input type="number" name="credit_card_number" placeholder="+977">
                    </div>
                    </div>
    
                    <div class="flex">
                        <div class="inputBox">
                            <label for="payment_method">Choose Payment Method:</label>
                            <select name="payment_method" id="payment_method">
                              <option value="Cash on Delivery">Cash on Delivery</option>
                            </select>
                        </div>
                    </div>
    
                </div>
        
            </div>
    <button type="submit" class="submit-btn" name = "submit"><a href="login.php">Submit</a></button>
            <!-- <button type="submit" class="submit-btn" name = "submit" >Proceed to checkout</button> -->
    
        </form>
    
    </div> 
    

    <!-- <div class="containerpay">
ore
        <form action="">
    
            <div class="row">
    
                <div class="col">
    
                    <h3 class="title">billing address</h3>
    
                    <div class="inputBox">
                        <span>full name :</span>
                        <input type="text" placeholder="enter">
                    </div>
                    <div class="inputBox">
                        <span>email :</span>
                        <input type="email" placeholder="example@example.com">
                    </div>
                    <div class="inputBox">
                        <span>address :</span>
                        <input type="text" placeholder="room - street - locality">
                    </div>
                    <div class="inputBox">
                        <span>city :</span>
                        <input type="text" placeholder="enter">
                    </div>
    
                    <div class="flex">
                        <div class="inputBox">
                            <span>state :</span>
                            <input type="text" placeholder="Bagmati">
                        </div>
                        
                    </div>
    
                </div>
    
                <div class="col">
    
                    <h3 class="title">payment</h3>
    
                    <div class="inputBox">
                        <span>Branch accepted :</span>
                        <img src="logo.png" alt="">
                    
                    <div class="inputBox">
                        <span>name on card :</span>
                        <input type="text" placeholder="enter">
                    </div>
                    <div class="inputBox">
                        <span>credit card number :</span>
                        <input type="number" placeholder="134-345-789-8356">
                    </div>
                    </div>
    
                    <div class="flex">
                        <div class="inputBox">
                            <label for="cars">Choose Payment Method:</label>

<select name="payment" id="cars">
  <option value="Cash on Delivery">Cash on Delivery</option>
</select>
                        </div>
                    </div>
    
                </div>
        
            </div>
    
        <button class="submit-btn"><a href="orederplaced.html" >Proceed to checkout</a></button>
    
        </form>
    
    </div>   -->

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

 
    
</body>
</html>