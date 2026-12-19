<?php
require 'config/database.php';
header('Location: ' . (empty($_SESSION['uid']) ? 'login.php' : 'dashboard.php'));
