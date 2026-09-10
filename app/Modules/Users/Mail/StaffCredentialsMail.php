<?php

declare(strict_types=1);

namespace App\Modules\Users\Mail;

use App\Models\Staff;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Sent whenever a staff account (teacher/admin/custom role) is given a
 * new password it never chose itself — on creation (UserService::create())
 * and on an admin-triggered reset (UserService::resetPassword()). The
 * plaintext password only ever exists in memory long enough to build this
 * one email; it is never logged or persisted anywhere once mail actually
 * sends (see UserService's dev-only log fallback for when it doesn't).
 */
class StaffCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Staff $user,
        public readonly string $plainPassword,
        public readonly bool $isNewAccount,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->isNewAccount
                ? 'تم إنشاء حسابك في منصة فهمني'
                : 'تم إعادة تعيين كلمة المرور الخاصة بك',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.users.staff-credentials');
    }
}
