<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../model/mailer.php';
require_once __DIR__ . '/../controller/userC.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

/* -------------------------------------------------
   Helper: insert approved user into DB if not exists
------------------------------------------------- */
function insertUserToDBIfNotExists($user) {
    $pdo = obtenirPDO();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$user['username'], $user['email']]);
    $exists = $stmt->fetchColumn();

    if (!$exists) {
        $stmt = $pdo->prepare("
            INSERT INTO users 
            (username, email, password_hash, role, firstName, lastName, phone) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $user['username'],
            $user['email'],
            $user['passwordHash'],
            $user['role'] ?? 0,
            $user['firstName'] ?? null,
            $user['lastName'] ?? null,
            $user['phone'] ?? null
        ]);
    }
    return true; // already exists
}

$userC = new UserC();

switch ($action) {

    /* ----------------------------- SIGN UP ----------------------------------- */
    case 'signup':
        $username  = trim($_POST['username'] ?? '');
        $firstName = trim($_POST['firstName'] ?? '');
        $lastName  = trim($_POST['lastName'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $password  = $_POST['password'] ?? '';

        if (!$username || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $_SESSION['signup_error'] = 'Données invalides.';
            header('Location: ' . BASE_URL . 'view/FrontOffice/login.php');
            exit;
        }

        if ($phone && (!ctype_digit($phone) || strlen($phone) < 8 || strlen($phone) > 15)) {
            $_SESSION['signup_error'] = 'Numéro de téléphone invalide.';
            header('Location: ' . BASE_URL . 'view/FrontOffice/login.php');
            exit;
        }

        $userData = [
            'username' => $username,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'passwordHash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 0,
            'accepted' => null,
            'created_at' => time()
        ];

        $userC->create($userData);

        $_SESSION['uid'] = $username;
        $_SESSION['signup_success'] = true;

        // Email to admin
        $adminEmail = 'louayfkiri06@gmail.com';
        $approveLink = BASE_URL . "controller/validateUser.php?action=approve&user=$username";
        $refuseLink  = BASE_URL . "controller/validateUser.php?action=refuse&user=$username";

        $subject = "Nouvel utilisateur à valider";
        $body = "
        <p>Bonjour Admin,</p>
        <p>Un nouvel utilisateur vient de s'inscrire :</p>
        <ul>
            <li>Nom d'utilisateur: $username</li>
            <li>Email: $email</li>
        </ul>
        <p>Veuillez approuver ou refuser :</p>
        <p>
            <a href='$approveLink' style='padding:10px 20px;background-color:#27ae60;color:#fff;text-decoration:none;border-radius:5px;'>Approuver</a>
            &nbsp;&nbsp;
            <a href='$refuseLink' style='padding:10px 20px;background-color:#e74c3c;color:#fff;text-decoration:none;border-radius:5px;'>Refuser</a>
        </p>";

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        mail($adminEmail, $subject, $body, $headers);

        header('Location: ' . BASE_URL . 'view/FrontOffice/login.php');
        exit;

    /* ----------------------------- LOGIN ----------------------------------- */
    case 'login':
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $_SESSION['error'] = 'Email et mot de passe requis.';
            header('Location: ' . BASE_URL . 'view/FrontOffice/login.php');
            exit;
        }

        $userFound = $userC->findByEmail($email);
        if (!$userFound || !password_verify($password, $userFound['passwordHash'])) {
            $_SESSION['error'] = 'Email ou mot de passe incorrect.';
            header('Location: ' . BASE_URL . 'view/FrontOffice/login.php');
            exit;
        }

        // Determine status
        $status = $userFound['accepted'] === null ? 'pending' :
                  ($userFound['accepted'] === false ? 'refused' : 'approved');

        if ($status === 'refused') {
            $_SESSION['uid'] = $userFound['username'];
            $_SESSION['user'] = $userFound;
            header('Location: ' . BASE_URL . 'view/FrontOffice/user-status.php');
            exit;
        }

        if ($status === 'pending') {
            $createdAt = $userFound['created_at'] ?? time();
            $remaining = max(0, 48*3600 - (time() - $createdAt));

            if ($remaining <= 0) {
                $userFound['accepted'] = false;
                $userC->update($userFound['username'], $userFound);
                $_SESSION['uid'] = $userFound['username'];
                $_SESSION['user'] = $userFound;
                header('Location: ' . BASE_URL . 'view/FrontOffice/user-status.php');
                exit;
            }

            $_SESSION['uid'] = $userFound['username'];
            $_SESSION['user'] = $userFound;
            header('Location: ' . BASE_URL . 'view/FrontOffice/user-status.php');
            exit;
        }

        // Approved → insert once and redirect
        if ($status === 'approved') {
            insertUserToDBIfNotExists($userFound);

            $_SESSION['uid'] = $userFound['username'];
            $_SESSION['user'] = $userFound;

            if (($userFound['role'] ?? 0) == 1) {
                header('Location: ' . BASE_URL . 'controller/admin.php?action=dashboard');
            } else {
                header('Location: ' . BASE_URL . 'view/FrontOffice/user-dashboard.php');
            }
            exit;
        }

        break;

    /* ----------------------------- LOGOUT ----------------------------------- */
    case 'logout':
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . 'view/FrontOffice/login.php');
        exit;

    default:
        http_response_code(400);
        echo 'Action invalide.';
        exit;
}
