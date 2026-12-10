<?php

namespace App\Http\Controllers;

use App\Actions\ConstructorQuote;
use App\Mail\FinalForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FormController extends Controller
{
    public function send(Request $request, ConstructorQuote $quote)
    {
        $form = $request->validate([
            'confirmation_id' => 'required|uuid',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email',
            'agree' => 'accepted',
            'out' => ['required', 'string', 'regex:~^/out-img/out-image-[0-9]+\.png$~D'],
            'in' => ['required', 'string', 'regex:~^/out-img/in-image-[0-9]+\.png$~D'],
        ]);
        $confirmed = $quote->confirmed($form['confirmation_id']);
        $body = '';
        foreach ($confirmed['items'] as $item) {
            $body .= e($item['category']).' - <b>'.e($item['title']).'</b><br>';
        }
        $body .= 'Телефон - <b>'.e($form['phone']).'</b><br>';
        $body .= 'E-mail - <b>'.e($form['email']).'</b><br>';
        $body .= 'Имя - <b>'.e($form['name']).'</b><br>';
        $body .= 'Согласие на обработку данных - <b>Да</b><br>';
        $body .= 'Итоговая сумма - <b>'.$confirmed['total'].'</b><br>';

        Mail::to($form['email'])->send(new FinalForm($body, $form['out'], $form['in']));
        return 'Отправлено';
    }
}
