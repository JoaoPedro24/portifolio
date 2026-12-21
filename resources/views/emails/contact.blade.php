<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Novo contato pelo portfólio</title>
</head>
<body style="margin:0; padding:0; background-color:#f2f3f5; font-family:Arial, Helvetica, sans-serif; color:#1c2230;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f2f3f5;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background-color:#ffffff; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="background-color:#0e1116; padding:24px 28px; border-bottom:4px solid #f2a93b;">
                            <div style="font-family:'Courier New', monospace; font-size:14px; font-weight:bold; color:#f2a93b;">&lt;JP /&gt;</div>
                            <div style="margin-top:8px; font-size:22px; font-weight:bold; color:#ffffff;">Novo contato pelo portfólio</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <div style="font-size:12px; color:#6b7385; text-transform:uppercase; letter-spacing:1px;">De</div>
                            <div style="margin-top:4px; font-size:18px; font-weight:bold;">{{ $contact->name }}</div>
                            <div style="margin-top:2px; font-size:14px;"><a href="mailto:{{ $contact->email }}" style="color:#9a5b00;">{{ $contact->email }}</a></div>

                            <div style="margin-top:24px; font-size:12px; color:#6b7385; text-transform:uppercase; letter-spacing:1px;">Mensagem</div>
                            <div style="margin-top:8px; padding:16px 18px; background-color:#f7f7f8; border-left:4px solid #f2a93b; border-radius:6px; font-size:15px; line-height:1.6; white-space:pre-wrap; word-break:break-word;">{{ $contact->message }}</div>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:28px;">
                                <tr>
                                    <td style="background-color:#f2a93b; border-radius:8px;">
                                        <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: contato pelo portfólio') }}" style="display:inline-block; padding:12px 22px; font-size:15px; font-weight:bold; color:#0e1116; text-decoration:none;">Responder {{ $contact->name }}</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @if ($contact->created_at)
                        <tr>
                            <td style="padding:16px 28px; border-top:1px solid #e6e8ec; font-size:12px; color:#6b7385;">
                                Recebida em {{ $contact->created_at->timezone('America/Sao_Paulo')->format('d/m/Y \à\s H:i') }}
                            </td>
                        </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
