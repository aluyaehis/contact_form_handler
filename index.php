<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="form">
        <h2>Contact Us</h2> <br /><br />
        <form id="contactForm" action="process_form.php" method="post">
            <label for="name">Name:</label> <br />
            <input type="text" name="name" id="name" required>
            <span id="nameError" class="error-message"></span><br /><br />

            <label for="email">Email: </label><br />
            <input type="text" name="email" id="email" required>
            <span id="emailError" class="error-message"></span><br /><br />

            <label for="message">Message: </label><br />
            <input type="text" name="message" id="message" required>
            <span id="messageError" class="error-message"></span><br /><br />

            <button type="submit">Send</button>
        </form>
    </div>

    <script src="./js/validate.js"></script>
</body>

</html>