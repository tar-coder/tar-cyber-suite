<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAR-CYBER SUITE | By tar-coder</title>
    <style>
        :root {
            --neon: #00f3ff;
            --green: #00ff66;
            --bg: #050a0f;
            --glass: rgba(10, 25, 40, 0.75);
        }
        * { box-sizing: border-box; font-family: 'Courier New', monospace; }
        body {
            margin: 0; padding: 15px;
            background: radial-gradient(circle at top, #0a1f33 0%, var(--bg) 100%);
            color: #e0f7fa; min-height: 100vh;
        }
        .header {
            text-align: center; padding: 15px;
            border: 1px solid var(--neon);
            background: var(--glass);
            box-shadow: 0 0 15px rgba(0, 243, 255, 0.2);
            border-radius: 10px; margin-bottom: 20px;
        }
        .header h1 { margin: 0; color: var(--neon); font-size: 1.5rem; letter-spacing: 2px; }
        .header p { margin: 5px 0 0; font-size: 0.85rem; color: var(--green); }
        .card {
            background: var(--glass);
            border: 1px solid rgba(0, 243, 255, 0.3);
            border-radius: 10px; padding: 15px;
            margin-bottom: 18px;
            backdrop-filter: blur(8px);
        }
        .card h3 { margin-top: 0; color: var(--neon); border-bottom: 1px dashed rgba(0,243,255,0.3); padding-bottom: 8px; font-size: 1.1rem; }
        input, textarea, select {
            width: 100%; padding: 10px; margin: 8px 0;
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid var(--neon); color: var(--green);
            border-radius: 5px; font-size: 0.95rem;
        }
        .btn-group { display: flex; gap: 10px; }
        button {
            flex: 1; padding: 10px; cursor: pointer;
            background: rgba(0, 243, 255, 0.15);
            border: 1px solid var(--neon); color: var(--neon);
            font-weight: bold; border-radius: 5px; transition: 0.2s;
        }
        button:hover { background: var(--neon); color: #000; }
        .output {
            margin-top: 10px; padding: 10px;
            background: #020508; border-left: 3px solid var(--green);
            word-break: break-all; font-size: 0.9rem; color: var(--green);
        }
        .footer { text-align: center; font-size: 0.8rem; color: #78909c; margin-top: 20px; }
    </style>
</head>
<body>

<div class="header">
    <h1>⚡ TAR-CYBER SUITE ⚡</h1>
    <p>[ SYSTEM: ONLINE ] • [ DEV: TAR-CODER ]</p>
</div>

<!-- 1. HASH GENERATOR -->
<div class="card">
    <h3>[01] CRYPTO HASH GENERATOR</h3>
    <form method="POST">
        <input type="text" name="hash_input" placeholder="Hash ပြောင်းလိုသော စာသားရိုက်ထည့်ပါ..." required>
        <button type="submit" name="gen_hash">GENERATE HASHES</button>
    </form>
    </div>

<!-- 2. BASE64 CIPHER -->
<div class="card">
    <h3>[02] BASE64 ENCODE / DECODE</h3>
    <form method="POST">
        <textarea name="b64_input" rows="2" placeholder="စာသား သို့မဟုတ် Base64 Code ထည့်ပါ..." required></textarea>
        <div class="btn-group">
            <button type="submit" name="b64_encode">ENCODE (ဝှက်ရန်)</button>
            <button type="submit" name="b64_decode">DECODE (ပြန်ဖော်ရန်)</button>
        </div>
    </form>
    </div>

<!-- 3. PASSWORD FORGE -->
<div class="card">
    <h3>[03] CYBER PASSWORD FORGE</h3>
    <form method="POST">
        <select name="pass_len">
            <option value="12">အရှည်: 12 လုံး (Strong)</option>
            <option value="16" selected>အရှည်: 16 လုံး (Ultra Strong)</option>
            <option value="24">အရှည်: 24 လုံး (Military Grade)</option>
        </select>
        <button type="submit" name="gen_pass">CREATE PASSWORD</button>
    </form>
    </div>

<!-- 4. CLIENT RECON -->
<div class="card">
    <h3>[04] DEVICE & BROWSER RECON</h3>
    <div class="output">
        <b>User-Agent:</b>
Warning: Undefined array key "HTTP_USER_AGENT" in /data/data/com.termux/files/home/tar-cyber-suite/index.php on line 130

Deprecated: htmlspecialchars(): Passing null to parameter #1 ($string) of type string is deprecated in /data/data/com.termux/files/home/tar-cyber-suite/index.php on line 130
<br><br>
        <b>Server Time:</b> 2026-12-04 13:15:34    </div>
</div>

<div class="footer">
    ⚡ Powered by <b>tar-coder</b> | Cyber Web Toolkit v1.0
</div>

</body>
</html>
