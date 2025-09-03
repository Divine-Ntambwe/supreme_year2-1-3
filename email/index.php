<?php
    // 1. INCLUDING REQUIRED PHPMailer FILES
	require 'includes/PHPMailer.php';
	require 'includes/SMTP.php';
	require 'includes/Exception.php';

    // 2. DEFINING NAMESPACES (shortcuts so we can just say PHPMailer instead of full path)
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	use PHPMailer\PHPMailer\Exception;

	// 3. CREATE INSTANCE OF PHPMailer
	$mail = new PHPMailer();

	// 4. CAPTURE FORM DATA FROM CONTACT FORM (POST method)
	$name = $_POST['name'];
	$email = $_POST['email'];
	$number = $_POST['number'];
	$message = $_POST['message'];

	// 5. CONFIGURE MAILER TO USE SMTP
	$mail->isSMTP(); 
	$mail->Host = "email-smtp.us-east-2.amazonaws.com"; // AWS SES SMTP host (from Amazon)
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = "tls"; // Encryption type: tls is standard for port 587
	$mail->Port = "587"; 

    // 6. SET LOGIN DETAILS FOR SMTP (from AWS SES credentials)
	$mail->Username = "AKIA2X2D7FAAB2K54KV3"; 
	$mail->Password = "BGMMOQ+b5DAxiuEq4YQXaEVNYnhKLoUKLzHsnHGAsmXd"; 

	// 7. EMAIL DETAILS
	$mail->Subject = "Contact Request | Supreme Buildit"; // Subject line
	$mail->setFrom("activemediaemailer@gmail.com", "Supreme Build It Contact Request."); // Who the email appears from
    $mail->addReplyTo($email, $name); // When you click "Reply", it goes back to sender's email
	// $mail->addCC('cc@example.com'); // Optional: add CC if needed
	$mail->isHTML(true); // We want HTML emails (for styling)

	// 8. EMAIL BODY (HTML content)
	$mail->Body = "
	<div style='padding: 20px; font-family: Arial, Helvetica, sans-serif ; color:#333 ; background:#eee; border:1px #111; width: 650px; max-width: 700px; margin:auto'>
			<h3 style = 'border-radius: 5px ; background: #fff; padding: 20px;  border: 1px #ddd solid; text-align: center;'>Supreme Buildit | Contact Request</h3>

			<div style = 'background: #fff; padding: 20px;  border: 1px #ddd solid; margin-bottom:20px ;max-width:900px; margin:auto; margin-bottom: 30px;'>
				<div  style='display: flex; margin-bottom: 20px; align-items: baseline;'>
						<div style='font-weight: 700; background: #eee; padding: 10px; min-width: 80px; margin-right: 20px'>Name : </div>
						<div style=' background: rgba(0,0,0,.02); padding: 10px;' > ".$name." </div>
				</div>

				<div  style='display: flex; margin-bottom: 20px; align-items: baseline;'>
						<div style='font-weight: 700; background: #eee; padding: 10px; min-width: 80px; margin-right: 20px'>Email : </div>
						<div style=' background: rgba(0,0,0,.02); padding: 10px;' > ".$email." </div>
				</div>

				<div  style='display: flex; margin-bottom: 20px; align-items: baseline;'>
						<div style='font-weight: 700; background: #eee; padding: 10px; min-width: 80px; margin-right: 20px'>Number : </div>
						<div style=' background: rgba(0,0,0,.02); padding: 10px;' > ".$number." </div>
				</div>

				<div  style='display: flex; margin-bottom: 20px; align-items: baseline;'>
						<div style='font-weight: 700; background: #eee; padding: 10px; min-width: 80px; margin-right: 20px'>Message : </div>
						<div style=' background: rgba(0,0,0,.02); padding: 10px;' > ".$message." </div>
				</div>
			</div>
	
			<footer style='background: #333; padding: 20px;'>
				<div style ='display: flex; justify-content: center;'>

					<div style='flex: 1;display: flex; justify-content: center;'>
							<a href='http://www.activemi.co.za/'>
								<img src='http://www.activemi.co.za/img/logo.png'
									alt='active media logo'
									style='object-fit: contain; object-position: center; min-width: 70px; width: 100px'
									/>
							</a>
					</div> 

				</div> 
			</footer>        
					
		</div>";

	// 9. RECIPIENTS
	// $mail->addAddress('kay@theactivechurch.org'); // Example: secondary recipient
	$mail->addAddress('info@supreme.co.za'); // Company email where messages will go

    // 10. SEND EMAIL & HANDLE RESPONSE
	if ( $mail->send() ) {
		// SUCCESS → Redirect to contact page with ?res=1
		header("Location: ../contact.html?res=1");
	}else{
		// FAILURE → Redirect to contact page with ?res=0
		// Uncomment below line for debugging errors
		// echo $mail->ErrorInfo;
		header("Location: ../contact.html?res=0");
	}
    
    // 11. CLOSE SMTP CONNECTION
	$mail->smtpClose();
?>
