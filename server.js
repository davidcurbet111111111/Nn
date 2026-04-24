const { default: makeWASocket, useMultiFileAuthState, Browsers } = require("@whiskeysockets/baileys");
const express = require("express");
const pino = require("pino");

const app = express();
const PORT = process.env.PORT || 3000;

app.get("/get-pairing-code", async (req, res) => {
    let phoneNumber = req.query.number;
    if (!phoneNumber) return res.status(400).json({ error: "Lipsește numărul!" });

    // Curățăm numărul de caractere speciale (+, -, spații)
    phoneNumber = phoneNumber.replace(/[^0-9]/g, "");

    const { state, saveCreds } = await useMultiFileAuthState('auth_session');
    const sock = makeWASocket({
        auth: state,
        logger: pino({ level: "silent" }),
        printQRInTerminal: false, // OBLIGATORIU: trebuie să fie false pentru pairing code
        browser: Browsers.ubuntu("Chrome")
    });

    if (!sock.authState.creds.registered) {
        try {
            // Cerem codul de pairing de 8 cifre
            const code = await sock.requestPairingCode(phoneNumber);
            res.json({ code: code });
        } catch (err) {
            res.status(500).json({ error: "Eroare la generare: " + err.message });
        }
    }

    sock.ev.on("creds.update", saveCreds);
    sock.ev.on("connection.update", (update) => {
        if (update.connection === "open") console.log("Bot-ul este conectat!");
    });
});

app.listen(PORT, () => console.log(`API Pairing activ pe portul ${PORT}`));
