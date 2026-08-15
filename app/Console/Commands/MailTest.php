<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Checks the mail configuration and, optionally, sends a real message.
 *
 * Misconfigured mail is quiet by nature: the `log` transport swallows every
 * message without complaint, and an invalid from-address fails identically no
 * matter which transport is selected. This reports both directly.
 */
class MailTest extends Command
{
    protected $signature = 'mail:test {recipient? : Address to send a test message to}';

    protected $description = 'Report the mail configuration and optionally send a test message';

    public function handle(): int
    {
        $mailer = config('mail.default');
        $from = config('mail.from.address');
        $envFrom = env('MAIL_FROM_ADDRESS');

        $this->line('');
        $this->info('Mail configuration');
        $this->table(['Setting', 'Value'], [
            ['mailer', $mailer],
            ['host', config('mail.mailers.smtp.host')],
            ['port', config('mail.mailers.smtp.port')],
            ['scheme', config('mail.mailers.smtp.scheme') ?: '(derived from port)'],
            ['username', config('mail.mailers.smtp.username') ?: '(empty)'],
            ['password', config('mail.mailers.smtp.password') ? '(set)' : '(empty)'],
            ['from address', $from],
            ['from name', config('mail.from.name')],
        ]);

        $problems = [];

        if (in_array($mailer, ['log', 'array'], true)) {
            $problems[] = "MAIL_MAILER is \"{$mailer}\", which accepts mail and delivers nothing. Set MAIL_MAILER=smtp.";
        }

        if ($envFrom !== null && $envFrom !== '' && ! filter_var($envFrom, FILTER_VALIDATE_EMAIL)) {
            $problems[] = "MAIL_FROM_ADDRESS is \"{$envFrom}\", which is not a valid address. Falling back to \"{$from}\".";
        }

        if ($mailer === 'smtp' && ! config('mail.mailers.smtp.username')) {
            $problems[] = 'MAIL_USERNAME is empty; smtp.gmail.com requires an account and an app password.';
        }

        if ($mailer === 'smtp' && ! config('mail.mailers.smtp.password')) {
            $problems[] = 'MAIL_PASSWORD is empty; Gmail needs a 16-character app password, not the account password.';
        }

        if ($problems === []) {
            $this->info('No configuration problems found.');
        } else {
            $this->line('');
            $this->warn('Problems found:');
            foreach ($problems as $problem) {
                $this->line('  - '.$problem);
            }
        }

        $recipient = $this->argument('recipient');

        if (! $recipient) {
            $this->line('');
            $this->comment('Pass an address to send a real test, e.g. php artisan mail:test you@example.com');

            return $problems === [] ? self::SUCCESS : self::FAILURE;
        }

        $this->line('');
        $this->info("Sending a test message to {$recipient} ...");

        try {
            Mail::raw(
                "This is a test from the MCC Alumni Tracker.\n\nMailer: {$mailer}\nSent: ".now()->toDateTimeString(),
                fn ($message) => $message->to($recipient)->subject('MCC Alumni Tracker - mail test')
            );
        } catch (Throwable $e) {
            $this->error('Send failed: '.$e->getMessage());

            return self::FAILURE;
        }

        if (in_array($mailer, ['log', 'array'], true)) {
            $this->warn("Accepted by the \"{$mailer}\" transport - written to storage/logs, not delivered.");

            return self::FAILURE;
        }

        $this->info('Sent. Check the inbox (and the spam folder).');

        return self::SUCCESS;
    }
}
