
<?php
require_once "db.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Receive form data
$fullName = trim($_POST["studentName"] ?? "");
$email = trim($_POST["studentEmail"] ?? "");
$eventName = trim($_POST["selectedEvent"] ?? "");

// Allowed events
$allowedEvents = [
    "Campus big event1",
    "Campus big event2",
    "Campus big event3"
];

// Validate input
$errors = [];

if ($fullName === "" || strlen($fullName) > 100) {
    $errors[] = "Please enter a valid name (maximum 100 characters).";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $errors[] = "Please enter a valid email address.";
}

if (!in_array($eventName, $allowedEvents, true)) {
    $errors[] = "Please select a valid campus event.";
}

// Insert data into database
if (empty($errors)) {

    $stmt = $conn->prepare(
        "INSERT INTO registrations (full_name, email, event_name)
         VALUES (?, ?, ?)"
    );

    if ($stmt === false) {
        error_log("Prepare failed: " . $conn->error);
        $errors[] = "Unable to process your registration. Please try again.";
    } else {

        $stmt->bind_param("sss", $fullName, $email, $eventName);

        if ($stmt->execute()) {
            $success = true;
        } else {
            error_log("Insert failed: " . $stmt->error);
            $errors[] = "Unable to save your registration. Please try again.";
        }

        $stmt->close();
    }
}

$conn->close();

// Escape output before displaying it
function escapeOutput($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Result - Campus Events Portal</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <main class="container py-5">

        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body p-4">

                <?php if (!empty($success)): ?>

                    <h2 class="text-success mb-3">
                        Registration Successful!
                    </h2>

                    <p>
                        Your registration interest has been saved
                        successfully.
                    </p>

                    <p>
                        <strong>Name:</strong>
                        <?= escapeOutput($fullName) ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?= escapeOutput($email) ?>
                    </p>

                    <p>
                        <strong>Event:</strong>
                        <?= escapeOutput($eventName) ?>
                    </p>

                <?php else: ?>

                    <h2 class="text-danger mb-3">
                        Registration Failed
                    </h2>

                    <?php foreach ($errors as $error): ?>
                        <div class="alert alert-danger">
                            <?= escapeOutput($error) ?>
                        </div>
                    <?php endforeach; ?>

                <?php endif; ?>

                <a href="index.php#registration"
                   class="btn btn-primary mt-3">
                    Back to Registration Form
                </a>

            </div>
        </div>

    </main>

</body>
</html>
