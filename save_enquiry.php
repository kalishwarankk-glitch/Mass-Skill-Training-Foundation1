<?php
date_default_timezone_set('Asia/Kolkata');

// Collect fields from the form
$name    = isset($_POST['name']) ? trim($_POST['name']) : '';
$email   = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone   = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$program = isset($_POST['program']) ? trim($_POST['program']) : '';
$time    = date('Y-m-d H:i:s');

// Simple guard: only save if a name and email were posted
if ($name !== '' && $email !== '') {
    $file = __DIR__ . DIRECTORY_SEPARATOR . 'enquiries.csv';
    $isNew = !file_exists($file) || filesize($file) === 0;

    if ($handle = fopen($file, 'a')) {
        if ($isNew) {
            fputcsv($handle, ['Time', 'Name', 'Email', 'Phone', 'Interested Course']);
        }
        fputcsv($handle, [$time, $name, $email, $phone, $program]);
        fclose($handle);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Enquiry Received – Mass Skill Training Foundation</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body class="bg-green-blue">
    <div class="bg-squares"></div>
    <header class="top-bar">
      <div class="container top-bar-inner">
        <span class="top-bar-text">Thank you – your enquiry has been saved.</span>
        <a href="index.html" class="top-bar-cta">Back to Home</a>
      </div>
    </header>

    <main class="section">
      <div class="container">
        <h1>Enquiry Submitted</h1>
        <p>Your admission enquiry details have been stored successfully.</p>
        <p>
          You can download all saved enquiries as a CSV file (openable in Excel) or take a print
          out of this confirmation.
        </p>
        <p>
          <a class="btn btn-primary" href="enquiries.csv" download>Download Enquiries (CSV)</a>
        </p>
        <p>
          <button class="btn btn-ghost" type="button" onclick="window.print()">Print This Page</button>
        </p>
        <p>
          <a class="btn btn-ghost" href="index.html">Back to Website</a>
        </p>
      </div>
    </main>
  </body>
</html>

