<?php
include __DIR__."/config.inc.php";
include __DIR__."/vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$response = [];
$errors = [];

$name = isset($_POST["name"]) ? $_POST["name"] : "";
if(strlen($name) < 4)
	$errors[] = ["input" => "name", "message" => "Nome inválido."];

$phone = isset($_POST["phone"]) ? $_POST["phone"] : "";
if(strlen($phone) < 4)
	$errors[] = ["input" => "phone", "message" => "Telefone inválido."];

$message = isset($_POST["message"]) ? $_POST["message"] : "";
if(strlen($message) < 4)
	$errors[] = ["input" => "message", "message" => "Mensagem inválida."];

$captcha = isset($_POST["g-recaptcha-response"]) ? $_POST["g-recaptcha-response"] : "";

$captcaSecretKey = CAPTCHA_SECRET_KEY;
$ip = $_SERVER['REMOTE_ADDR'];

$captchaUrl = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($captcaSecretKey) .  '&response=' . urlencode($captcha);
$captchaResponse = file_get_contents($captchaUrl);
$captchaResponseKeys = json_decode($captchaResponse,true);
if(!$captchaResponseKeys["success"]) {
	$errors[] = ["input" => "other", "message" => "Você não está habilitado para enviar esta mensagem."];
}

if(sizeof($errors) == 0) {
	$mail = new PHPMailer(true);
	try {
		$mail->isSMTP();
		$mail->Host = SMTP_HOST;
		$mail->SMTPAuth = true;
		$mail->Username = SMTP_USER;
		$mail->Password = SMTP_PASS;
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$mail->Port = SMTP_PORT;
		$mail->setFrom(MAIL_FROM, MAIL_NAME);
		$mail->addAddress(MAIL_FROM);
		$mail->addReplyTo(MAIL_FROM, MAIL_NAME);
		$mail->isHTML(true);
		$mail->CharSet = 'UTF-8';
		$mail->Subject = MAIL_SUBJECT;
		$header = "<html><head></head><body>";
		$date = date("d/m/Y H:i:s");
		$body = "Alguém enviou pelo site solicitando atendimento:<br /><br />";
		$body .= "Nome: $name <br />";
		$body .= "Telefone: $phone <br />";
		$body .= "Mensagem: $message<br /><br />";
		$body .= "Data e horário: $date<br /><br />";
		$footer = "</body></html>";
		$message = $header.$body.$footer;
		$mail->Body = $message;
		$mail->send();
		$response["success"] = "Enviado com sucesso!";
	} catch (Exception $e) {
		$errors[] = ["input" => "other", "message" => "Erro no sistema."];
	}
} else {
	$response["errors"] = $errors;
}

die(json_encode($response));