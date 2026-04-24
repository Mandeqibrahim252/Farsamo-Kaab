<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help Us - Farsamo-Kaab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .container { max-width: 800px; margin: 0 auto; padding: 3rem 2rem; }
        h1 { color: #ffd700; font-size: 2.5rem; margin-bottom: 0.5rem; }
        .subtitle { color: #aaa; margin-bottom: 2rem; }
        .content { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 2rem; }
        .content h2 { color: #ffd700; margin: 2rem 0 1rem; }
        .content p { color: #ccc; line-height: 1.8; }
        
        .contact-options { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
        .contact-box { background: rgba(255,255,255,0.05); border-radius: 15px; padding: 1.5rem; text-align: center; transition: all 0.3s; border: 2px solid transparent; }
        .contact-box:hover { transform: translateY(-5px); border-color: #e94560; }
        .contact-box .icon { font-size: 2.5rem; margin-bottom: 1rem; }
        .contact-box h3 { color: #ffd700; margin-bottom: 0.5rem; }
        .contact-box p { color: #aaa; margin-bottom: 1rem; }
        .contact-box a { display: inline-block; padding: 0.8rem 1.5rem; background: linear-gradient(90deg,#e94560,#ff6b6b); color: #fff; text-decoration: none; border-radius: 25px; font-weight: bold; transition: transform 0.3s; }
        .contact-box a:hover { transform: scale(1.05); }
        
        .whatsapp-box { background: rgba(37, 211, 102, 0.1); border-color: #25D366; }
        .whatsapp-box .icon { color: #25D366; }
        .whatsapp-box a { background: #25D366; }
        
        .call-box { background: rgba(233, 69, 96, 0.1); }
        .call-box a { background: linear-gradient(90deg,#e94560,#ff6b6b); }
        
        .email-box { background: rgba(66, 133, 244, 0.1); border-color: #4285F4; }
        .email-box .icon { color: #4285F4; }
        .email-box a { background: #4285F4; }
        
        .contact-form { margin-top: 2rem; }
        .contact-form input, .contact-form textarea { width: 100%; padding: 1rem; margin-bottom: 1rem; border-radius: 10px; border: 2px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: #fff; font-size: 1rem; }
        .contact-form input:focus, .contact-form textarea:focus { outline: none; border-color: #e94560; }
        .contact-form button { padding: 1rem 2rem; background: linear-gradient(90deg, #e94560, #ff6b6b); color: #fff; border: none; border-radius: 10px; font-size: 1.1rem; cursor: pointer; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-tools"></i> Farsamo<span>-Kaab</span></div>
<nav>
            <ul>
                <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> About Us</a></li>
                <li><a href="help.php"><i class="fas fa-question-circle"></i> Help Us</a></li>
                <li><a href="faq.php"><i class="fas fa-comments"></i> FAQ</a></li>
                <li><a href="skills.php"><i class="fas fa-tools"></i> Skills</a></li>
            </ul>
        </nav>
        <a href="register.php" class="btn-register"><i class="fas fa-user-plus"></i> So Biir</a>
    </header>
    <div class="container">
        <h1><i class="fas fa-question-circle"></i> Help & Support</h1>
        <p class="subtitle">Waxaan kuu nahay qofka kaa helpinaya hadii aad qabaneyso caruuraha.</p>
        
        <div class="content">
            <h2><i class="fas fa-phone"></i> Nagu Soo Xidhiidh</h2>
            
            <div class="contact-options">
                <div class="contact-box call-box">
                    <div class="icon"><i class="fas fa-phone"></i></div>
                    <h3>Wac</h3>
                    <p>+252 61 390 6775</p>
                    <a href="tel:+252613906775">Wac Hadda</a>
                </div>
                
                <div class="contact-box whatsapp-box">
                    <div class="icon"><i class="fab fa-whatsapp"></i></div>
                    <h3>WhatsApp</h3>
                    <p>+252 61 390 6775</p>
                    <a href="https://wa.me/252613906775" target="_blank">WhatsApp Message</a>
                </div>
                
                <div class="contact-box email-box">
                    <div class="icon"><i class="fas fa-envelope"></i></div>
                    <h3>Email</h3>
                    <p>mandeqi763@gmail.com</p>
                    <a href="mailto:mandeqi763@gmail.com">Dir Email</a>
                </div>
            </div>
            
            <h2><i class="fas fa-envelope"></i> Soo Dir Message</h2>
            <div class="contact-form">
                <form>
                    <input type="text" placeholder="Magacaada" required>
                    <input type="email" placeholder="Email-kaaga" required>
                    <input type="text" placeholder="Subject" required>
                    <textarea rows="5" placeholder="Message-gaada..." required></textarea>
                    <button type="submit">Dir Message</button>
                </form>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="footer-content">
            <div class="footer-logo">
                <i class="fas fa-tools"></i> Farsamo<span>-Kaab</span>
            </div>
            <div class="social-links">
                <a href="https://facebook.com" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://wa.me/252613906775" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="mailto:mandeqi763@gmail.com" title="Email"><i class="fas fa-envelope"></i></a>
            </div>
            <p>&copy; 2026 Farsamo-Kaab</p>
            <p class="contact-info">
                <i class="fas fa-phone"></i> +252 61 390 6775 &nbsp;|&nbsp; 
                <i class="fas fa-envelope"></i> mandeqi763@gmail.com
            </p>
        </div>
    </footer>
</body>
</html>