<?php

require_once('UserQueries.php');
require_once('Email.php');

$hostname = 'https://myschedule.grieg.openfmi.net';

try
{
	switch ($_SERVER['REQUEST_METHOD']) {
		case 'GET':
		{
			RequestHandler::requireUserPermissions();
			if($_GET['by_what'] != 'id' && $_GET['by_what'] != 'username' && $_GET['by_what'] != 'faculty_number' && $_GET['by_what'] != 'email' && $_GET['by_what'] != 'username' && $_GET['by_what'] != 'current' || 
			   $_GET['what'] != 'id' && $_GET['what'] != 'username' && $_GET['what'] != 'faculty_number' && $_GET['what'] != 'email' && $_GET['what'] != 'type')
				throw new LogicException("bad request method");
			if($_GET['by_what'] == 'current')
				$userInfo = UserQueries::getUserBy('id', $_SESSION['id']);
			else
				$userInfo = UserQueries::getUserBy($_GET['by_what'], $_GET['value']);
			echo json_encode(['success' => true, 'value' => $userInfo[$_GET['what']]], JSON_UNESCAPED_UNICODE);
			break;
		}
		case 'POST':
		{
			$userInfo = json_decode(file_get_contents("php://input"), true);
			$userInfo['id'] = 0; // auto increment
			$userInfo['type'] = "REGULAR"; // new users are always regular users
			$userInfo['is_active'] = false; // new users are inactive by default
			$userInfo['activation_code'] = uniqid();
			$registrationSuccessfull = UserQueries::RegisterUser(User::createFromJSON($userInfo));
			if($registrationSuccessfull)
			{
				$subject = "Verify your MySchedule account";
				$data = $hostname . '/verifyEmail.html?email=' . $userInfo['email'] . '&code=' . $userInfo['activation_code'];
				Email::SendMail($userInfo['email'], $subject, $data);
				echo json_encode(['success' => true]);
			}
			else
				echo json_encode(['success' => false, 'msg' => "registration unsuccessful"]);
			break;
		}
		default:
			throw new LogicException("bad request method");
	}
}
catch(Exception $e)
{
	echo json_encode(['success' => false, 'msg' => $e->getMessage()]);
}

?>
