<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use App\Support\ToolPages;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    private const CONTACT_EMAIL = 'inbox@example.com';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.contact_email' => self::CONTACT_EMAIL]);
    }

    /**
     * @return array<string, string>
     */
    private function validPayload(): array
    {
        return [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'topic' => 'support',
            'message' => 'O link do meu reel não funciona, podem ajudar?',
        ];
    }

    private function contactUrl(string $locale): string
    {
        return ToolPages::url('contact', $locale);
    }

    public function test_contact_page_shows_a_translated_form_that_posts_to_itself(): void
    {
        $this->get($this->contactUrl('pt'))
            ->assertOk()
            ->assertSee('Envie-nos uma mensagem')
            ->assertSee('action="'.$this->contactUrl('pt').'"', false)
            ->assertSee('name="website"', false);
    }

    public function test_other_info_pages_have_no_contact_form(): void
    {
        $this->get(ToolPages::url('about', 'en'))->assertOk()->assertDontSee('id="contact-form"', false);
    }

    public function test_only_contact_pages_accept_posts(): void
    {
        $this->post(ToolPages::url('about', 'en'), $this->validPayload())->assertMethodNotAllowed();
    }

    public function test_valid_message_is_emailed_to_the_site_with_reply_to_the_sender(): void
    {
        Mail::fake();

        $this->post($this->contactUrl('pt'), $this->validPayload())
            ->assertRedirect($this->contactUrl('pt').'#contact-form')
            ->assertSessionHas('contact_sent', true);

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->hasTo(self::CONTACT_EMAIL)
                && $mail->hasReplyTo('maria@example.com', 'Maria Silva')
                && $mail->hasSubject('[SnapInsta.fun] Support – Maria Silva')
                && $mail->body === 'O link do meu reel não funciona, podem ajudar?'
                && $mail->pageLocale === 'pt';
        });
    }

    public function test_success_message_is_shown_after_sending(): void
    {
        Mail::fake();

        $this->followingRedirects()
            ->post($this->contactUrl('en'), $this->validPayload())
            ->assertOk()
            ->assertSee('Thank you! Your message has been sent.')
            ->assertDontSee('name="message"', false);
    }

    public function test_email_body_keeps_the_text_exactly_as_typed(): void
    {
        $mail = new ContactMessage(
            senderName: "Seán O'Brien",
            senderEmail: 'sean@example.com',
            topic: 'copyright',
            body: "Isn't this <my> photo?",
            pageLocale: 'en',
        );

        $mail->assertSeeInText("Name: Seán O'Brien")
            ->assertSeeInText("Isn't this <my> photo?")
            ->assertSeeInText('Topic: copyright');
    }

    public function test_empty_form_shows_every_field_error_in_the_page_language(): void
    {
        Mail::fake();

        $this->post($this->contactUrl('pt'), [])
            ->assertRedirect($this->contactUrl('pt').'#contact-form')
            ->assertSessionHasErrors([
                'name' => 'Indique o seu nome (até 100 caracteres).',
                'email' => 'Indique um e-mail válido para podermos responder.',
                'topic' => 'Escolha um assunto.',
                'message' => 'Escreva uma mensagem com pelo menos 10 caracteres (até 5000).',
            ]);

        Mail::assertNothingSent();
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function invalidValues(): array
    {
        return [
            'name too long' => ['name', str_repeat('a', 101), 'Please enter your name (up to 100 characters).'],
            'malformed email' => ['email', 'not-an-email', 'Please enter a valid email address so we can reply.'],
            'unknown topic' => ['topic', 'hacking', 'Please choose a subject.'],
            'message too short' => ['message', 'Hi there', 'Please write a message of at least 10 characters (up to 5,000).'],
            'message too long' => ['message', str_repeat('a', 5001), 'Please write a message of at least 10 characters (up to 5,000).'],
        ];
    }

    #[DataProvider('invalidValues')]
    public function test_invalid_value_is_rejected_with_its_message(string $field, string $value, string $error): void
    {
        Mail::fake();

        $this->post($this->contactUrl('en'), [...$this->validPayload(), $field => $value])
            ->assertSessionHasErrors([$field => $error]);

        Mail::assertNothingSent();
    }

    public function test_filled_honeypot_pretends_success_without_sending(): void
    {
        Mail::fake();

        $this->post($this->contactUrl('en'), [...$this->validPayload(), 'website' => 'http://spam.example'])
            ->assertRedirect($this->contactUrl('en').'#contact-form')
            ->assertSessionHas('contact_sent', true);

        Mail::assertNothingSent();
    }

    public function test_sender_is_limited_to_three_messages_in_ten_minutes(): void
    {
        Mail::fake();

        for ($i = 0; $i < 3; $i++) {
            $this->post($this->contactUrl('en'), $this->validPayload())->assertSessionHas('contact_sent', true);
        }

        $this->post($this->contactUrl('en'), $this->validPayload())
            ->assertSessionHasErrors(['form' => 'You have sent several messages in a short time. Please wait a few minutes and try again.']);

        Mail::assertSentCount(3);

        $this->travel(11)->minutes();

        $this->post($this->contactUrl('en'), $this->validPayload())->assertSessionHas('contact_sent', true);
    }

    public function test_mail_failure_keeps_the_input_and_offers_the_email_address(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP down'));

        $this->post($this->contactUrl('en'), $this->validPayload())
            ->assertSessionHasErrors(['form' => 'Your message could not be sent right now. Please try again later or write to '.self::CONTACT_EMAIL.'.'])
            ->assertSessionHasInput('message', 'O link do meu reel não funciona, podem ajudar?')
            ->assertSessionMissing('contact_sent');
    }
}
