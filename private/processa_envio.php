<?php
  require "../vendor/autoload.php";

  $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
  $dotenv->load();

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;
  use PHPMailer\PHPMailer\SMTP;

  class Mensagem{
      
	function __construct(){
	  $this->__set('detinatario', NULL);
	  $this->__set('assunto', NULL);
	  $this->__set('mensagem', NULL);
	}
	public function __get($attr){         
		return $this->$attr;
	}

	public function __set($attr, $valor){
	  $this->$attr = $valor;
	}

	public function mensagemValida(){
      if(empty($this->__get('destinatario')) || empty($this->__get('assunto')) || empty($this->__get('mensagem'))){
        return false;
	  }
	  return true;
	}
  }

  $mensagem = new Mensagem();
  $mensagem->__set('destinatario', $_POST['para']);
  $mensagem->__set('assunto', $_POST['assunto']);
  $mensagem->__set('mensagem', $_POST['mensagem']);
  print_r($mensagem);
  if(!$mensagem->mensagemValida())
    die();
  $mail = new PHPMailer(true);
  try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = $_ENV['SMTP_HOST'];                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = $_ENV['SMTP_USER'];                     //SMTP username
    $mail->Password   = $_ENV['SMTP_PASS'];                               //SMTP password
    $mail->SMTPSecure = $_ENV['SMTP_SECURE'] == 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = $_ENV['SMTP_PORT'];                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

    //Recipients
    $mail->setFrom($_ENV['FROM_EMAIL'], $_ENV['FROM_NAME']);
    $mail->addAddress($mensagem->__get('destinatario'));     //Add a recipient
    
    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $mensagem->__get('assunto');
    $mail->Body    = $mensagem->__get('mensagem');
    $mail->AltBody = 'conteudo apenas com suporte html';
    $mail->send();
    echo 'Messagem enviada com sucesso';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
