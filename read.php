<?php

// --- CONFIGURATION ---
$dataFile = 'data.json'; 

// Define headers and their corresponding data keys
$headers = [
    'Full Name'         => 'full_name', 
    'Date of Birth'     => 'dob', 
    'Gender'            => 'gender', 
    'Father\'s Name'    => 'father_name', 
    'Mother\'s Name'    => 'mother_name', 
    'Guardian\'s Name'  => 'guardian_name', 
    'Mobile Number'     => 'mobile_number', 
    'Address'           => 'address', 
    'Email ID'          => 'email_id', 
    'Main Course'       => 'main_course', 
    'Sub Course'        => 'sub_course', 
    'Activities'        => 'activities' // This is an array, needs special handling
];

$submissions = [];

// --- DATA RETRIEVAL ---

if (file_exists($dataFile)) {
    $jsonContent = file_get_contents($dataFile);
    
    // Decode the JSON content into a PHP associative array
    $decodedData = json_decode($jsonContent, true);
    
    if (is_array($decodedData)) {
        $submissions = $decodedData;
    }
}

// Check for status message from form.php redirect
$status = $_GET['status'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Student Submissions</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px; }
        .container { max-width: 95%; margin: 0 auto; background-color: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #1976d2; text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 13px; vertical-align: top;}
        th { background-color: #e3f2fd; color: #0d47a1; font-weight: bold; }
        
        /* Status message styles */
        .status-message { text-align: center; margin-bottom: 15px; font-weight: bold; padding: 10px; border-radius: 5px; }
        .status-success { color: #388e3c; border: 1px solid #c8e6c9; background-color: #e8f5e9; }
        .status-error { color: #d32f2f; border: 1px solid #ffcdd2; background-color: #ffebee; }
        
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; }
            tr { border: 1px solid #ccc; margin-bottom: 5px; }
            td { border: none; border-bottom: 1px solid #eee; position: relative; padding-left: 50%; text-align: right; }
            td:before { 
                position: absolute;
                top: 6px;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                text-align: left;
                font-weight: bold;
                color: #555;
            }
            /* Labeling the data fields for mobile view */
            <?php 
            $index = 0;
            foreach (array_keys($headers) as $headerTitle): 
            ?>
                td:nth-of-type(<?php echo $index + 1; ?>):before { content: "<?php echo $headerTitle; ?>:"; }
            <?php 
                $index++;
            endforeach; 
            ?>
        }
    </style>
</head>
<body>

    <div class="container">
        <?php if ($status === 'success'): ?>
            <div class="status-message status-success">✅ Form data successfully submitted and saved (JSON format)!</div>
        <?php elseif ($status === 'error'): ?>
            <div class="status-message status-error">❌ Error: Submission failed. Could not save to JSON file.</div>
        <?php endif; ?>
        
        <h2>All Student Submissions</h2>

        <?php if (!empty($submissions)): ?>
            <table>
                <thead>
                    <tr>
                        <?php foreach (array_keys($headers) as $headerTitle): ?>
                            <th><?php echo $headerTitle; ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($submissions as $submission): ?>
                        <tr>
                            <?php foreach ($headers as $key): ?>
                                <td>
                                    <?php 
                                    $value = $submission[$key] ?? '';
                                    if (is_array($value)) {
                                        // For the 'activities' array, display as a comma-separated string
                                        echo empty($value) ? 'None' : implode(', ', $value);
                                    } else {
                                        echo $value;
                                    }
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center;">No submissions have been recorded yet.</p>
        <?php endif; ?>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="index.html">Go back to Registration Form</a>
        </p>
    </div>

</body>
</html>