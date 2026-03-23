<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../vendor/autoload.php';

if (!function_exists("send_mail")) {
    function send_mail(array $emails, string $subject, string $message)
    {


        foreach ($emails as $email) {
            try {
                $mail = new PHPMailer(true);

                // إعدادات SMTP
                $mail->isSMTP();
                $mail->Host = config('mail.HOST');
                $mail->SMTPAuth = true;
                $mail->Username = config('mail.FROM_EMAIL'); // مرسل
                $mail->Password = config('mail.Password');   // كلمة مرور التطبيق (App Password)
                $mail->SMTPSecure = config('mail.SMTPSecure'); // نوع التشفير
                $mail->Port = config('mail.PORT');

                // المستلم والمرسل
                $mail->setFrom(config('mail.FROM_EMAIL'), config("mail.FROM_NAME"));
                $mail->addAddress($email);

                // محتوى الرسالة
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body    = '<h1 style="background : red">' . $message . '</h1>';

                $mail->send();
            } catch (Exception $e) {}
        }
    }
}


// var_dump(send_mail(['abdallah.ayan.eng@gmail.com'] , 'title 1' , 'message 1'));