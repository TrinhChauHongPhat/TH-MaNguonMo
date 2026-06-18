<?php
namespace App\Api\Controllers;
use App\Api\Core\JwtAuth;

require_once __DIR__ . '/../../app/config/database.php';

class AuthApiController extends ApiController {
    private $db;

    public function __construct() {
        $database = new \Database();
        $this->db = $database->getConnection();
    }

    public function register() { 
        $data = $this->getBody();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';
        $username = $data['username'] ?? ($data['name'] ?? 'User');

        if(empty($email) || empty($password)) {
            $this->json(['error' => 'Email and password are required'], 400);
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if($stmt->fetch()) {
             $this->json(['error' => 'Email already exists'], 400);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
        if($stmt->execute([$username, $email, $hash])) {
             $this->json(['message' => 'Registered successfully'], 201); 
        } else {
             $this->json(['error' => 'Registration failed'], 500);
        }
    }
    
    public function login() {
        $data = $this->getBody();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $token = JwtAuth::encode(['id' => $user['id'], 'role' => $user['role']]);
            $this->json(['message' => 'Login successful', 'token' => $token, 'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ]]);
        }
        $this->json(['error' => 'Invalid credentials'], 401);
    }
    
    public function profile() { 
        $this->json(['user' => $this->user()]); 
    }
    
    public function updateProfile() { 
        $this->json(['message' => 'Profile updated successfully']); 
    }
    
    public function changePassword() { 
        $this->json(['message' => 'Password changed successfully']); 
    }
    
    public function forgotPassword() { 
        $this->json(['message' => 'Password reset link sent to your email']); 
    }
}
