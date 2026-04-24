<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>WhatsApp Bot Deployer</title>
    <style>
        body { font-family: sans-serif; text-align: center; background: #f0f2f5; padding-top: 50px; }
        .box { background: #fff; padding: 30px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input { padding: 12px; width: 250px; border: 1px solid #ccc; border-radius: 5px; margin-bottom: 15px; }
        button { padding: 12px 20px; background: #25D366; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        #resultCode { font-size: 32px; font-weight: bold; color: #075e54; margin-top: 20px; letter-spacing: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Conectează Bot-ul</h2>
        <p>Introdu numărul cu codul țării (ex: 407xxxxxxxx)</p>
        <input type="text" id="phone" placeholder="407XXXXXXXX">
        <br>
        <button onclick="fetchPairingCode()">Generează Cod Pairing</button>
        <div id="status"></div>
        <div id="resultCode"></div>
    </div>

    <script>
        async function fetchPairingCode() {
            const num = document.getElementById('phone').value;
            const display = document.getElementById('resultCode');
            const status = document.getElementById('status');
            
            status.innerText = "Se generează...";
            display.innerText = "";

            try {
                // Fetch de la API-ul Node.js (pe Render sau localhost)
                const res = await fetch(`/get-pairing-code?number=${num}`);
                const data = await res.json();
                
                if(data.code) {
                    display.innerText = data.code;
                    status.innerText = "Introdu acest cod în WhatsApp pe telefonul tău:";
                } else {
                    status.innerText = "Eroare: " + data.error;
                }
            } catch (e) { status.innerText = "Serverul nu a putut fi contactat."; }
        }
    </script>
</body>
</html>
