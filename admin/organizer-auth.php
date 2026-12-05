<?php

if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}

if (empty($_SESSION['organizer_id']))
{
    header("Location: organizer-login.php");
    exit;
}