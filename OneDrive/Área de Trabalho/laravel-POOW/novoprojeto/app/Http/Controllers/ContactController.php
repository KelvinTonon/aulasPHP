<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(){
        $contacts =Contact::all();

        foreach($contacts as $contact){
            $contact->nome = descrypt($contact->nome);
            $contact->email = descrypt($contact->email);
            $contact->telefone = descrypt($contact->telefone);
            $contact->data_nascimento = $contact->data_nascimento;
        }

        return view('contact', compact('contacts'));

    }

    public function storeDataEncrypt(){
        $contact = new Contact();

        $contact-> nome = encrypt('Kelvin');
        $contact->email= encrypt('kelvin@exemplo.com');
        $contact->telefone = encrypt('42991310665');
        $contact->data_nascimento = ('2006-06-01');

        $contact->save();
    }
}
