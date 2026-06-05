<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJvNji2B5F59P3fDqaWxJe3sdvG5r+9YVnVj6cpQ1S9aHkqF4jw+kPOMpmyZ" crossorigin="anonymous">
    <style>
        body {
            background: #f5f5f5;
            font-family: 'Arial', sans-serif;
        }
        .coming-soon-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .coming-soon-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }
        .countdown-timer {
            font-size: 3rem;
            font-weight: bold;
            margin: 20px 0;
            color: #007bff;
        }
        .btn-custom {
            background-color: #007bff;
            color: #ffffff;
            border-radius: 50px;
            padding: 10px 30px;
            font-size: 1.1rem;
            border: none;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="coming-soon-container">
        <div class="coming-soon-box">
            <h1 class="display-4">We're Launching Soon!</h1>
            <p class="lead">Stay tuned for something awesome. We're working hard to bring you the best experience.</p>

            <div id="countdown" class="countdown-timer"></div>

            <form>
                <div class="mb-3">
                    <input type="email" class="form-control form-control-lg" id="email" placeholder="Enter your email" required>
                </div>
                <button type="submit" class="btn btn-custom">Notify Me</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0VwZ5b6j6/N6UQe8pyxmxXq2r2DAwR+brrtVlg4vHeXy4BTS" crossorigin="anonymous"></script>
    <script>
        // Countdown Timer Script
        const countdownDate = new Date("Dec 31, 2024 23:59:59").getTime();

        const countdown = setInterval(function() {
            const now = new Date().getTime();
            const distance = countdownDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

          //  document.getElementById("countdown").innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
   document.getElementById("countdown").innerHTML =  hours + "h " + minutes + "m " + seconds + "s ";

            if (distance < 0) {
                clearInterval(countdown);
                document.getElementById("countdown").innerHTML = "EXPIRED";
            }
        }, 1000);
    </script>
</body>
</html>
