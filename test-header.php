<?php
session_start();
// For testing, you can manually set a session
// $_SESSION['user_id'] = 1;
// $_SESSION['user_name'] = 'Test User';
// $_SESSION['user_role'] = 'user';

include 'header.php';
?>

<div class="container" style="padding: 100px 0; text-align: center;">
    <h1>Header Test Page</h1>
    <p>You should see the login/register buttons in the top right corner.</p>
    <p>If you're logged in, you'll see your user menu.</p>
</div>

<?php include 'footer.php'; ?>