<?
	require $_SERVER['DOCUMENT_ROOT']."/lib/PHPMailer-master/PHPMailerAutoload.php";

	$Mail_sender = new PHPMailer;

    function mailer($to, $subject, $content)
    {
        global $Mail_sender;

        $fname = "GWPACIFIC";
        $fmail = "gwpacific@gwpacific1031.cafe24.com";

        $content = nl2br($content);

        $Mail_sender->isSMTP();
//        $Mail_sender->SMTPDebug = 1;
        $Mail_sender->CharSet = 'UTF-8';
        $Mail_sender->Debugoutput = 'html';
        $Mail_sender->Host = 'smtp.cafe24.com';
        $Mail_sender->Port = 587;
        $Mail_sender->SMTPSecure = 'tls';
        $Mail_sender->SMTPAuth = true;
        $Mail_sender->Username = "gwpacific@gwpacific1031.cafe24.com";
        $Mail_sender->Password = "gwp103132";

        $Mail_sender->setFrom($fmail, $fname);
        // $Mail_sender->addAddress($to, $tname);
        $Mail_sender->addAddress($to);

        $Mail_sender->Subject = $subject;
        $Mail_sender->msgHTML($content);

        if (!$Mail_sender->send()) {
            return 'Mailer Error: ' . $Mail_sender->ErrorInfo;
        } else {
            return 'Message has been sent';
        }
    }
?>
