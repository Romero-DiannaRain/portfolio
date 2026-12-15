<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PortfolioContactController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $redirectUrl = route('portfolio').'#contact';
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'subject' => ['required', 'string', 'max:150', 'not_regex:/[\r\n]/'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        if ($validator->fails()) {
            return redirect($redirectUrl)->withErrors($validator, 'contact')->withInput();
        }

        $data = $validator->validated();
        $recipient = config('mail.portfolio_recipient');
        $mailer = config('mail.mailers.'.config('mail.default'), []);
        $transport = $mailer['transport'] ?? null;
        $missingSmtpPassword = $transport === 'smtp'
            && blank($mailer['url'] ?? null)
            && filled($mailer['username'] ?? null)
            && blank($mailer['password'] ?? null);

        if (! filter_var($recipient, FILTER_VALIDATE_EMAIL) || in_array($transport, [null, 'log', 'array'], true) || $missingSmtpPassword) {
            return redirect($redirectUrl)
                ->withErrors(['delivery' => 'Email delivery is not available right now.'], 'contact')
                ->withInput();
        }

        $body = "From: {$data['name']} <{$data['email']}>\n\n{$data['message']}";

        try {
            $sent = Mail::raw($body, function (Message $message) use ($recipient, $data): void {
                $message->to($recipient)
                    ->replyTo($data['email'])
                    ->subject($data['subject']);
            });
        } catch (TransportExceptionInterface $exception) {
            report($exception);
            $sent = null;
        }

        if ($sent === null) {
            return redirect($redirectUrl)
                ->withErrors(['delivery' => 'Your message could not be sent. Please try again later.'], 'contact')
                ->withInput();
        }

        return redirect($redirectUrl)->with('contact_sent', 'Your message was sent.');
    }
}
