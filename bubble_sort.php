<?php
/* ----------------------------------------------
   Bubble Sort in PHP (Browser Version)
   - Accepts array input from user
   - Allows ASC/DESC selection
   - Implements manual Bubble Sort (no sort(), asort(), etc.)
   - Returns sorted array + swap count
----------------------------------------------- */

function bubbleSort($arr, $order = "asc") {
    $n = count($arr);
    $swaps = 0;

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {

            $compare = ($order === "asc")
                ? $arr[$j] > $arr[$j + 1]
                : $arr[$j] < $arr[$j + 1];

            if ($compare) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
                $swaps++;
            }
        }
    }

    return [$arr, $swaps];
}

$original = [];
$sorted = [];
$swapCount = 0;
$hasResult = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['numbers'] ?? '');
    $order = $_POST['order'] ?? 'asc';

    // Convert user input string to array
    $original = array_map('intval', explode(',', $input));

    // Run Bubble Sort
    list($sorted, $swapCount) = bubbleSort($original, $order);

    $hasResult = true;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bubble Sort</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
:root {
  --soft-pink:#F8C8DC;
  --lavender:#C8A2C8;
  --cream:#FFF8E7;
  --charcoal:#3A3A3A;
  --rose:#E75480;
  --white:#ffffff;
}

body {
  margin:0;
  font-family:"Poppins", sans-serif;
  background:linear-gradient(135deg, var(--soft-pink), var(--lavender));
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:100vh;
  padding:20px;
}

.card {
  background:var(--white);
  width:100%;
  max-width:520px;
  padding:35px 40px;
  border-radius:22px;
  box-shadow:0 12px 35px rgba(0,0,0,0.12);
  text-align:center;
}

h1 {
  margin:0 0 16px;
  font-size:1.9rem;
  color:var(--charcoal);
}

label {
  display:block;
  text-align:left;
  margin-bottom:6px;
  font-weight:500;
  color:#444;
}

input, select {
  width:100%;
  padding:12px;
  border-radius:12px;
  border:1px solid #ccc;
  font-size:1rem;
  margin-bottom:16px;
}

input:focus, select:focus {
  border-color:var(--lavender);
  box-shadow:0 0 0 2px rgba(200,162,200,0.18);
  outline:none;
}

button {
  width:100%;
  padding:12px;
  border:none;
  border-radius:999px;
  background:var(--lavender);
  color:white;
  font-size:1rem;
  cursor:pointer;
  margin-top:10px;
}

button:hover {
  background:#b58ab5;
}

.result-box {
  background:#eaffef;
  border-radius:12px;
  padding:14px;
  margin-top:20px;
  font-size:1rem;
  color:#1b6b2f;
  font-weight:600;
}

.error {
  background:#ffe5e5;
  padding:12px;
  border-radius:10px;
  color:#a30000;
  margin-top:15px;
}
</style>
</head>
<body>

<div class="card">
  <h1>Bubble Sort</h1>

  <form method="post">
      <label>Enter numbers (comma-separated):</label>
      <input type="text" name="numbers" placeholder="e.g., 9, 2, 7, 4, 3" required>

      <label>Sort Order:</label>
      <select name="order">
          <option value="asc">Ascending</option>
          <option value="desc">Descending</option>
      </select>

      <button type="submit">Sort</button>
  </form>

  <?php if ($hasResult): ?>
      <div class="result-box">
          Original Array: [<?= implode(', ', $original) ?>]<br><br>
          Sorted (<?= htmlspecialchars($order) ?>): [<?= implode(', ', $sorted) ?>]<br><br>
          Total Swaps: <?= $swapCount ?>
      </div>
  <?php endif; ?>

</div>

</body>
</html>
