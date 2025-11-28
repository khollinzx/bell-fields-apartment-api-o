<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> Welcome to Core! 🚀</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
          rel="stylesheet">
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
</head>

<body
    style="margin: 0; padding: 0; background-color: #f5f5f5; font-family: Plus Jakarta Sans, Arial, Helvetica, sans-serif; line-height: 1.6; color: #333333;">
<div style="display: none; max-height: 0; overflow: hidden;">
    Welcome to Core! 🚀
</div>

<!-- Main container table -->
<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
       style="background-color: #f5f5f5;">
    <tr>
        <td align="center" valign="top">

            <!-- Email wrapper -->
            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="564"
                   style="max-width: 564px; background-color: #ffffff; margin: 0 auto;">

                <!-- Header -->
                <tr>
                    <td>
                        <div class="relative h-48 bg-gray-100">
                            <img
                                src="../../public/images/BFA - Logo full 2.png"
                                alt="Apartment"
                                style="width:300px;height:100px; padding: 10px 30px 3px 120px; text-align: center; background-repeat: no-repeat; background-position: center center; background-size: cover;"
                            />
                        </div>
                    </td>
                </tr>
        <!-- Email Content -->
        @yield('content')
                <!-- disclaimer -->
                <tr>
                    <td style="padding: 12px 30px 12px 30px; background-color: #00B3FF0A;">
                        <p style="font-size: 12px; color: #333333; text-align: left;">
                            Disclaimer: The information provided here is accurate and complete to the best of
                            Bell Fields Apartment’s knowledge at the time of sharing. Bell Fields Apartment will not be liable for any errors,
                            omissions, or outdated details. All information is subject to change and may be updated without
                            prior notice. Use of the Bell Fields Apartment service is restricted to individuals below 18 years of age.
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding: 32px 30px; background-color: #ffffff; text-align: center;">

                        <!-- Social media icons centered -->
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td align="center" style="padding: 20px 0;">
                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="padding:0 8px;">
                                                <a href="" target="_blank">
                                                    <img src="https://princeps-core.s3.us-east-1.amazonaws.com/assets/images/email-template/facebook.png"
                                                         alt="Facebook" width="24" height="24"
                                                         style="display:block; border:0;" />
                                                </a>
                                            </td>
                                            <td style="padding:0 8px;">
                                                <a href="" target="_blank">
                                                    <img src="https://princeps-core.s3.us-east-1.amazonaws.com/assets/images/email-template/twitter.png"
                                                         alt="Twitter" width="24" height="24"
                                                         style="display:block; border:0;" />
                                                </a>
                                            </td>
                                            <td style="padding:0 8px;">
                                                <a href="" target="_blank">
                                                    <img src="https://princeps-core.s3.us-east-1.amazonaws.com/assets/images/email-template/instagram.png"
                                                         alt="Instagram" width="24" height="24"
                                                         style="display:block; border:0;" />
                                                </a>
                                            </td>
                                            <td style="padding:0 8px;">
                                                <a href="" target="_blank">
                                                    <img src="https://princeps-core.s3.us-east-1.amazonaws.com/assets/images/email-template/linkedin.png"
                                                         alt="LinkedIn" width="24" height="24"
                                                         style="display:block; border:0;" />
                                                </a>
                                            </td>
                                            <td style="padding:0 8px;">
                                                <a href="" target="_blank">
                                                    <img src="https://princeps-core.s3.us-east-1.amazonaws.com/assets/images/email-template/website.png"
                                                         alt="Website" width="24" height="24"
                                                         style="display:block; border:0;" />
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>




                        <!-- Bottom text -->
                        <p style="margin: 20px 0 0 0; font-size: 12px; color: #000000; font-weight: bold;">
                            © {{date("YYYY")}} 2025 Bell Fields Apartments. All rights reserved..
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>

</html>
