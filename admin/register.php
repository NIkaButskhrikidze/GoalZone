<?php
session_start();
// Public registration is disabled — admin credentials are pre-configured
header('Location: login.php');
exit;
