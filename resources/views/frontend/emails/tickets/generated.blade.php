<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; margin: 0 auto;">
    <tbody>
        <tr>
            <td class="wrapper-inner" align="center" style="padding-bottom: 30px; width: 100%; font-family: 'Poppins', 'Helvetica Neue', 'Helvetica', 'Arial', sans-serif;">
                <table class="main" align="center" cellpadding="0" cellspacing="0" style="border-collapse: collapse; margin: 0 auto; text-align: left; width: 660px;">
                    <tbody>
                        <tr>
                            <td class="header" style="background-color: #000000; padding: 40px 25px 25px;">
                                <div>
                                    <a href="{{ $app_url }}" style="color: #000000; text-decoration: none;" target="_blank" rel="nofollow">
                                        <img src="{{ $app_url }}/assets/website/images/logo-two-white.png" alt="Acme" width="190" height="39" style="border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; max-width: 150px;">
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="main-content" style="background-color: #efefef; padding: 30px;">
                                <p style="margin: 0 0 10px 0;">Dear {{ $name }},</p>
                                <p style="margin: 0 0 20px 0; color: #d03801; font-weight: bold;">A new ticket has been submitted by {{ $complaintName }}.</p>
                                <p style="margin: 0 0 20px 0;">Here are the ticket details for your review:</p>

                                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 20px;">
                                    <tr>
                                        <td style="padding: 10px 0; width: 25%; font-weight: bold;">Ticket No:</td>
                                        <td><a href="{{ route('complaints.show', $complaintId) }}" >{{ $complaintNumber }}</a></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 10px 0; width: 25%; font-weight: bold;">Subject:</td>
                                        <td>{{ $title }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 10px 0; width: 25%; font-weight: bold;">Status:</td>
                                        <td>{{ $complaintStatus }}</td>
                                    </tr>
                                </table>

                                <p style="margin-top: 30px;">Please log in to the admin panel to view more details or take action.</p>

                                <p style="margin-top: 30px;">Regards,<br>Speak Up Acme Support System</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>
