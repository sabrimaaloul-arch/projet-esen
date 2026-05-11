<?php
session_start();

spl_autoload_register(function($class) {
    $path = __DIR__ . '/controllers/' . $class . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

$action = $_GET['action'] ?? 'home';


switch ($action) {

    case 'register':
        (new AuthController())->register();
        break;

    case 'login':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'home':
        (new DonationController())->home();
        break;

    case 'causes':
        (new DonationController())->causes();
        break;

    case 'stats':
        (new DonationController())->stats();
        break;

    case 'user_dashboard':
        (new DonationController())->userDashboard();
        break;

    case 'make_donation':
        (new DonationController())->create();
        break;

    case 'agent_dashboard':
        (new AgentController())->dashboard();
        break;

    case 'verify_donation':
        (new AgentController())->verify();
        break;

    case 'my_verifications':
        (new AgentController())->myVerifications();
        break;

    case 'admin_dashboard':
        (new AdminController())->dashboard();
        break;

    case 'admin_causes':
        (new AdminController())->causes();
        break;

    case 'add_cause':
        (new AdminController())->addCause();
        break;

    case 'edit_cause':
        (new AdminController())->editCause();
        break;

    case 'delete_cause':
        (new AdminController())->deleteCause();
        break;

    case 'admin_donations':
        (new AdminController())->donations();
        break;

    case 'delete_donation':
        (new AdminController())->deleteDonation();
        break;

    case 'admin_transactions':
        (new AdminController())->transactions();
        break;

    case 'admin_users':
        (new AdminController())->users();
        break;

    case 'admin_create_user':
        (new AdminController())->createUser();
        break;

    case 'delete_user':
        (new AdminController())->deleteUser();
        break;

    default:
        if (isset($_SESSION['user_id'])) {
            $role = $_SESSION['user_role'];
            if ($role === 'admin')       header('Location: index.php?action=admin_dashboard');
            elseif ($role === 'agent')   header('Location: index.php?action=agent_dashboard');
            else                         header('Location: index.php?action=user_dashboard');
        } else {
            header('Location: index.php?action=home');
        }
        break;
}
