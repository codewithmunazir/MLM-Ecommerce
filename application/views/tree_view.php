<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tree View</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .tree ul {
      padding-top: 20px; position: relative;
      display: flex; justify-content: center;
    }
    .tree li {
      list-style-type: none;
      text-align: center;
      margin: 0 20px; position: relative;
    }
    .tree li::before, .tree li::after {
      content: '';
      position: absolute; top: 0; border-top: 2px solid #ccc;
      width: 50%; height: 20px;
    }
    .tree li::before { left: -50%; border-right: 2px solid #ccc; }
    .tree li::after { right: -50%; border-left: 2px solid #ccc; }
    .tree li:only-child::before, 
    .tree li:only-child::after { content: none; }
    .tree li:only-child { padding-top: 0; }
    .tree li:first-child::before, 
    .tree li:last-child::after { border: none; }
    .tree li:last-child::before { border-radius: 0 5px 0 0; }
    .tree li:first-child::after { border-radius: 5px 0 0 0; }
    .node {
      padding: 10px 15px;
      border: 2px solid #0d6efd;
      border-radius: 50px;
      display: inline-block;
      background-color: #fff;
      color: #0d6efd;
      font-weight: bold;
    }
  </style>
</head>
<body class="p-4">
  <div class="tree">
    <?= $tree ?>
    <div class="mt-4">
   <hr>
    <p><b>Left Side = <?= $left_count ?> (<?= implode(', ', $left_users) ?>) → PV Sum: <?= $left_pvsum ?></b></p>
<p><b>Right Side = <?= $right_count ?> (<?= implode(', ', $right_users) ?>) → PV Sum: <?= $right_pvsum ?></b></p>


  </div>
  </div>
</body>
</html>
