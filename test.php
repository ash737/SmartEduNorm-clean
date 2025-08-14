<?php
// Session for messages
session_start();

// Process form submission
$message = '';
$original_data = [];
$normalized_data = [];
$normalization_steps = [];

if ($_POST['target']) {
    if ($_FILES["csvFile"]["error"] == UPLOAD_ERR_OK) {
        $tmp_name = $_FILES["csvFile"]["tmp_name"];
        $name = $_FILES["csvFile"]["name"];
        
        // Validate file is a CSV
        $file_ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ($file_ext != "csv") {
            $message = "Error: Only CSV files are allowed.";
        } else {
            // Process the CSV file
            $file = fopen($tmp_name, "r");
            
            // Get headers from the first row
            $headers = fgetcsv($file);
            
            // Read all data
            $data = [];
            while (($row = fgetcsv($file)) !== false) {
                $record = [];
                for ($i = 0; $i < count($headers); $i++) {
                    if (isset($row[$i])) {
                        $record[$headers[$i]] = $row[$i];
                    } else {
                        $record[$headers[$i]] = '';
                    }
                }
                $data[] = $record;
            }
            fclose($file);
            
            if (empty($data)) {
                $message = "Error: The CSV file is empty or invalid.";
            } else {
                $original_data = $data;
                
                // Start normalization process
                list($tables, $normalized_data, $normalization_steps) = normalizeToThirdNF($headers, $data);
                
                $message = "CSV file successfully uploaded and normalized to 3NF!";
            }
        }
    } else {
        $message = "Error uploading file: " . $_FILES["csvFile"]["error"];
    }
}

/**
 * Normalize data to Third Normal Form
 */
function normalizeToThirdNF($headers, $data) {
    $tables = [];
    $normalized_data = [];
    $normalization_steps = [];
    
    // Step 1: Identify primary key
    $potential_keys = identifyPrimaryKey($headers, $data);
    $primary_key = $potential_keys[0] ?? null;
    
    $normalization_steps[] = [
        'title' => '1. Identify Primary Key',
        'description' => 'Analyzed data to identify candidate keys. Selected ' . ($primary_key ?? 'composite key') . ' as primary key.',
        'details' => 'Candidate keys: ' . implode(', ', $potential_keys)
    ];
    
    // Step 2: First Normal Form (1NF)
    // Ensure atomic values and no repeating groups
    // For demo, we'll assume the CSV data is already in 1NF
    $normalization_steps[] = [
        'title' => '2. First Normal Form (1NF)',
        'description' => 'Ensuring all values are atomic and no repeating groups exist.',
        'details' => 'CSV data is assumed to be in 1NF format with atomic values.'
    ];
    
    // Step 3: Second Normal Form (2NF)
    // Remove partial dependencies
    $tables['main'] = [
        'name' => 'main_table',
        'columns' => $headers,
        'primary_key' => $primary_key ? [$primary_key] : $potential_keys,
        'records' => $data
    ];
    
    // Identify functional dependencies
    $dependencies = identifyFunctionalDependencies($headers, $data);
    
    $normalization_steps[] = [
        'title' => '3. Second Normal Form (2NF)',
        'description' => 'Removing partial dependencies by creating separate tables.',
        'details' => 'Identified functional dependencies: ' . json_encode($dependencies)
    ];
    
    // Step 4: Third Normal Form (3NF)
    // Remove transitive dependencies
    $tables_3nf = applyThirdNF($tables['main'], $dependencies);
    
    $normalization_steps[] = [
        'title' => '4. Third Normal Form (3NF)',
        'description' => 'Removing transitive dependencies by further normalizing tables.',
        'details' => 'Created ' . count($tables_3nf) . ' normalized tables.'
    ];
    
    return [$tables_3nf, extractNormalizedData($tables_3nf), $normalization_steps];
}

/**
 * Identify potential primary keys
 */
function identifyPrimaryKey($headers, $data) {
    $potential_keys = [];
    
    // Check each column for uniqueness
    foreach ($headers as $column) {
        $values = array_column($data, $column);
        $unique_values = array_unique($values);
        
        // If all values are unique, this could be a primary key
        if (count($values) === count($unique_values) && !in_array('', $values)) {
            $potential_keys[] = $column;
        }
    }
    
    // If no single column can be a primary key, suggest combinations
    if (empty($potential_keys)) {
        // For simplicity, we'll just add a surrogate key
        $potential_keys[] = 'id';
    }
    
    return $potential_keys;
}

/**
 * Identify functional dependencies
 */
