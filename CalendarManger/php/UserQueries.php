<?php

require_once('User.php');
require_once('RequestHandler.php');

class UserQueries
{
	public static function RegisterUser(User $user, ?PDO $connection = null): bool
	{
		$connection = $connection ?? RequestHandler::ConnectToDB();
		$statement = $connection->prepare("INSERT INTO `Users` (id, faculty_number, username, email, password, type, activation_code, is_active) VALUES (:id, :faculty_number, :username, :email, :password, :type, :activation_code, :is_active)");
		$userData = $user->jsonSerialize();
		$hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);
		return $statement->execute([
			'id' => $userData['id'],
			'faculty_number' => $userData['faculty_number'],
			'username' => $userData['username'],
			'email' => $userData['email'],
			'password' => $hashedPassword,
			'type' => $userData['type'],
			'activation_code' => $userData['activation_code'],
			'is_active' => $userData['is_active']
		]);
	}
	public static function Login(array $loginData, ?PDO $connection = null): ?array
	{
		$connection = $connection ?? RequestHandler::ConnectToDB();
		$statement = $connection->prepare("SELECT * FROM `Users` WHERE username = :username");
		$statement->execute(['username' => $loginData['username']]);
		$result = $statement->fetch();
		if($result && password_verify($loginData['password'], $result['password']))
			return $result;
		return null;
	}
	public static function getUserBy(string $byWhat, string $val, ?PDO $connection = null): ?array
	{
		$connection = $connection ?? RequestHandler::ConnectToDB();
		$statement = $connection->prepare("SELECT * FROM `Users` WHERE {$byWhat} = :{$byWhat}");
		$statement->execute([$byWhat => $val]);
		if($result = $statement->fetch())
			return $result;
		return null;
	}
	public static function VerifyUser(array $user): bool
	{
		$connection = $connection ?? RequestHandler::ConnectToDB();
		$statement = $connection->prepare("UPDATE `Users` SET `is_active` = TRUE WHERE id = :id");
		return $statement->execute(['id' => $user['id']]);
	}
}

?>
