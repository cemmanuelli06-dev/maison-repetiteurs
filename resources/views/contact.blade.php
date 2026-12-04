
<section class="contact-section" id="contact">
    <div class="contact-container">

        <div class="contact-header">
            <span class="contact-subtitle">RESTONS EN CONTACT</span>
            <h2>Nous sommes à votre écoute !</h2>
            <p>
                Besoin d'un répétiteur ou d'informations sur nos services ?
                Contactez-nous. Maison des Répétiteurs vous accompagne
                vers l'excellence scolaire.
            </p>
        </div>

        <div class="contact-grid">

            <!-- Téléphones et WhatsApp -->
            <div class="contact-card">
                <div class="contact-icon">📞</div>
                <h3>Téléphones & WhatsApp</h3>

                <p>
                    <strong>Contact 1</strong><br>
                    <a href="tel:+2250160678564">
                        +225 01 60 67 85 64
                    </a><br>
                    <a class="whatsapp-link"
                       href="https://wa.me/2250160678564"
                       target="_blank" rel="noopener noreferrer">
                        💬 Écrire sur WhatsApp
                    </a>
                </p>

                <p>
                    <strong>Contact 2</strong><br>
                    <a href="tel:+2250170544410">
                        +225 01 70 54 44 10
                    </a><br>
                    <a class="whatsapp-link"
                       href="https://wa.me/2250170544410"
                       target="_blank" rel="noopener noreferrer">
                        💬 Écrire sur WhatsApp
                    </a>
                </p>
            </div>

            <!-- Email -->
            <div class="contact-card">
                <div class="contact-icon">✉️</div>
                <h3>Adresse e-mail</h3>

                <p>
                    <a href="mailto:maison.repetiteurs@gmail.com">
                        maison.repetiteurs@gmail.com
                    </a>
                </p>

                <p class="contact-description">
                    Écrivez-nous pour toute demande d'information
                    ou de collaboration.
                </p>
            </div>

            <!-- Réseaux sociaux -->
            <div class="contact-card">
                <div class="contact-icon">🌐</div>
                <h3>Suivez-nous</h3>

                <p>
                    <a href="https://www.tiktok.com/@maison.des.rptite"
                       target="_blank" rel="noopener noreferrer">
                        🎵 Notre page TikTok
                    </a>
                </p>

                <p>
                    <a href="https://www.facebook.com/profile.php?id=61592272477668"
                       target="_blank" rel="noopener noreferrer">
                        📘 Notre page Facebook
                    </a>
                </p>

                <p class="contact-description">
                    Retrouvez nos conseils, actualités et contenus éducatifs.
                </p>
            </div>

        </div>

        <div class="contact-footer">
            <h3>Maison des Répétiteurs</h3>
            <p>L'excellence commence par un bon accompagnement.</p>
        </div>

    </div>
</section>

<style>
.contact-section {
    background: #f7f8fc;
    padding: 75px 20px;
    font-family: Arial, sans-serif;
}

.contact-container {
    max-width: 1100px;
    margin: auto;
}

.contact-header {
    text-align: center;
    margin-bottom: 45px;
}

.contact-subtitle {
    color: #d6a62e;
    font-weight: bold;
    letter-spacing: 2px;
}

.contact-header h2 {
    color: #102344;
    font-size: 32px;
    margin: 15px 0;
}

.contact-header p {
    color: #666;
    line-height: 1.7;
}

.contact-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.contact-card {
    background: white;
    padding: 30px 20px;
    text-align: center;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    border-bottom: 4px solid #d6a62e;
}

.contact-icon {
    font-size: 35px;
    margin-bottom: 15px;
}

.contact-card h3 {
    color: #102344;
    margin-bottom: 20px;
}

.contact-card p {
    margin: 15px 0;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.contact-card a {
    color: #555;
    text-decoration: none;
    transition: 0.3s;
}

.contact-card a:hover {
    color: #d6a62e;
}

.contact-card .whatsapp-link {
    color: #168b50;
    font-weight: bold;
}

.contact-description {
    color: #777;
    font-size: 14px;
}

.contact-footer {
    text-align: center;
    margin-top: 50px;
    color: #102344;
}

.contact-footer p {
    color: #777;
}

@media (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }

    .contact-header h2 {
        font-size: 25px;
    }
}
</style>
