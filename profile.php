<?php
require "partials/auth.php";

if (isStudent()) {
    header("Location: student-profile.php");
} else {
    header("Location: admin-profile.php");
}
exit;
?>
