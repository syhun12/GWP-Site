<?
include('./lib/PHPMailer-master/PHPMailerAutoload.php');
// 메일 보내기
// type : text=0, html=1, text+html=2
function mailer_prev($fname, $fmail, $to, $subject, $content, $type=0, $file="", $cc="", $bcc="")
{
    global $DB;

    $content = nl2br($content);

    $mail = new PHPMailer(); // defaults to using php "mail()"
    $mail->IsSMTP(); // telling the class to use SMTP
    $mail->Host = 'smtp.worksmobile.com'; // SMTP server
    $mail->Port = 587;
    $mail->Username = 'taeho@gwpacific.com';                // SMTP username
    $mail->Password = 'dael2021!@';      // SMTP password
    $mail->SMTPSecure = 'tls';                  // Enable encryption, only 'tls' is accepted
    $mail->SMTPAuth = true;
    $mail->Encoding = "base64"; // 기본값이 8bit 이므로, base64로 변경함.
    $mail->CharSet = 'UTF-8';
    $mail->From = $fmail;
    $mail->FromName = $fname;
    $mail->Subject = $subject;
    $mail->AltBody = ""; // optional, comment out and test
    $mail->SMTPDebug = true;
    $mail->msgHTML($content);
    $mail->addAddress($to);
    if ($cc)
        $mail->addCC($cc);
    if ($bcc)
        $mail->addBCC($bcc);
    //print_r2($file); exit;
    if ($file != "") {
        foreach ($file as $f) {
            $mail->addAttachment($f['path'], $f['name']);
        }
    }
    var_dump($mail); exit;
    return $mail->send();
}

function mailer($fname, $fmail, $to, $subject, $content)
{
    global $Mail_sender;

    $Mail_sender->isSMTP();
    $Mail_sender->SMTPDebug = 1;
    $Mail_sender->CharSet = 'UTF-8';
    $Mail_sender->Debugoutput = 'html';
    $Mail_sender->Host = 'smtp.worksmobile.com';
    $Mail_sender->Port = 465;
    $Mail_sender->SMTPSecure = 'tls';
    $Mail_sender->SMTPAuth = true;
    $Mail_sender->Username = "taeho@gwpacific.com";
    $Mail_sender->Password = "dael2021!@";

    $Mail_sender->setFrom($fmail, $fname);
    // $Mail_sender->addAddress($to, $tname);
    $Mail_sender->addAddress($to);

    $Mail_sender->Subject = $subject;
    $Mail_sender->msgHTML($content);

    if (!$Mail_sender->send()) {
        //return 'Message could not be sent.';
        return 'Mailer Error: ' . $Mail_sender->ErrorInfo;
    } else {
        return 'Message has been sent';
    }
}
?>