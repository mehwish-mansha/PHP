<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validation</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
<div class="form-box">

    <h2>Contact Form</h2>
    <form method="POST" action="./validateResult.php">

        <label>Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Phone</label>
        <input type="tel" name="phone" placeholder="Enter your phone number" required>

        <label>Message</label>
        <textarea name="message" placeholder="Enter your message" required></textarea>

        <button type="btn" name="btn">Submit</button>

    </form>

</div>

</body>
</html>
