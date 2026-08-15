<!DOCTYPE html>
<html lang="en">

<head><meta charset="utf-8"></head>

<body style="font-family:Segoe UI,Arial,sans-serif;background:#f4f6f8;padding:24px;margin:0">
    <div style="max-width:520px;margin:0 auto;background:#fff;border-radius:8px;padding:32px">
        <h2 style="color:#1b3a5c;margin-top:0">Reset your password</h2>

        <p>Hello {{ $name }},</p>
        <p>We received a request to reset the password on your MCC Alumni account.</p>

        <p style="text-align:center;margin:26px 0">
            <a href="{{ $link }}"
               style="display:inline-block;background:#2f6ea5;color:#fff;text-decoration:none;
                      padding:12px 26px;border-radius:4px">Choose a new password</a>
        </p>

        <p style="color:#7a8794;font-size:13px">
            This link expires in one hour. If you did not ask for a reset, no action is needed —
            your password stays as it is.
        </p>
    </div>
</body>

</html>
