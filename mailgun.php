<?php
namespace Opencart\System\Library\Mail;

use Mailgun\Mailgun;

class MailgunMail {
    private $api_key;
    private $domain;
    private $from;
    private $sender;
    private $to;
    private $subject;
    private $text;
    private $html;

    public function __construct($api_key, $domain) {
        $this->api_key = $api_key;
        $this->domain = $domain;
    }

    public function setFrom($from, $sender = '') {
        $this->from = $from;
        $this->sender = $sender ?: $from;
    }

    public function setTo($to) {
        $this->to = $to;
    }

    public function setSubject($subject) {
        $this->subject = $subject;
    }

    public function setText($text) {
        $this->text = $text;
    }

    public function setHtml($html) {
        $this->html = $html;
    }

    public function send() {
        $mg = Mailgun::create($this->api_key);
        $mg->messages()->send($this->domain, [
            'from'    => $this->from,
            'to'      => $this->to,
            'subject' => $this->subject,
            'text'    => $this->text,
            'html'    => $this->html
        ]);
    }
}
