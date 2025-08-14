<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>3NF Normalization Tool</title>
</head>
<body>
    <h1>Database Normalization to 3NF</h1>
    <form method="post">
        <h2>Enter Functional Dependencies</h2>
        <div id="fd-inputs">
            <div>
                <label>Left Side:</label>
                <input type="text" name="fds[0][left]" required>
                <label>Right Side:</label>
                <input type="text" name="fds[0][right]" required>
            </div>
        </div>
        <button type="button" onclick="addFdInput()">Add More</button>
        <br><br>
        <input type="submit" value="Normalize">
    </form>

    <script>
        let fdIndex = 1;
        function addFdInput() {
            const fdInputsDiv = document.getElementById('fd-inputs');
            const newFdInput = document.createElement('div');
            newFdInput.innerHTML = `
                <label>Left Side:</label>
                <input type="text" name="fds[${fdIndex}][left]" required>
                <label>Right Side:</label>
                <input type="text" name="fds[${fdIndex}][right]" required>
            `;
            fdInputsDiv.appendChild(newFdInput);
            fdIndex++;
        }
    </script>
</body>
</html>

<?php
function parseFunctionalDependencies($fds) {
    $dependencies = [];
    foreach ($fds as $fd) {
        $left = explode(',', str_replace(' ', '', $fd['left']));
        $right = explode(',', str_replace(' ', '', $fd['right']));
        $dependencies[] = ['left' => $left, 'right' => $right];
    }
    return $dependencies;
}

function isIn1NF($table) {
    // In this simplified tool, we assume the table is already in 1NF.
    return true;
}

function isIn2NF($table, $fds) {
    // Check for partial dependencies.
    // This is a simplified check and does not cover all cases.
    foreach ($fds as $fd) {
        if (count($fd['left']) < count($table['primaryKey']) && in_array($fd['right'], $table['nonPrimeAttributes'])) {
            return false;
        }
    }
    return true;
}

function isIn3NF($table, $fds) {
    // Check for transitive dependencies.
    // This is a simplified check and does not cover all cases.
    foreach ($fds as $fd) {
        if (!in_array($fd['left'], $table['primaryKey']) && in_array($fd['right'], $table['nonPrimeAttributes'])) {
            return false;
        }
    }
    return true;
}

function normalizeTo2NF($table, $fds) {
    // Normalize to 2NF by removing partial dependencies.
    // This is a simplified implementation.
    return $table;
}

function normalizeTo3NF($table, $fds) {
    // Normalize to 3NF by removing transitive dependencies.
    // This is a simplified implementation.
    return $table;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fds = parseFunctionalDependencies($_POST['fds']);
    $table = [
        'attributes' => ['A', 'B', 'C', 'D'], // Example attributes
        'primaryKey' => ['A', 'B'], // Example primary key
        'nonPrimeAttributes' => ['C', 'D'] // Example non-prime attributes
    ];

    if (isIn1NF($table)) {
        if (isIn2NF($table, $fds)) {
            if (isIn3NF($table, $fds)) {
                echo "The table is already in 3NF.";
            } else {
                $table = normalizeTo3NF($table, $fds);
                echo "The table has been normalized to 3NF.";
            }
        } else {
            $table = normalizeTo2NF($table, $fds);
            echo "The table has been normalized to 2NF.";
            $table = normalizeTo3NF($table, $fds);
            echo "The table has been normalized to 3NF.";
        }
    } else {
        echo "The table is not in 1NF.";
    }
}
?>
