<?php

require_once('UserQueries.php');

try
{
	switch ($_SERVER['REQUEST_METHOD']) {
		case 'PUT':
		{
			$data = json_decode(file_get_contents("php://input"), true);
			$userInfo = UserQueries::getUserBy('email', $data['email']);
			if($userInfo == null || $userInfo['activation_code'] != $data['activation_code'])
			{
				echo json_encode(['success' => false, 'msg' => "invalid activation request"]);
				break;
			}
			if($userInfo['is_active'])
			{
				echo json_encode(['success' => false, 'msg' => "account is already active"]);
				break;
			}
			if(UserQueries::VerifyUser($userInfo))
				echo json_encode(['success' => true]);
			else
				echo json_encode(['success' => false, 'msg' => "unexpected error occurred"]);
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