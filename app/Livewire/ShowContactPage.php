<?php

namespace App\Livewire;

use Livewire\Component;
use App\Mail\ContactEmail;
use Illuminate\Support\Facades\Mail;

class ShowContactPage extends Component
{
    public $name = '';
    public $email = '';
    public $message = '';

    protected $rules = [
        'name' => 'required|string',
        'email' => 'required|email'
    ];

    public function submit()
    {
        $this->validate();

        $mailData = [
            'subject' => 'New Contact Message',
            'name' => $this->name,
            'email' => $this->email,
            'message' => $this->message,
        ];

        Mail::to('arfin.nubtk@gmail.com')->send(new ContactEmail( $mailData ));

        session()->flash('success', 'Thanks, Your message has been sent successfully!');
        $this->redirect('/contact');
    }
    public function render()
    {
        return view('livewire.show-contact-page');
    }
}
