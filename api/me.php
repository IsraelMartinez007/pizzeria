<?php
require __DIR__ . '/db.php';

responder(['usuario' => $_SESSION['usuario'] ?? null]);
