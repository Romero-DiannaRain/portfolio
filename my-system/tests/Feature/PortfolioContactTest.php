<?php

namespace Tests\Feature;

use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortfolioContactTest extends TestCase
{
    public function test_contact_message_is_routed_to_the_portfolio_inbox_with_a_reply_address(): void
    {
        $transport = new ArrayTransport;
        Mail::extend('capture-contact', fn () => $transport);

        config([
            'mail.default' => 'capture-contact',
            'mail.mailers.capture-contact' => ['transport' => 'capture-contact'],
            'mail.portfolio_recipient' => 'portfolio-owner@example.test',
        ]);

        $this->post(route('portfolio.contact'), $this->message())
            ->assertRedirect(route('portfolio').'#contact')
            ->assertSessionHas('contact_sent');

        $mail = $transport->messages()->sole()->getOriginalMessage();

        $this->assertSame('portfolio-owner@example.test', $mail->getTo()[0]->getAddress());
        $this->assertSame('visitor@example.test', $mail->getReplyTo()[0]->getAddress());
        $this->assertSame('Portfolio inquiry', $mail->getSubject());
        $this->assertStringContainsString('I would like to discuss a project.', $mail->getTextBody());
    }

    public function test_contact_modal_submits_on_site_when_mail_delivery_is_unavailable(): void
    {
        config([
            'mail.default' => 'log',
            'mail.portfolio_recipient' => 'portfolio-owner@example.test',
        ]);

        $this->get(route('portfolio'))
            ->assertSee('<dialog id="contact-compose"', false)
            ->assertSee('Send message')
            ->assertDontSee('mailto:', false);

        $this->post(route('portfolio.contact'), $this->message())
            ->assertRedirect(route('portfolio').'#contact')
            ->assertSessionHasErrorsIn('contact', ['delivery'])
            ->assertSessionMissing('contact_sent');
    }

    private function message(): array
    {
        return [
            'name' => 'Portfolio visitor',
            'email' => 'visitor@example.test',
            'subject' => 'Portfolio inquiry',
            'message' => 'I would like to discuss a project.',
        ];
    }
}