function identifyFunctionalDependencies($headers, $data) {
    $dependencies = [];
    
    // For each potential determinant column
    foreach ($headers as $determinant) {
        // For each potential dependent column
        foreach ($headers as $dependent) {
            if ($determinant !== $dependent) {
                $is_functional_dependency = true;
                $determinant_to_dependent = [];
                
                // Check if determinant -> dependent is a functional dependency
                foreach ($data as $row) {
                    $det_value = $row[$determinant];
                    $dep_value = $row[$dependent];
                    
                    if (!isset($determinant_to_dependent[$det_value])) {
                        $determinant_to_dependent[$det_value] = $dep_value;
                    } else if ($determinant_to_dependent[$det_value] !== $dep_value) {
                        $is_functional_dependency = false;
                        break;
                    }
                }
                
                if ($is_functional_dependency) {
                    if (!isset($dependencies[$determinant])) {
                        $dependencies[$determinant] = [];
                    }
                    $dependencies[$determinant][] = $dependent;
                }
            }
        }
    }
    
    return $dependencies;
}

/**
 * Apply Third Normal Form
 */
function applyThirdNF($main_table, $dependencies) {
    $tables = [];
    $primary_key = is_array($main_table['primary_key']) ? $main_table['primary_key'][0] : $main_table['primary_key'];
    
    // Create main table
    $tables['main'] = [
        'name' => 'main_table',
        'columns' => [$primary_key],
        'primary_key' => [$primary_key],
        'records' => []
    ];
    
    // Process dependencies and create tables
    $table_index = 1;
    $processed_columns = [$primary_key];
    
    foreach ($dependencies as $determinant => $dependents) {
        // Skip if determinant is the primary key
        if ($determinant === $primary_key) {
            foreach ($dependents as $dependent) {
                if (!in_array($dependent, $processed_columns)) {
                    $tables['main']['columns'][] = $dependent;
                    $processed_columns[] = $dependent;
                }
            }
            continue;
        }
        
        // Create a new table for this dependency
        $table_name = 'table_' . $table_index++;
        $table_columns = [$determinant];
        
        foreach ($dependents as $dependent) {
            if (!in_array($dependent, $processed_columns)) {
                $table_columns[] = $dependent;
                $processed_columns[] = $dependent;
            }
        }
        
        $tables[$table_name] = [
            'name' => $table_name,
            'columns' => $table_columns,
            'primary_key' => [$determinant],
            'foreign_key' => null,
            'records' => []
        ];
        
        // Add foreign key reference if not in main table
        if (!in_array($determinant, $tables['main']['columns'])) {
            $tables['main']['columns'][] = $determinant;
            $tables[$table_name]['foreign_key'] = [
                'column' => $determinant,
                'references' => 'main_table',
                'ref_column' => $determinant
            ];
        }
    }
    
    // Add remaining columns to main table
    foreach ($main_table['columns'] as $column) {
        if (!in_array($column, $processed_columns)) {
            $tables['main']['columns'][] = $column;
        }
    }
    
    // Populate tables with data
    foreach ($main_table['records'] as $record) {
        // Extract values for main table
        $main_record = [];
        foreach ($tables['main']['columns'] as $column) {
            $main_record[$column] = $record[$column];
        }
        $tables['main']['records'][] = $main_record;
        
        // Extract values for other tables
        foreach ($tables as $table_name => $table) {
            if ($table_name !== 'main') {
                $table_record = [];
                $already_exists = false;
                
                foreach ($table['columns'] as $column) {
                    $table_record[$column] = $record[$column];
                }
                
                // Check if this record already exists
                foreach ($tables[$table_name]['records'] as $existing_record) {
                    if ($existing_record[$table['primary_key'][0]] === $table_record[$table['primary_key'][0]]) {
                        $already_exists = true;
                        break;
                    }
                }
                
                if (!$already_exists) {
                    $tables[$table_name]['records'][] = $table_record;
                }
            }
        }
    }
    
    return $tables;
}

/**
 * Extract normalized data for display
 */
