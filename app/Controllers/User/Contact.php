<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;

class Contact extends BaseController
{
    public function send()
    {
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $message = $this->request->getPost('message');

        $emailService = \Config\Services::email();
        $emailService->setTo('aimanmalikaman@gmail.com'); // change to your email
        $emailService->setFrom($email, $name);
        $emailService->setSubject('New Product/Category Request');
        $emailService->setMessage($message);

        if($emailService->send()) {
            return redirect()->back()->with('success','Your request has been sent!');
        } else {
            return redirect()->back()->with('error','Failed to send your request.');
        }
    }
}
