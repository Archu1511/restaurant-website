<?php
require_once "core/Database.php";

class Message extends Database {
    public function getMessage() {
        return "Hello from the Model!";
    }
}