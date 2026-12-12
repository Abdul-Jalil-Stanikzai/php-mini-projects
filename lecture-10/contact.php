<?php
require __DIR__ . '/bootstrap.php';
requireLogin();

$fields = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    foreach ($fields as $key => $value) {
        $fields[$key] = input($_POST, $key);
    }
    if ($fields['name'] === '' || strlen($fields['name']) > 100) {
        $errors[] = 'Enter a name up to 100 characters.';
    }
    if (strlen($fields['email']) > 150 || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid reply email.';
    }
    if ($fields['subject'] === '' || strlen($fields['subject']) > 120 || preg_match('/[\r\n\x00]/', $fields['subject'])) {
        $errors[] = 'Enter a subject up to 120 characters on one line.';
    }
    if ($fields['message'] === '' || strlen($fields['message']) > 2000 || str_contains($fields['message'], "\0")) {
        $errors[] = 'Enter a message up to 2,000 characters.';
    }
    if ($errors === []) {
        $recipient = getenv('CONTACT_TO');
        $sender = getenv('CONTACT_FROM');
        $configured = filter_var($recipient, FILTER_VALIDATE_EMAIL) && filter_var($sender, FILTER_VALIDATE_EMAIL);
        $body = "Name: {$fields['name']}\nReply email: {$fields['email']}\n\n{$fields['message']}";
        $headers = ['From' => $sender, 'Reply-To' => $fields['email'], 'Content-Type' => 'text/plain; charset=UTF-8'];
        if ($configured && @mail($recipient, '[Student Portal] ' . $fields['subject'], $body, $headers)) {
            redirect('contact.php?sent=1');
        }
        logFailure($configured ? 'Contact mail transport failed' : 'Contact mail addresses are missing or invalid');
        http_response_code(503);
        $errors[] = 'Your message could not be sent. Please try again later.';
    } else {
        http_response_code(422);
    }
}

$title = 'Contact Us';
require __DIR__ . '/views/header.php';
?>
<?php if (input($_GET, 'sent') === '1'): ?>
    <p class="notice" role="status">Your message was sent.</p>
<?php endif; ?>
<?php require __DIR__ . '/views/errors.php'; ?>
<form method="post" action="contact.php" class="card">
    <?= csrfField() ?>
    <div class="grid">
        <label>Name<input name="name" value="<?= e($fields['name']) ?>" maxlength="100" required></label>
        <label>Email<input type="email" name="email" value="<?= e($fields['email']) ?>" maxlength="150" required></label>
    </div>
    <label>Subject<input name="subject" value="<?= e($fields['subject']) ?>" maxlength="120" required></label>
    <label>Message<textarea name="message" rows="5" maxlength="2000" required><?= e($fields['message']) ?></textarea></label>
    <button>Send message</button>
</form>
<?php require __DIR__ . '/views/footer.php'; ?>
