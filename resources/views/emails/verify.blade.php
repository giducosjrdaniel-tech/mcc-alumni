<!DOCTYPE html>
<html lang="en">

<head><meta charset="utf-8"></head>

<body style="font-family:Segoe UI,Arial,sans-serif;background:#f4f6f8;padding:24px;margin:0">
    <div style="max-width:520px;margin:0 auto;background:#fff;border-radius:8px;padding:32px">
        <h2 style="color:#1b3a5c;margin-top:0">Verify your alumni account</h2>

        <p>Hello {{ $name }},</p>
        <p>Use this code to finish claiming your MCC Alumni account:</p>

        <p style="font-size:30px;font-weight:700;letter-spacing:8px;text-align:center;
                  background:#f0f4f8;border-radius:6px;padding:16px;color:#1b3a5c;margin:24px 0">
            {{ $code }}
        </p>

        <p style="text-align:center">
            <a href="{{ $link }}"
               style="display:inline-block;background:#2f6ea5;color:#fff;text-decoration:none;
                      padding:12px 26px;border-radius:4px">Verify my account</a>
        </p>

        <p style="color:#7a8794;font-size:13px;margin-top:24px">
            The code expires in 15 minutes. If you did not request this, you can ignore this message.
        </p>
    </div>
</body>

</html>
