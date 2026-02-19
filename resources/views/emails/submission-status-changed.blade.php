
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Submission Status Updated</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f9;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                    <tr>
                        <td style="background:#0d6efd;padding:20px 30px;color:#ffffff;">
                            <h2 style="margin:0;font-size:20px;">Submission Status Update</h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px;">
                            <p style="margin:0 0 16px 0;font-size:14px;color:#333;">
                                Hello <strong>{{ $submission->user->name }}</strong>,
                            </p>

                            <p style="margin:0 0 16px 0;font-size:14px;color:#333;line-height:1.6;">
                                The status of your submission
                                <strong>"{{ $submission->title }}"</strong>
                                has been updated.
                            </p>

                            <p style="margin:0 0 24px 0;font-size:14px;color:#333;">
                                Previous status:
                                <strong style="color:#6c757d;">{{ $previousStatus }}</strong><br>
                                New status:
                                <strong style="color:#0d6efd;">{{ $submission->status->value }}</strong>
                            </p>

                            <p style="margin:0;font-size:14px;color:#555;">
                                Please log in to the platform to review additional details or comments.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background:#f8f9fa;padding:15px 30px;font-size:12px;color:#888;text-align:center;">
                            Contest Platform • Automated notification
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
