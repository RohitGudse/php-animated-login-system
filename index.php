<?php session_start();  ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <div class="card">
        <h2>Feedback</h2>



        <form action="submit.php" method="post" onsubmit="animateform()">
            <input type="text " name="name" placeholder="you name" required>


            <div class="stars">
                <input type="radio" name="rating" value="5">
                <input type="radio" name="rating" value="4">
                <input type="radio" name="rating" value="3">
            </div>

            <textarea name="feedback" placeholder="Your feedback"></textarea>
            <button>Submit</button>
        </form>

        <?php if (isset($_SESSION['msg'])) { ?>
            <p class="success"><?= $_SESSION['msg'] ?></p>
        <?php unset($_SESSION['msg']);
        } ?>


    </div>

    <script src=""></script>

</body>

</html>