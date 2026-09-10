<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <title>{{ $isNewAccount ? 'تم إنشاء حسابك' : 'تم إعادة تعيين كلمة المرور' }}</title>
</head>
<body style="font-family: Tahoma, Arial, sans-serif; background:#f4f5f7; margin:0; padding:24px;">
    <table role="presentation" width="100%" style="max-width:480px; margin:0 auto; background:#ffffff; border-radius:8px; overflow:hidden;">
        <tr>
            <td style="background:#4f5fd8; padding:20px 24px;">
                <h1 style="color:#ffffff; font-size:18px; margin:0;">فهمني — Fahmny</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                @if ($isNewAccount)
                    <p style="font-size:15px; color:#1b2028;">أهلاً {{ $user->name }}،</p>
                    <p style="font-size:14px; color:#5b6472;">تم إنشاء حساب لك في منصة فهمني. بيانات الدخول الخاصة بك:</p>
                @else
                    <p style="font-size:15px; color:#1b2028;">أهلاً {{ $user->name }}،</p>
                    <p style="font-size:14px; color:#5b6472;">تم إعادة تعيين كلمة المرور الخاصة بحسابك بناءً على طلب. بيانات الدخول الجديدة:</p>
                @endif

                <table role="presentation" width="100%" style="background:#eef0f4; border-radius:8px; margin:16px 0;">
                    <tr>
                        <td style="padding:12px 16px; font-size:13px; color:#8b93a1;">البريد الإلكتروني</td>
                    </tr>
                    <tr>
                        <td style="padding:0 16px 12px; font-size:15px; color:#1b2028; font-family:monospace;">{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding:12px 16px; font-size:13px; color:#8b93a1; border-top:1px solid #dde1e8;">كلمة المرور</td>
                    </tr>
                    <tr>
                        <td style="padding:0 16px 12px; font-size:15px; color:#1b2028; font-family:monospace;">{{ $plainPassword }}</td>
                    </tr>
                </table>

                <p style="font-size:13px; color:#8b93a1;">
                    ننصحك بتغيير كلمة المرور هذه فور تسجيل الدخول من خلال إعدادات حسابك.
                </p>

                @if (! $isNewAccount)
                    <p style="font-size:13px; color:#c23a3a;">
                        إذا لم تطلب إعادة تعيين كلمة المرور، تواصل مع الإدارة فورًا.
                    </p>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
