<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Site Under Maintenance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #1f4037, #99f2c8);
      color: white;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .maintenance-box {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 40px 30px;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      backdrop-filter: blur(10px);
    }
    .maintenance-box h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .maintenance-box p {
      font-size: 1.2rem;
      margin: 20px 0;
    }
    .spinner-border {
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <div class="maintenance-box">
    <h1>🚧 Under Maintenance</h1>
    <p>We're working hard to improve our website and we'll be back soon.</p>
    <p>Thank you for your patience!</p>
    <div class="spinner-border text-light" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
  </div>

</body>
</html>
