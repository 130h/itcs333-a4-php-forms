<?php
declare(strict_types=1);

// Show every PHP notice/warning while developing (rubric item 6)
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../src/validate.php';

// Escape text before printing it in HTML (protects against XSS)
function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Read one POST field safely. Returns '' if the field is missing
// or is not a plain string, so we never get "undefined index" warnings.
function field(string $key): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

// Values shown inside the inputs (empty on the first visit)
$values = ['name' => '', 'email' => '', 'message' => ''];

// Error messages shown under each input (empty at the start)
$errors = [];

// Run this block only when the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = [
        'name'    => field('name'),
        'email'   => field('email'),
        'message' => field('message'),
    ];

    // Name: required, 2-60 characters
    if (!validate_required($values['name'])) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($values['name'], 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    // Email: required and valid format
    if (!validate_required($values['email'])) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($values['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Message: required, 10-1000 characters
    if (!validate_required($values['message'])) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($values['message'], 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    // Valid POST: redirect to the success page (Post/Redirect/Get)
    if (!$errors) {
        header('Location: success.php', true, 303);
        exit;
    }

    // Invalid POST: no redirect, so the page continues below
    // and shows the form again (status 200) with errors.
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <form method="post" action="index.php" novalidate>
    <label>Name
      <input type="text" name="name" value="<?= h($values['name']) ?>">
    </label>
    <?php if (isset($errors['name'])): ?>
      <span class="error"><?= h($errors['name']) ?></span>
    <?php endif; ?>
    <br>

    <label>Email
      <input type="email" name="email" value="<?= h($values['email']) ?>">
    </label>
    <?php if (isset($errors['email'])): ?>
      <span class="error"><?= h($errors['email']) ?></span>
    <?php endif; ?>
    <br>

    <label>Message
      <textarea name="message"><?= h($values['message']) ?></textarea>
    </label>
    <?php if (isset($errors['message'])): ?>
      <span class="error"><?= h($errors['message']) ?></span>
    <?php endif; ?>
    <br>

    <button type="submit">Send</button>
  </form>
</body>
</html>