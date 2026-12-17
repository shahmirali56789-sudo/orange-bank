<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Orange Bank Notification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f7; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f7; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #FF7900, #FF9B35); padding: 30px; text-align: center; color: #ffffff;">
                            <h1 style="margin: 0; font-size: 28px;">🍊 Orange Bank</h1>
                            <p style="margin: 10px 0 0; font-size: 16px; opacity: 0.9;">Transaction Alert</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #333333; margin-top: 0;">Hello, {{ $transaction->user->full_name }}!</h2>
                            <p style="color: #666666; font-size: 16px; line-height: 1.6;">
                                Aapke account me ek nayi transaction record hui hai. Niche iski details di gayi hain:
                            </p>

                            <table width="100%" cellpadding="15" cellspacing="0" style="background-color: #f9f9f9; border-radius: 8px; margin: 20px 0;">
                                <tr>
                                    <td style="color: #666666; font-size: 14px;"><strong>Reference:</strong></td>
                                    <td style="color: #333333; font-size: 14px; text-align: right;">{{ $transaction->reference }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #666666; font-size: 14px;"><strong>Type:</strong></td>
                                    <td style="color: #333333; font-size: 14px; text-align: right; text-transform: capitalize;">{{ str_replace('_', ' ', $transaction->type) }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #666666; font-size: 14px;"><strong>Amount:</strong></td>
                                    <td style="color: #FF7900; font-size: 18px; font-weight: bold; text-align: right;">
                                        ${{ number_format($transaction->amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="color: #666666; font-size: 14px;"><strong>Description:</strong></td>
                                    <td style="color: #333333; font-size: 14px; text-align: right;">{{ $transaction->description }}</td>
                                </tr>
                                <tr>
                                    <td style="color: #666666; font-size: 14px;"><strong>New Balance:</strong></td>
                                    <td style="color: #10b981; font-size: 16px; font-weight: bold; text-align: right;">
                                        ${{ number_format($transaction->balance_after, 2) }}
                                    </td>
                                </tr>
                            </table>

                            <p style="color: #666666; font-size: 14px; line-height: 1.6;">
                                Agar aapne ye transaction nahi ki, toh barah-e-karam foran hamari support team se rabta karein.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9f9f9; padding: 20px; text-align: center; color: #999999; font-size: 12px;">
                            <p style="margin: 0;">© 2024 Orange Bank. All rights reserved.</p>
                            <p style="margin: 10px 0 0;">This is an automated message, please do not reply.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>