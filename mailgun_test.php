<?php
class ControllerMailMailgunTest extends Controller {
    public function index() {
        require_once DIR_SYSTEM . 'library/mail/mailgun.php';

        $mail = new \Opencart\System\Library\Mail\MailgunMail('MAILGUN_API_KEY', 'YOUR_DOMAIN.com');

        $mail->setFrom('info@leatherdeal.com', 'LeatherDeal');
        $mail->setTo('atillaonver@gmail.com');
        $mail->setSubject('Test Mail');
        $mail->setText('Bu bir test mailidir.');
        $mail->setHtml('<p>Bu bir <strong>test</strong> mailidir.</p>');

        $mail->send();

        echo "Mail gönderildi!";
    }
}