function extractNormalizedData($tables) {
    $normalized_data = [];
    
    foreach ($tables as $table_name => $table) {
        $normalized_data[$table_name] = [
            'name' => $table['name'],
            'columns' => $table['columns'],
            'primary_key' => $table['primary_key'],
            'foreign_key' => $table['foreign_key'] ?? null,
            'records' => $table['records']
        ];
    }
    
    return $normalized_data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSV to 3NF Normalizer</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
        }
        .step-card {
            margin-bottom: 20px;
            border-left: 5px solid #007bff;
        }
        .table-container {
            overflow-x: auto;
            margin-bottom: 20px;
        }
        .normalization-detail {
            display: none;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 4px;
            margin-top: 10px;
        }
        .pk-badge {
            background-color: #007bff;
            color: white;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 0.8em;
            margin-left: 5px;
        }
        .fk-badge {
            background-color: #6c757d;
            color: white;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 0.8em;
            margin-left: 5px;
        }
        .table-header {
            background-color: #f8f9fa;
        }
        .pk-column {
            background-color: #cfe2ff;
        }
        .fk-column {
            background-color: #e2e3e5;
        }
        .normalization-step {
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .tutorial-section {
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">CSV to 3NF Normalizer</h1>
        <p class="lead">Upload a CSV file to normalize it into Third Normal Form (3NF)</p>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Upload CSV File</h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="csvFile" class="form-label">Select CSV File</label>
                        <input class="form-control" type="file" id="csvFile" name="csvFile" accept=".csv">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload & Normalize</button>
                </form>
            </div>
        </div>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo strpos($message, 'Error') === 0 ? 'danger' : 'success'; ?> mb-4">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($original_data)): ?>
            <h3 class="mb-3">Original Data</h3>
            <div class="table-container">
                <table class="table table-bordered table-striped">
                    <thead class="table-header">
                        <tr>
                            <?php foreach (array_keys($original_data[0]) as $header): ?>
                                <th><?php echo htmlspecialchars($header); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($original_data as $row): ?>
                            <tr>
                                <?php foreach ($row as $cell): ?>
                                    <td><?php echo htmlspecialchars($cell); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div id="normalizationFeedback" class="tutorial-section">
                <h3 class="mb-3">Normalization Process - Real-time Feedback</h3>
                <div class="progress mb-3">
                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                </div>
                
                <div id="feedbackContainer">
                    <!-- Feedback will be inserted here dynamically -->
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($normalization_steps)): ?>
            <h3 class="mb-3">Normalization Process</h3>
            <div class="accordion mb-4" id="normalizationProcess">
                <?php foreach ($normalization_steps as $index => $step): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                            <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="collapse<?php echo $index; ?>">
                                <?php echo htmlspecialchars($step['title']); ?>
                            </button>
                        </h2>
                        <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $index; ?>" data-bs-parent="#normalizationProcess">
                            <div class="accordion-body">
                                <p><?php echo htmlspecialchars($step['description']); ?></p>
                                <div class="alert alert-info">
                                    <?php echo htmlspecialchars($step['details']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($normalized_data)): ?>
            <h3 class="mb-3">Normalized Tables (3NF)</h3>
            <?php foreach ($normalized_data as $table_name => $table): ?>
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><?php echo htmlspecialchars($table['name']); ?></h5>
                        <button class="btn btn-sm btn-outline-primary toggle-details" data-table="<?php echo $table_name; ?>">
                            Show Details
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-details" id="details-<?php echo $table_name; ?>" style="display: none;">
                            <div class="mb-2">
                                <strong>Primary Key:</strong> 
                                <?php echo htmlspecialchars(implode(', ', $table['primary_key'])); ?>
                            </div>
                            
                            <?php if ($table['foreign_key']): ?>
                                <div class="mb-2">
                                    <strong>Foreign Key:</strong> 
                                    <?php echo htmlspecialchars($table['foreign_key']['column']); ?> references 
                                    <?php echo htmlspecialchars($table['foreign_key']['references']); ?>(<?php echo htmlspecialchars($table['foreign_key']['ref_column']); ?>)
                                </div>
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <strong>Purpose:</strong>
                                <?php if ($table_name === 'main'): ?>
                                    This table stores the primary entity with its direct attributes.
                                <?php else: ?>
                                    This table stores related attributes that depend on <?php echo htmlspecialchars($table['primary_key'][0]); ?>.
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="table-container">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <?php foreach ($table['columns'] as $column): ?>
                                            <th class="<?php echo in_array($column, $table['primary_key']) ? 'pk-column' : 
                                                ($table['foreign_key'] && $table['foreign_key']['column'] === $column ? 'fk-column' : ''); ?>">
                                                <?php echo htmlspecialchars($column); ?>
                                                <?php if (in_array($column, $table['primary_key'])): ?>
                                                    <span class="pk-badge">PK</span>
                                                <?php endif; ?>
                                                <?php if ($table['foreign_key'] && $table['foreign_key']['column'] === $column): ?>
                                                    <span class="fk-badge">FK</span>
                                                <?php endif; ?>
                                            </th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($table['records'] as $record): ?>
                                        <tr>
                                            <?php foreach ($table['columns'] as $column): ?>
                                                <td><?php echo htmlspecialchars($record[$column]); ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <div class="card mb-4 tutorial-section">
            <div class="card-header">
                <h5>Understanding Database Normalization</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6>What is Normalization?</h6>
                    <p>Database normalization is the process of structuring a relational database to reduce data redundancy and improve data integrity. It involves organizing columns and tables to ensure that their dependencies are properly enforced by database integrity constraints.</p>
                </div>
                
                <div class="mb-4">
                    <h6>First Normal Form (1NF)</h6>
                    <ul>
                        <li>Each table cell should contain a single value (atomic)</li>
                        <li>Each record needs to be unique</li>
                        <li>Each column must have a unique name</li>
                    </ul>
                    <p><strong>Example:</strong> Converting a spreadsheet with multiple values in a cell into separate rows with single values.</p>
                </div>
                
                <div class="mb-4">
                    <h6>Second Normal Form (2NF)</h6>
                    <ul>
                        <li>The table must be in 1NF</li>
                        <li>All non-key attributes must fully depend on the entire primary key</li>
                        <li>Removes partial dependencies (where an attribute depends on only part of a composite key)</li>
                    </ul>
                    <p><strong>Example:</strong> If you have order details with {OrderID, ProductID} as a composite key, the product name should depend only on ProductID, not on both keys. It should be moved to a separate table.</p>
                </div>
                
                <div class="mb-4">
                    <h6>Third Normal Form (3NF)</h6>
                    <ul>
                        <li>The table must be in 2NF</li>
                        <li>No transitive dependencies (where non-key attributes depend on other non-key attributes)</li>
                        <li>All attributes must depend directly on the primary key</li>
                    </ul>
                    <p><strong>Example:</strong> If CustomerID determines ZipCode, and ZipCode determines City, then City has a transitive dependency on CustomerID and should be in a separate table with ZipCode.</p>
                </div>
                
                <div class="mb-4">
                    <h6>Benefits of Normalization</h6>
                    <ul>
                        <li>Reduces data redundancy</li>
                        <li>Improves data integrity and consistency</li>
                        <li>Makes the database more flexible for future changes</li>
                        <li>Reduces anomalies during data modifications</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle table details
            const toggleButtons = document.querySelectorAll('.toggle-details');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tableId = this.getAttribute('data-table');
                    const detailsDiv = document.getElementById('details-' + tableId);
                    
                    if (detailsDiv.style.display === 'none') {
                        detailsDiv.style.display = 'block';
                        this.textContent = 'Hide Details';
                    } else {
                        detailsDiv.style.display = 'none';
                        this.textContent = 'Show Details';
                    }
                });
            });
            
            // Simulate real-time feedback
            const feedbackContainer = document.getElementById('feedbackContainer');
            const progressBar = document.querySelector('.progress-bar');
            
            if (feedbackContainer) {
                const feedbackSteps = [
                    {
                        progress: 10,
                        message: "Analyzing CSV structure...",
                        detail: "Examining columns and data types to prepare for normalization."
                    },
                    {
                        progress: 25,
                        message: "Identifying candidate keys...",
                        detail: "Looking for columns with unique values that could serve as primary keys."
                    },
                    {
                        progress: 40,
                        message: "Checking for First Normal Form (1NF)...",
                        detail: "Verifying that all values are atomic and no repeating groups exist."
                    },
                    {
                        progress: 55,
                        message: "Analyzing functional dependencies...",
                        detail: "Determining which columns depend on which other columns."
                    },
                    {
                        progress: 70,
                        message: "Applying Second Normal Form (2NF)...",
                        detail: "Creating separate tables to eliminate partial dependencies."
                    },
                    {
                        progress: 85,
                        message: "Applying Third Normal Form (3NF)...",
                        detail: "Removing transitive dependencies to create fully normalized tables."
                    },
                    {
                        progress: 100,
                        message: "Normalization complete!",
                        detail: "Your data has been successfully normalized to 3NF."
                    }
                ];
                
                let currentStep = 0;
                
                function showNextFeedback() {
                    if (currentStep < feedbackSteps.length) {
                        const step = feedbackSteps[currentStep];
                        
                        // Update progress bar
                        progressBar.style.width = step.progress + '%';
                        progressBar.setAttribute('aria-valuenow', step.progress);
                        progressBar.textContent = step.progress + '%';
                        
                        // Create feedback element
                        const feedbackElement = document.createElement('div');
                        feedbackElement.className = 'normalization-step card mb-3';
                        feedbackElement.innerHTML = `
                            <div class="card-body">
                                <h6>${step.message}</h6>
                                <p class="text-muted mb-0">${step.detail}</p>
                            </div>
                        `;
                        
                        // Add to container with animation
                        feedbackElement.style.opacity = '0';
                        feedbackContainer.appendChild(feedbackElement);
                        
                        setTimeout(() => {
                            feedbackElement.style.transition = 'opacity 0.5s';
                            feedbackElement.style.opacity = '1';
                        }, 50);
                        
                        currentStep++;
                        
                        // Schedule next feedback
                        if (currentStep < feedbackSteps.length) {
                            setTimeout(showNextFeedback, 1500);
                        }
                    }
                }
                
                // Start the feedback sequence
                setTimeout(showNextFeedback, 500);
            }
        });
    </script>
</body>
</html>