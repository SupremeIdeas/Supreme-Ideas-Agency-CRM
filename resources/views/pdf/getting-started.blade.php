<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1D1D1F; line-height: 1.5; }
    h1 { font-size: 22px; color: #0284C7; margin-bottom: 0; }
    .subtitle { color: #666; margin-top: 2px; margin-bottom: 24px; }
    .section-title { font-size: 14px; font-weight: bold; color: #0284C7; margin-top: 22px; margin-bottom: 6px; border-bottom: 2px solid #FACC15; padding-bottom: 4px; }
    ol, ul { margin: 4px 0 4px 18px; padding: 0; }
    li { margin-bottom: 6px; }
    .credential-box { background: #fff8e6; border: 1px solid #FACC15; padding: 10px; margin-top: 10px; }
    .footer-note { margin-top: 30px; color: #666; font-size: 11px; border-top: 1px solid #eee; padding-top: 10px; }
</style>
</head>
<body>
    <h1>Getting Started with {{ $product->name }}</h1>
    <p class="subtitle">Your next steps as a newly licensed brand — {{ now()->format('F j, Y') }}</p>

    <p>Congratulations on your new {{ $product->name }} license. Whether you funded it through a Cohurt
    group or purchased it directly, every licensed brand gets the exact same clear path forward. This
    document covers everything you need to go live.</p>

    <div class="section-title">1. Activate your license</div>
    <ol>
        <li>Open your Cohurt group page (or your license confirmation email) and copy the license key
        shown there — it is formatted <strong>NAARA-XXXX-XXXX-XXXX</strong> and is unique to your
        install.</li>
        <li>Follow the activation link to exchange that key for your install's access token. Keep the key
        safe afterward — it is how a replacement token gets reissued if yours is ever revoked.</li>
        <li>Your license tier and feature entitlement level are already set based on what was funded; you
        do not need to select anything else to begin.</li>
    </ol>

    <div class="section-title">2. Access your dashboard</div>
    <ol>
        <li>Sign in with the contact email your group or purchase used — that is the account your license
        is tied to.</li>
        <li>From your dashboard you can review your license status, see every contribution that funded it
        (if yours was a Cohurt group purchase), and reach support directly.</li>
    </ol>

    <div class="section-title">3. If you need something changed later</div>
    <p>Feature or capability requests on an already-issued license go through your dashboard's update
    request — our team reviews every request and keeps you posted on its status until it ships.</p>

    <div class="credential-box">
        <strong>Keep this document.</strong> It is the same transparent next-steps guide every purchasing
        team or individual receives — there is no separate, better version for anyone else.
    </div>

    <div class="footer-note">
        Supreme Ideas Agency · Onitsha, Nigeria — questions about this license go to your dashboard's
        support option first; this document does not change based on who is reading it.
    </div>
</body>
</html>
