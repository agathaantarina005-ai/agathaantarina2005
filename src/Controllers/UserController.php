<?php
namespace src\Controllers;

class UserController {
    public function index() {
        echo json_encode([
            "success" => true,
            "data" => [
                ["id" => 1, "name" => "Admin"],
                ["id" => 2, "name" => "Novi"]
            ]
        ]);
    }

    public function show($id) {
        $users = [
            1 => ["id" => 1, "name" => "User 1"],
            2 => ["id" => 2, "name" => "Novi"]
        ];

        if (isset($users[$id])) {
            echo json_encode(["success" => true, "data" => [$users[$id]]]);
        } else {
            echo json_encode(["success" => false, "error" => "User not found"]);
        }
    }
}
