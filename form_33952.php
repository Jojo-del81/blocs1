<?php
	if (empty($_POST['first_name']) && strlen($_POST['first_name']) == 0 || empty($_POST['last_name']) && strlen($_POST['last_name']) == 0 || empty($_POST['email_address']) && strlen($_POST['email_address']) == 0 || empty($_POST['phone_number']) && strlen($_POST['phone_number']) == 0 || empty($_POST['message']) && strlen($_POST['message']) == 0)
	{
		return false;
	}
	
	$first_name = $_POST['first_name'];
	$last_name = $_POST['last_name'];
	$email_address = $_POST['email_address'];
	$phone_number = $_POST['phone_number'];
	$message = $_POST['message'];
	
	// Create Message	
	$to = 'info@familyrelocationagency';
	$email_subject = "contact request";
	$email_body = "You have received a new message. \n\nFirst_Name: $first_name \nLast_Name: $last_name \nEmail_Address: $email_address \nPhone_Number: $phone_number \nMessage: $message \n";
	$headers = "MIME-Version: 1.0\r\nContent-type: text/plain; charset=UTF-8\r\n";	
	$headers .= "From: contact@yoursite.com\r\n";
	$headers .= "Reply-To: $email_address";

	// Post Message
	if (function_exists('mail'))
	{
		$result = mail($to,$email_subject,$email_body,$headers);
	}
	else // Mail() Disabled
	{
		$error = array("message" => "The php mail() function is not available on this server.");
	    header('Content-Type: application/json');
	    http_response_code(500);
	    echo json_encode($error);
	}	
?>