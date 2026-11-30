<?php
$number1 = isset($_POST['number1']) ? trim((string) $_POST['number1']) : '';
$number2 = isset($_POST['number2']) ? trim((string) $_POST['number2']) : '';
$operation = isset($_POST['operation']) ? (string) $_POST['operation'] : 'add';
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($number1 === '' || $number2 === '') {
        $error = 'Please enter both numbers.';
    } elseif (!is_numeric($number1) || !is_numeric($number2)) {
        $error = 'Please enter valid numbers.';
    } else {
        $a = (float) $number1;
        $b = (float) $number2;

        switch ($operation) {
            case 'subtract':
                $result = $a - $b;
                break;
            case 'multiply':
                $result = $a * $b;
                break;
            case 'divide':
                if ($b == 0.0) {
                    $error = 'Cannot divide by zero.';
                } else {
                    $result = $a / $b;
                }
                break;
            default:
                $operation = 'add';
                $result = $a + $b;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Calculator</title>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            background: #eef2f7;
            font-family: Arial, sans-serif;
        }

        .calculator {
            width: min(360px, calc(100% - 32px));
            padding: 24px;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 12px 30px rgba(30, 50, 80, 0.15);
        }

        h1 {
            margin: 0 0 20px;
            text-align: center;
            color: #1f2937;
        }

        label {
            display: block;
            margin: 12px 0 6px;
            font-weight: bold;
            color: #374151;
        }

        input,
        select,
        button {
            box-sizing: border-box;
            width: 100%;
            min-height: 42px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 16px;
        }

        button {
            margin-top: 18px;
            border: 0;
            background: #2563eb;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .result {
            margin: 18px 0 0;
            padding: 14px;
            border-radius: 8px;
            background: #eff6ff;
            text-align: center;
            font-size: 20px;
            color: #1e3a8a;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <main class="calculator">
        <h1>Calculator</h1>
        <form method="post">
            <label for="number1">First number</label>
            <input id="number1" name="number1" type="number" step="any" value="<?= htmlspecialchars($number1) ?>" required>

            <label for="operation">Operation</label>
            <select id="operation" name="operation">
                <option value="add" <?= $operation === 'add' ? 'selected' : '' ?>>Add (+)</option>
                <option value="subtract" <?= $operation === 'subtract' ? 'selected' : '' ?>>Subtract (-)</option>
                <option value="multiply" <?= $operation === 'multiply' ? 'selected' : '' ?>>Multiply (*)</option>
                <option value="divide" <?= $operation === 'divide' ? 'selected' : '' ?>>Divide (/)</option>
            </select>

            <label for="number2">Second number</label>
            <input id="number2" name="number2" type="number" step="any" value="<?= htmlspecialchars($number2) ?>" required>

            <button type="submit">Calculate</button>
        </form>

        <?php if ($error !== null): ?>
            <p class="result error"><?= htmlspecialchars($error) ?></p>
        <?php elseif ($result !== null): ?>
            <p class="result">Result: <?= htmlspecialchars((string) $result) ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
