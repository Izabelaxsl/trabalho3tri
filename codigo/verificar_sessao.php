<?php
session_start();
if (!isset($_SESSION['idtutor'])) {
    header("Location: index.php");
}
