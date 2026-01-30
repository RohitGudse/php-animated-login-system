<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <div class="bg-shape s1"></div>
    <div class="bg-shape s2"></div>
    <div class="bg-shape s3"></div>

    <div class="container">
        <div class="contact-card" id="card">
            <h1>contact Us</h1>
            <p>We would love to hear from you</p>

            <form action="submit.php" method="post" onsubmit="startAnimation()">

                <div class="input-group">
                    <input type="text" name="name" required>
                    <label>Your Name</label>
                </div>

                <div class="input-group">
                    <input type="email" name="email" required>
                    <label>email Address</label>
                </div>


                <div class="input-group">
                    <textarea name="message" rows="4" required></textarea>
                    <label>Your Message</label>

                </div>

                <button type="submit">Send Message</button>
            </form>

            <?php if (isset($_SESSION['error'])) { ?>
                <div class="success"><?php echo $_SESSION['success']; ?></div>
            <?php } ?>



            <?php if (isset($_SESSION['error'])) { ?>
                <div class="error"><?php echo $_SESSION['error']; ?></div>
            <?php } ?>

            

        </div>


    </div>

</body>

</html>