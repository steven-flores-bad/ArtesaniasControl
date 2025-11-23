<?php
class ErroresController {

    public function __construct($error="Page Not Found") {
        echo "<h1>$error</h1>";
    }
}