<?php
// Simple entry for the auth folder — redirect to the main login page.
// This prevents 404 when someone visits /Apex/auth/
header('Location: ../login.php');
exit;
