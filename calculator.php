 <!DOCTYPE html>
<html>
<head>
    <title>Simple Calculator</title>
</head>
<body>
    <h2>Simple Calculator</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <input type="number" step="any" name="num1" required><br><br>
        <input type="number" step="any" name="num2" required><br><br>
        <select name="op">
            <option value="+">+</option>
            <option value="-">−</option>
            <option value="*">×</option>
            <option value="/">÷</option>
        </select><br><br>
        <button type="submit" name="submit">Calculate</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $num1 = (float) $_POST['num1'];
        $num2 = (float) $_POST['num2'];
        $op = $_POST['op'];

        switch ($op) {
            case "+":
                echo "<h3>Result: " . ($num1 + $num2) . "</h3>";
                break;

            case "-":
                echo "<h3>Result: " . ($num1 - $num2) . "</h3>";
                break;

            case "*":
                echo "<h3>Result: " . ($num1 * $num2) . "</h3>";
                break;

            case "/":
                if ($num2 == 0) {
                    echo "<h3>Error: Cannot divide by zero!</h3>";
                } else {
                    echo "<h3>Result: " . ($num1 / $num2) . "</h3>";
                }
                break;

            default:
                echo "<h3>Error: Invalid operator selected.</h3>";
                break;
        }
    }
    ?>
</body>
</html>
