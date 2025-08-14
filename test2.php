<?php
// ChatGPT 4 

function inferFDsFromHeaders(array $headers, string $EmptyKey): array
{
    $prompt = "Given the following column headers: " . implode(", ", $headers) .
          ". What are the likely functional dependencies (FDs)? " .
          "For each FD, show onlt the output it as 'A → B' followed by a short explanation in parentheses. without beginning response. " .
          "Example: student_id → student_name (Each student has a unique ID that determines their name)";

    
    $postData = [
        "model" => "claude-3-5-sonnet-20241022",
        "max_tokens" => 1000,
        "messages" => [
            ["role" => "user", "content" => $prompt]
        ],
        "temperature" => 0.2
    ];
    
    $ch = curl_init("https://api.anthropic.com/v1/messages");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "x-api-key: {$EmptyKey}",
        "anthropic-version: 2023-06-01",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    
    $response = curl_exec($ch);
    
    // Check for cURL error
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return ["Error: cURL failed with message - $error_msg"];
    }
    
    curl_close($ch);
    $result = json_decode($response, true);
    
    // Uncomment to debug the full API response:
    // echo "<pre>" . htmlspecialchars(print_r($result, true)) . "</pre>";
    
    if (!isset($result['content'][0]['text'])) {
        // Check if there's an error message in the response
        if (isset($result['error']['message'])) {
            return ["Error: " . $result['error']['message']];
        }
        return ["Error: Could not fetch FDs."];
    }
    
    // Parse and return line-by-line FDs
    return array_filter(array_map('trim', explode("\n", $result['content'][0]['text'])));
}

// Sample headers
$headers = ['student_id', 'student_name', 'course_id', 'course_name'];

// Replace this with your Anthropic API key
$EmptyKey = '';  // Do NOT use the actual key in production

$fds = inferFDsFromHeaders($headers, $EmptyKey);

echo '<style>
    .fd-container {
        max-width: 600px;
        margin: 20px auto;
        font-family: "Segoe UI", Roboto, Arial, sans-serif;
    }
    
    .fd-header {
        background: linear-gradient(135deg, #3a7bd5, #00d2ff);
        color: white;
        padding: 15px 20px;
        border-radius: 10px 10px 0 0;
        font-size: 18px;
        font-weight: 500;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .fd-header i {
        margin-right: 8px;
    }
    
    .fd-hints-wrapper {
        background-color: white;
        border-radius: 0 0 10px 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 5px;
        border: 1px solid #eaeaea;
        border-top: none;
    }
    
    .fd-hint {
        padding: 15px 20px;
        margin: 10px;
        border-radius: 8px;
        background-color: #f8f9ff;
        border-left: 4px solid #3a7bd5;
        transition: all 0.3s ease;
    }
    
    .fd-hint:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        background-color: #f0f4ff;
    }
    
    .fd-arrow {
        color: #3a7bd5;
        font-size: 18px;
        margin: 0 8px;
        display: inline-block;
    }
    
    .fd-lhs {
        font-weight: 600;
        color: #444;
        background-color: #e9ecef;
        padding: 2px 8px;
        border-radius: 4px;
    }
    
    .fd-rhs {
        font-weight: 600;
        color: #444;
        background-color: #e9ecef;
        padding: 2px 8px;
        border-radius: 4px;
    }
    
    .fd-explanation {
        margin-top: 8px;
        color: #666;
        font-size: 14px;
        line-height: 1.5;
        padding-left: 10px;
        border-left: 2px solid #ddd;
    }
    
    .fd-no-explanation {
        color: #555;
    }
    
    .fd-lightbulb {
        color: #f9c846;
        margin-right: 5px;
    }
</style>';

// HTML container
echo '<div>
    <div class="fd-hints-wrapper">';

// Generate explanations for each FD
foreach ($fds as $fdLine) {
    // Check if there's already an explanation in the format "LHS → RHS (explanation)"
    if (preg_match('/^(.*?)\s*→\s*(.*?)\s*\((.*)\)$/', $fdLine, $matches)) {
        $lhs = htmlspecialchars(trim($matches[1]));
        $rhs = htmlspecialchars(trim($matches[2]));
        $explanation = htmlspecialchars(trim($matches[3]));
    } else {
        // If not in that format, we'll split and generate our own explanation
        $parts = explode('→', $fdLine);
        $lhs = htmlspecialchars(trim($parts[0]));
        $rhs = htmlspecialchars(trim($parts[1] ?? ''));
        
        // Generate an explanation based on the column names
        if (strpos($lhs, 'id') !== false && strpos($rhs, 'name') !== false) {
            $entity = str_replace('_id', '', $lhs);
            $explanation = "The $entity identifier uniquely determines its name";
        } elseif (strpos($lhs, 'id') !== false) {
            $explanation = "This appears to be a key dependency where $lhs uniquely identifies $rhs";
        } else {
            $explanation = "Based on database normalization principles, $lhs determines the value of $rhs";
        }
    }
    
    echo "<div class='fd-hint'>
            <span class='fd-lhs'>$lhs</span>
            <span class='fd-arrow'>→</span>
            <span class='fd-rhs'>$rhs</span>
            <div class='fd-explanation'>
                <span class='fd-lightbulb'>💡</span> $explanation
            </div>
          </div>";
}

echo '</div></div>';

// Include Font Awesome for icons (optional)
echo '<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>';



?>
